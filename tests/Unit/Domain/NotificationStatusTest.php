<?php

namespace Tests\Unit\Domain;

use Domain\ValueObjects\NotificationStatus;
use PHPUnit\Framework\TestCase;

class NotificationStatusTest extends TestCase
{
    public function test_final_statuses_are_detected(): void
    {
        $this->assertTrue(NotificationStatus::DELIVERED->isFinal());
        $this->assertTrue(NotificationStatus::FAILED->isFinal());
        $this->assertFalse(NotificationStatus::SENT->isFinal());
        $this->assertFalse(NotificationStatus::QUEUED->isFinal());
    }

    public function test_only_failed_status_can_retry(): void
    {
        $this->assertTrue(NotificationStatus::FAILED->canRetry());
        $this->assertFalse(NotificationStatus::DELIVERED->canRetry());
        $this->assertFalse(NotificationStatus::SENT->canRetry());
    }
}
