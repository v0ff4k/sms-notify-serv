<?php

namespace Application\DTO;

final class SendNotificationDTO
{
    public function __construct(
        public string $channel,
        public string $message,
        /** @var string[] */
        public array $recipientIds,
        public string $priority = 'normal',
    ) {}
}
