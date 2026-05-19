<?php

namespace Infrastructure\Listeners;

use Domain\Events\NotificationSent;
use Psr\Log\LoggerInterface;

class LogNotificationStatusListener
{
    public function __construct(private LoggerInterface $log) {}

    public function handle(NotificationSent $event): void
    {
        $notification = $event->notification;

        $this->log->info('Notification sent successfully', [
            'notification_id' => $notification->getId()->getValue(),
            'channel' => $notification->getChannel(),
            'recipient' => $notification->getRecipientId(),
            'status' => $notification->getStatus()->value,
        ]);
    }
}
