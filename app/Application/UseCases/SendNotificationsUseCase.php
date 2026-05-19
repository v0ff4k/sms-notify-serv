<?php

namespace Application\UseCases;

use Domain\Events\NotificationWasCreated;
use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Illuminate\Contracts\Events\Dispatcher;

class SendNotificationsUseCase
{
    public function __construct(
        private NotificationRepositoryInterface $repository,
        private Dispatcher $eventDispatcher
    ) {}

    public function execute(array $recipients, string $channel, string $message, array $metadata = []): array
    {
        $notifications = [];

        foreach ($recipients as $recipientId) {
            $notification = new Notification(
                $recipientId,
                $channel,
                $message,
                metadata: array_merge($metadata, ['recipient_index' => array_search($recipientId, $recipients) + 1])
            );

            $this->repository->save($notification);
            $this->eventDispatcher->dispatch(new NotificationWasCreated($notification));

            $notifications[] = $notification;
        }

        return $notifications;
    }
}
