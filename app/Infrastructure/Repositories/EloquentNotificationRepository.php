<?php

namespace Infrastructure\Repositories;

use App\Models\Notification as NotificationModel;
use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Domain\ValueObjects\NotificationPriority;
use Domain\ValueObjects\NotificationStatus;
use Illuminate\Support\Facades\DB;

class EloquentNotificationRepository implements NotificationRepositoryInterface
{
    public function findById(string $id): ?Notification
    {
        $model = NotificationModel::find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function save(Notification $notification): Notification
    {
        $data = $this->toArray($notification);
        $model = NotificationModel::updateOrCreate(['id' => $notification->getId()->getValue()], $data);

        return $this->toDomain($model);
    }

    public function updateStatus(string $id, string $status): void
    {
        $model = NotificationModel::findOrFail($id);
        $model->status = $status;
        $model->save();
    }

    public function findByRecipient(string $recipientId, array $filters = []): array
    {
        $query = NotificationModel::where('recipient_id', $recipientId);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get()->map(fn (NotificationModel $model) => $this->toDomain($model))->all();
    }

    public function getStatisticsByRecipient(string $recipientId): array
    {
        return NotificationModel::where('recipient_id', $recipientId)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    private function toArray(Notification $notification): array
    {
        return [
            'recipient_id' => $notification->getRecipientId(),
            'channel' => $notification->getChannel(),
            'message' => $notification->getMessage(),
            'priority' => $notification->getPriority()->value,
            'status' => $notification->getStatus()->value,
            'metadata' => $notification->getMetadata(),
            'sent_at' => $notification->getSentAt()?->format('Y-m-d H:i:s'),
            'delivered_at' => $notification->getDeliveredAt()?->format('Y-m-d H:i:s'),
        ];
    }

    private function toDomain(NotificationModel $model): Notification
    {
        $priority = $model->priority;
        $status = $model->status;

        $priorityValue = $priority instanceof NotificationPriority ? strtolower($priority->name) : (string) $priority;
        $statusValue = $status instanceof NotificationStatus ? $status->value : (string) $status;

        return Notification::fromArray([
            'id' => $model->id,
            'recipient_id' => $model->recipient_id,
            'channel' => $model->channel,
            'message' => $model->message,
            'priority' => $priorityValue,
            'status' => $statusValue,
            'metadata' => $model->metadata,
            'created_at' => (string) $model->created_at,
            'updated_at' => (string) $model->updated_at,
            'sent_at' => $model->sent_at?->toDateTimeString(),
            'delivered_at' => $model->delivered_at?->toDateTimeString(),
        ]);
    }
}
