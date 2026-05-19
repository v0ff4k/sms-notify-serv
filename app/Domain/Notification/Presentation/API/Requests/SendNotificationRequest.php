<?php

namespace App\Domain\Notification\Presentation\API\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SendNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // публичный доступ для микросервиса
        return true;
    }

    /**
     * @todo hardcode-2-const
     */
    public function rules(): array
    {
        return [
            'channel' => ['required', 'string', 'in:sms,email'],
            'message' => ['required', 'string'],
            'recipient_ids' => ['required', 'array'],
            'recipient_ids.*' => ['string'],
            'priority' => ['sometimes', 'string', 'in:normal,high,urgent'],
        ];
    }
}
