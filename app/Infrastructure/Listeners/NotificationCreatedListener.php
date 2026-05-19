<?php

namespace App\Infrastructure\Listeners;

use Domain\Events\NotificationWasCreated;
use Infrastructure\Jobs\ProcessNotificationJob;

class NotificationCreatedListener
{
    public function handle(NotificationWasCreated $event): void
    {
        ProcessNotificationJob::dispatch($event->notification);
    }
}
