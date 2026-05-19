<?php

namespace Tests\Integration\Infrastructure;

use Domain\Models\Notification;
use Domain\ValueObjects\NotificationPriority;
use Illuminate\Support\Facades\DB;
use Infrastructure\Repositories\EloquentNotificationRepository;
use Tests\TestCase;

class NotificationRepositoryIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        DB::table('notifications')->delete();
    }

    public function test_it_persists_notification_with_priority_and_status(): void
    {
        $repository = app(EloquentNotificationRepository::class);

        $notification = new Notification(
            recipientId: 'integration-user',
            channel: 'sms',
            message: 'integration-message',
            priority: NotificationPriority::URGENT
        );

        $saved = $repository->save($notification);

        $this->assertSame('integration-user', $saved->getRecipientId());
        $this->assertSame('URGENT', $saved->getPriority()->name);
        $this->assertSame('queued', $saved->getStatus()->value);
    }

    public function test_it_filters_notifications_by_status_for_recipient(): void
    {
        $repository = app(EloquentNotificationRepository::class);

        $sent = new Notification('integration-filter-user', 'sms', 'sent-msg', NotificationPriority::NORMAL);
        $sent->markAsSent();

        $queued = new Notification('integration-filter-user', 'sms', 'queued-msg', NotificationPriority::LOW);

        $repository->save($sent);
        $repository->save($queued);

        $result = $repository->findByRecipient('integration-filter-user', ['status' => 'sent']);

        $this->assertCount(1, $result);
        $this->assertSame('sent', $result[0]->getStatus()->value);
    }
}
