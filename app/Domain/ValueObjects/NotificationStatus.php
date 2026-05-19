<?php

namespace Domain\ValueObjects;

enum NotificationStatus: string
{
    case QUEUED = 'queued'; // в очереди (сообщение принято и ожидает отправки);
    case SENT = 'sent'; // отправлено (передано шлюзу/провайдеру);
    case DELIVERED = 'delivered'; // доставлено (подтверждено провайдером);
    case FAILED = 'failed'; // отброшено (ошибка доставки, несуществующий номер/email и т.д.).

    public function isFinal(): bool
    {
        return in_array($this, [self::DELIVERED, self::FAILED], true);
    }

    public function canRetry(): bool
    {
        return $this === self::FAILED;
    }
}
