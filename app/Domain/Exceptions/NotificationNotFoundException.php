<?php

namespace Domain\Exceptions;

use Exception;

class NotificationNotFoundException extends Exception
{
    public static function withId(string $id): self
    {
        return new self("Notification with ID {$id} not found.");
    }
}
