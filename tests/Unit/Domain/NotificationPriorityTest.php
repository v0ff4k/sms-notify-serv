<?php

namespace Tests\Unit\Domain;

use Domain\ValueObjects\NotificationPriority;
use PHPUnit\Framework\TestCase;

class NotificationPriorityTest extends TestCase
{
    public function test_from_string_maps_values_correctly(): void
    {
        $this->assertSame(NotificationPriority::LOW, NotificationPriority::fromString('low'));
        $this->assertSame(NotificationPriority::NORMAL, NotificationPriority::fromString('normal'));
        $this->assertSame(NotificationPriority::HIGH, NotificationPriority::fromString('high'));
        $this->assertSame(NotificationPriority::URGENT, NotificationPriority::fromString('urgent'));
    }

    public function test_unknown_priority_falls_back_to_normal(): void
    {
        $this->assertSame(NotificationPriority::NORMAL, NotificationPriority::fromString('unknown'));
    }

    public function test_high_priority_flags(): void
    {
        $this->assertTrue(NotificationPriority::HIGH->isHighPriority());
        $this->assertTrue(NotificationPriority::URGENT->isUrgent());
        $this->assertFalse(NotificationPriority::LOW->isHighPriority());
    }
}
