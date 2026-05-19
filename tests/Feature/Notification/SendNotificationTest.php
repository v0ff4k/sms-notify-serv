<?php

namespace Tests\Feature\Notification;

use Application\Services\NotificationSender;
use Mockery;
use Tests\TestCase;

class SendNotificationTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_send_endpoint_returns_accepted_for_normal_priority(): void
    {
        $sender = Mockery::mock(NotificationSender::class);
        $sender->shouldReceive('dispatch')->once();
        $sender->shouldReceive('sendBatch')->never();
        $this->app->instance(NotificationSender::class, $sender);

        $response = $this->postJson('/api/notifications/send', [
            'channel' => 'sms',
            'message' => 'test message',
            'recipient_ids' => ['user-1'],
            'priority' => 'normal',
        ]);

        $response->assertStatus(202)
            ->assertJson(['status' => 'queued']);
    }

    public function test_send_endpoint_uses_immediate_path_for_high_priority(): void
    {
        $sender = Mockery::mock(NotificationSender::class);
        $sender->shouldReceive('sendBatch')->once();
        $sender->shouldReceive('dispatch')->never();
        $this->app->instance(NotificationSender::class, $sender);

        $response = $this->postJson('/api/notifications/send', [
            'channel' => 'sms',
            'message' => 'urgent message',
            'recipient_ids' => ['user-1'],
            'priority' => 'high',
        ]);

        $response->assertStatus(202)
            ->assertJson(['status' => 'queued']);
    }

    public function test_send_endpoint_validates_payload(): void
    {
        $response = $this->postJson('/api/notifications/send', [
            'channel' => 'sms',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message', 'recipient_ids']);
    }
}
