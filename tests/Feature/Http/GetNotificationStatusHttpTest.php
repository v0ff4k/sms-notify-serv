<?php

namespace Tests\Feature\Http;

use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Domain\ValueObjects\NotificationPriority;
use Mockery;
use Tests\TestCase;

class GetNotificationStatusHttpTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_validates_status_query_param(): void
    {
        $response = $this->getJson('/api/notifications/user-x?status=bad-status');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_it_returns_filtered_items_for_valid_status_param(): void
    {
        $notification = new Notification('user-x', 'sms', 'hello', NotificationPriority::HIGH);

        $repository = Mockery::mock(NotificationRepositoryInterface::class);
        $repository->shouldReceive('findByRecipient')
            ->once()
            ->with('user-x', ['status' => 'sent'])
            ->andReturn([$notification]);

        $this->app->instance(NotificationRepositoryInterface::class, $repository);

        $response = $this->getJson('/api/notifications/user-x?status=sent');

        $response->assertOk()
            ->assertJsonPath('recipient_id', 'user-x')
            ->assertJsonCount(1, 'items');
    }
}
