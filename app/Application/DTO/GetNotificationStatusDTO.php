<?php

namespace Application\DTO;

final class GetNotificationStatusDTO
{
    public function __construct(
        public string $recipientId,
        public ?string $status = null
    ) {}

    public function toFilters(): array
    {
        if ($this->status === null) {
            return [];
        }

        return ['status' => $this->status];
    }
}
