<?php

namespace Domain\Events;

use Domain\Models\Notification;

class NotificationStatusChanged
{
    public function __construct(
        public Notification $notification,
        public string $oldStatus,
        public string $newStatus
    ) {}
}
