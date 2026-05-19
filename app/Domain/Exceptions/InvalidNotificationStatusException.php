<?php

namespace Domain\Exceptions;

use Exception;

class InvalidNotificationStatusException extends Exception
{
    public static function cannotTransition(string $from, string $to): self
    {
        return new self("Cannot transition status from {$from} to {$to}.");
    }
}
