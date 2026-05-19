<?php

namespace Tests\Integration\Infrastructure;

use Application\DTO\SendNotificationDTO;
use Application\Services\NotificationSender;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class RabbitMqDeliveryIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! $this->rabbitMqAvailable()) {
            $this->markTestSkipped('RabbitMQ is not available for integration test.');
        }

        config()->set('queue.default', 'rabbitmq');
        config()->set('cache.default', 'redis');

        DB::table('notifications')->delete();
        Redis::connection()->flushdb();
        Redis::connection('cache')->flushdb();

        // Ensure we use real service implementation, not leaked test mocks.
        $this->app->forgetInstance(NotificationSender::class);
    }

    public function test_message_is_persisted_as_queued_and_then_processed_from_rabbitmq(): void
    {
        $sender = app(NotificationSender::class);

        $sender->dispatch(new SendNotificationDTO(
            channel: 'sms',
            message: 'integration-rmq-message',
            recipientIds: ['integration-rmq-user'],
            priority: 'normal'
        ));

        $this->assertDatabaseHas('notifications', [
            'recipient_id' => 'integration-rmq-user',
            'message' => 'integration-rmq-message',
            'status' => 'queued',
        ]);

        Artisan::call('queue:work', [
            'connection' => 'rabbitmq',
            '--once' => true,
            '--tries' => 3,
            '--sleep' => 1,
        ]);

        $this->assertDatabaseHas('notifications', [
            'recipient_id' => 'integration-rmq-user',
            'message' => 'integration-rmq-message',
            'status' => 'sent',
        ]);
    }

    public function test_duplicate_requests_are_deduplicated_on_enqueue_business_key(): void
    {
        $sender = app(NotificationSender::class);

        $dto = new SendNotificationDTO(
            channel: 'sms',
            message: 'integration-rmq-dedup',
            recipientIds: ['integration-rmq-dedup-user'],
            priority: 'normal'
        );

        $sender->dispatch($dto);
        $sender->dispatch($dto);

        $count = DB::table('notifications')
            ->where('recipient_id', 'integration-rmq-dedup-user')
            ->where('message', 'integration-rmq-dedup')
            ->count();

        $this->assertSame(1, $count, 'Exactly one notification must be persisted for duplicate request payload.');

        Artisan::call('queue:work', [
            'connection' => 'rabbitmq',
            '--once' => true,
            '--tries' => 3,
            '--sleep' => 1,
        ]);

        $this->assertDatabaseHas('notifications', [
            'recipient_id' => 'integration-rmq-dedup-user',
            'message' => 'integration-rmq-dedup',
            'status' => 'sent',
        ]);
    }

    private function rabbitMqAvailable(): bool
    {
        $host = (string) config('queue.connections.rabbitmq.host', 'rabbitmq');
        $port = (int) config('queue.connections.rabbitmq.port', 5672);

        $socket = @fsockopen($host, $port, $errno, $errstr, 1.0);

        if ($socket === false) {
            return false;
        }

        fclose($socket);

        return true;
    }
}
