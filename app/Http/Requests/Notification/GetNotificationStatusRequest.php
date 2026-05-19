<?php

namespace App\Http\Requests\Notification;

use Domain\ValueObjects\NotificationStatus;
use Illuminate\Foundation\Http\FormRequest;

final class GetNotificationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'sometimes',
                'string',
                'in:'.implode(',', array_map(
                    static fn (NotificationStatus $status) => $status->value,
                    NotificationStatus::cases()
                )),
            ],
        ];
    }
}
