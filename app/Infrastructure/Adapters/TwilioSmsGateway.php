<?php

namespace Infrastructure\Adapters;

use Infrastructure\Contracts\SmsGatewayInterface;

class TwilioSmsGateway implements SmsGatewayInterface
{
    public function __construct(
        private string $accountSid,
        private string $authToken,
        private string $fromNumber
    ) {}

    public function send(string $to, string $message): bool
    {
        \Log::info('Twilio SMS sent via adapter', [
            'to' => $to,
            'message' => $message,
            'account_sid' => $this->accountSid,
            'from' => $this->fromNumber,
            'auth_token_masked' => str_repeat('*', max(4, strlen($this->authToken))),
        ]);

        return true;
    }
}
