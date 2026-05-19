<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Domain\ValueObjects\NotificationPriority;
use Domain\ValueObjects\NotificationStatus;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $recipient_id
 * @property string $channel
 * @property string $message
 * @property string $priority
 * @property string $status
 * @property array $metadata
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 * @property CarbonImmutable|null $sent_at
 * @property CarbonImmutable|null $delivered_at
 */
class Notification extends Model
{
    protected $table = 'notifications';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'priority' => NotificationPriority::class,
        'status' => NotificationStatus::class,
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];
}
