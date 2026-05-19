<?php

namespace Domain\ValueObjects;

use Ramsey\Uuid\Uuid;

class NotificationId
{
    private string $value;

    public function __construct(?string $value = null)
    {
        $this->value = $value ?? Uuid::uuid4()->toString();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(NotificationId $other): bool
    {
        return $this->value === $other->value;
    }
}
