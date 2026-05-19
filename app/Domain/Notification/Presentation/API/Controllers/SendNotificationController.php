<?php

namespace App\Domain\Notification\Presentation\API\Controllers;

use App\Domain\Notification\Presentation\API\Requests\SendNotificationRequest;
use App\Http\Controllers\Controller;
use Application\DTO\SendNotificationDTO;
use Application\Services\NotificationSender;
use Domain\Models\Notification;
use Domain\ValueObjects\NotificationPriority;
use Illuminate\Http\JsonResponse;

final class SendNotificationController extends Controller
{
    public function __construct(private NotificationSender $sender) {}

    public function __invoke(SendNotificationRequest $request): JsonResponse
    {
        $dto = new SendNotificationDTO(
            channel: $request->string('channel')->value(),
            message: $request->string('message')->value(),
            recipientIds: $request->input('recipient_ids', []),
            priority: $request->input('priority', 'normal')
        );

        $priority = NotificationPriority::fromString($dto->priority);

        if ($priority->isHighPriority()) {
            $this->sender->sendBatch([$this->createNotification($dto)]);
        } else {
            $this->sender->dispatch($dto);
        }

        return response()->json(['status' => 'queued'], 202);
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
}
