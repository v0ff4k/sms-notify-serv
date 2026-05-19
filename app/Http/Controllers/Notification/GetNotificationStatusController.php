<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\GetNotificationStatusRequest;
use Application\DTO\GetNotificationStatusDTO;
use Domain\Repositories\NotificationRepositoryInterface;
use Illuminate\Http\JsonResponse;

final class GetNotificationStatusController extends Controller
{
    public function __construct(private NotificationRepositoryInterface $repository) {}

    public function __invoke(string $recipientId, GetNotificationStatusRequest $request): JsonResponse
    {
        $dto = new GetNotificationStatusDTO(
            recipientId: $recipientId,
            status: $request->validated('status')
        );

        $notifications = $this->repository->findByRecipient($dto->recipientId, $dto->toFilters());

        return response()->json([
            'recipient_id' => $dto->recipientId,
            'items' => array_map(static fn ($notification) => $notification->toArray(), $notifications),
        ]);
    }
}
