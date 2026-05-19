<?php

namespace Tests\Feature\Notification;

use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Domain\ValueObjects\NotificationPriority;
use Mockery;
use Tests\TestCase;

class GetNotificationStatusTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_status_endpoint_returns_notifications_for_recipient(): void
    {
        $notification = new Notification(
            recipientId: 'user-1',
            channel: 'sms',
            message: 'hello',
            priority: NotificationPriority::NORMAL
        );

        $repository = Mockery::mock(NotificationRepositoryInterface::class);
        $repository->shouldReceive('findByRecipient')
            ->once()
            ->with('user-1', [])
            ->andReturn([$notification]);

        $this->app->instance(NotificationRepositoryInterface::class, $repository);

        $response = $this->getJson('/api/notifications/user-1');

        $response->assertOk()
            ->assertJsonPath('recipient_id', 'user-1')
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.channel', 'sms')
            ->assertJsonPath('items.0.message', 'hello');
    }

    public function test_status_endpoint_applies_status_filter(): void
    {
        $repository = Mockery::mock(NotificationRepositoryInterface::class);
        $repository->shouldReceive('findByRecipient')
            ->once()
            ->with('user-1', ['status' => 'sent'])
            ->andReturn([]);

        $this->app->instance(NotificationRepositoryInterface::class, $repository);

        $response = $this->getJson('/api/notifications/user-1?status=sent');

        $response->assertOk()
            ->assertJsonPath('recipient_id', 'user-1')
            ->assertJsonCount(0, 'items');
    }
}
