<?php

namespace Infrastructure\Jobs;

use Application\Services\NotificationSender;
use Domain\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private Notification $notification) {}

    public function handle(NotificationSender $sender): void
    {
        $sender->sendOne($this->notification);
    }
}
