<?php

namespace Domain\ValueObjects;

enum NotificationPriority: int
{
    case LOW = 1;
    case NORMAL = 2;
    case HIGH = 3;
    case URGENT = 4;

    public function getValue(): int
    {
        return $this->value;
    }

    public function isHighPriority(): bool
    {
        return $this->value >= self::HIGH->value;
    }

    public function isUrgent(): bool
    {
        return $this->value === self::URGENT->value;
    }

    public static function fromString(string $priority): self
    {
        return match (strtolower($priority)) {
            'low' => self::LOW,
            'normal' => self::NORMAL,
            'high' => self::HIGH,
            'urgent' => self::URGENT,
            default => self::NORMAL,
        };
    }
}
