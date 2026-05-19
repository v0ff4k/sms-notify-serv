<?php

namespace Domain\Repositories;

use Domain\Models\Notification;

interface NotificationRepositoryInterface
{
    public function findById(string $id): ?Notification;

    public function save(Notification $notification): Notification;

    public function updateStatus(string $id, string $status): void;

    public function findByRecipient(string $recipientId, array $filters = []): array;

    public function getStatisticsByRecipient(string $recipientId): array;
}
