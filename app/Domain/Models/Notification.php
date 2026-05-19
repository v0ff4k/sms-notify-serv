<?php

namespace Domain\Models;

use Domain\ValueObjects\NotificationId;
use Domain\ValueObjects\NotificationPriority;
use Domain\ValueObjects\NotificationStatus;

class Notification
{
    private NotificationId $id;

    private string $recipientId;

    private string $channel;

    private string $message;

    private NotificationPriority $priority;

    private NotificationStatus $status;

    private array $metadata;

    private \DateTimeImmutable $createdAt;

    private ?\DateTimeImmutable $updatedAt;

    private ?\DateTimeImmutable $sentAt;

    private ?\DateTimeImmutable $deliveredAt;

    public function __construct(
        string $recipientId,
        string $channel,
        string $message,
        NotificationPriority $priority = NotificationPriority::NORMAL,
        array $metadata = []
    ) {
        $this->id = new NotificationId;
        $this->recipientId = $recipientId;
        $this->channel = $channel;
        $this->message = $message;
        $this->priority = $priority;
        $this->status = NotificationStatus::QUEUED;
        $this->metadata = $metadata;
        $this->createdAt = new \DateTimeImmutable;
        $this->updatedAt = new \DateTimeImmutable;
        $this->sentAt = null;
        $this->deliveredAt = null;
    }

    public function getId(): NotificationId
    {
        return $this->id;
    }

    public function getRecipientId(): string
    {
        return $this->recipientId;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getPriority(): NotificationPriority
    {
        return $this->priority;
    }

    public function getStatus(): NotificationStatus
    {
        return $this->status;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getSentAt(): ?\DateTimeImmutable
    {
        return $this->sentAt;
    }

    public function getDeliveredAt(): ?\DateTimeImmutable
    {
        return $this->deliveredAt;
    }

    public function markAsSent(?array $response = null): void
    {
        $this->status = NotificationStatus::SENT;
        $this->sentAt = new \DateTimeImmutable;
        $this->metadata['sent_response'] = $response;
        $this->updatedAt = new \DateTimeImmutable;
    }

    public function markAsDelivered(?array $deliveryInfo = null): void
    {
        $this->status = NotificationStatus::DELIVERED;
        $this->deliveredAt = new \DateTimeImmutable;
        $this->metadata['delivery_info'] = $deliveryInfo;
        $this->updatedAt = new \DateTimeImmutable;
    }

    public function markAsFailed(?string $error = null): void
    {
        $this->status = NotificationStatus::FAILED;
        $this->metadata['error'] = $error;
        $this->updatedAt = new \DateTimeImmutable;
    }

    public function canRetry(): bool
    {
        return $this->status->canRetry();
    }

    public static function fromArray(array $data): self
    {
        $notification = new self(
            $data['recipient_id'],
            $data['channel'],
            $data['message'],
            NotificationPriority::fromString($data['priority'] ?? 'normal'),
            $data['metadata'] ?? []
        );

        if (isset($data['id'])) {
            $notification->setPrivateProperty('id', new NotificationId($data['id']));
        }

        if (isset($data['status'])) {
            $notification->setPrivateProperty('status', NotificationStatus::from($data['status']));
        }

        if (isset($data['created_at'])) {
            $notification->setPrivateProperty('createdAt', new \DateTimeImmutable($data['created_at']));
        }

        if (isset($data['updated_at'])) {
            $notification->setPrivateProperty('updatedAt', new \DateTimeImmutable($data['updated_at']));
        }

        if (isset($data['sent_at'])) {
            $notification->setPrivateProperty('sentAt', new \DateTimeImmutable($data['sent_at']));
        }

        if (isset($data['delivered_at'])) {
            $notification->setPrivateProperty('deliveredAt', new \DateTimeImmutable($data['delivered_at']));
        }

        return $notification;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id->getValue(),
            'recipient_id' => $this->recipientId,
            'channel' => $this->channel,
            'message' => $this->message,
            'priority' => $this->priority->name,
            'status' => $this->status->value,
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
            'sent_at' => $this->sentAt?->format('Y-m-d H:i:s'),
            'delivered_at' => $this->deliveredAt?->format('Y-m-d H:i:s'),
        ];
    }

    private function setPrivateProperty(string $property, mixed $value): void
    {
        $reflection = new \ReflectionClass($this);
        $refProperty = $reflection->getProperty($property);
        $refProperty->setAccessible(true);
        $refProperty->setValue($this, $value);
    }
}
