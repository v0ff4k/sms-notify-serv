<?php

namespace Application\Services;

use Application\DTO\SendNotificationDTO;
use Domain\Contracts\EmailGatewayInterface;
use Domain\Contracts\SmsGatewayInterface;
use Domain\Events\NotificationSent;
use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Domain\ValueObjects\NotificationPriority;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Cache;
use Infrastructure\Jobs\ProcessNotificationJob;
use Psr\Log\LoggerInterface;
use Throwable;

class NotificationSender
{
    public function __construct(
        private NotificationRepositoryInterface $repo,
        private LoggerInterface $log,
        private SmsGatewayInterface $smsGateway,
        private EmailGatewayInterface $emailGateway,
        private Dispatcher $events
    ) {}

    public function sendOne(Notification $notification): void
    {
        $this->process($notification);
    }

    private function process(Notification $notification): void
    {
        if (! Cache::add($this->processDedupKey($notification), true, now()->addDay())) {
            $this->log->info('Notification process deduplicated', ['id' => $notification->getId()->getValue()]);

            return;
        }

        $attempt = 0;
        $maxAttempts = 3;
        $sent = false;

        while ($attempt < $maxAttempts && ! $sent) {
            try {
                $this->gatewayForChannel($notification->getChannel())
                    ->send($notification->getRecipientId(), $notification->getMessage());

                $notification->markAsSent();
                $this->events->dispatch(new NotificationSent($notification));
                $sent = true;
            } catch (Throwable $e) {
                $attempt++;
                $this->log->warning('Notification send attempt failed', [
                    'id' => $notification->getId()->getValue(),
                    'attempt' => $attempt,
                    'error' => $e->getMessage(),
                ]);

                if ($attempt >= $maxAttempts) {
                    $notification->markAsFailed($e->getMessage());
                }
            }
        }

        $this->repo->save($notification);
    }

    private function processDedupKey(Notification $notification): string
    {
        return 'notification:process:'.md5(
            $notification->getRecipientId().'|'.$notification->getChannel().'|'.$notification->getMessage()
        );
    }

    private function gatewayForChannel(string $channel): SmsGatewayInterface|EmailGatewayInterface
    {
        return match (strtolower($channel)) {
            'email' => $this->emailGateway,
            default => $this->smsGateway,
        };
    }

    public function dispatch(SendNotificationDTO $dto): void
    {
        $notification = $this->createNotification($dto);

        if (! Cache::add($this->enqueueDedupKey($notification), true, now()->addMinutes(30))) {
            $this->log->info('Notification enqueue deduplicated', ['recipient_id' => $notification->getRecipientId()]);

            return;
        }

        $this->repo->save($notification);
        ProcessNotificationJob::dispatch($notification);
    }

    private function createNotification(SendNotificationDTO $dto): Notification
    {
        return new Notification(
            recipientId: $dto->recipientIds[0],
            channel: $dto->channel,
            message: $dto->message,
            priority: NotificationPriority::fromString($dto->priority)
        );
    }

    private function enqueueDedupKey(Notification $notification): string
    {
        return 'notification:enqueue:'.md5(
            $notification->getRecipientId().'|'.$notification->getChannel().'|'.$notification->getMessage()
        );
    }

    /**
     * @param  Notification[]  $notifications
     */
    public function sendBatch(array $notifications): void
    {
        usort(
            $notifications,
            fn (Notification $a, Notification $b) => $b->getPriority()->getValue() <=> $a->getPriority()->getValue()
        );

        foreach ($notifications as $notification) {
            $this->process($notification);
        }
    }
}
