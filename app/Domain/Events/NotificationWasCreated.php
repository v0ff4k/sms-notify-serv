<?php

namespace Domain\Events;

use Domain\Models\Notification;

class NotificationWasCreated
{
    public function __construct(
        public Notification $notification
    ) {}
}
