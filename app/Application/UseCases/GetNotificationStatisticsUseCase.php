<?php

namespace Application\UseCases;

use Domain\Repositories\NotificationRepositoryInterface;

class GetNotificationStatisticsUseCase
{
    public function __construct(
        private NotificationRepositoryInterface $repository
    ) {}

    public function execute(string $recipientId): array
    {
        return $this->repository->getStatisticsByRecipient($recipientId);
    }
}
