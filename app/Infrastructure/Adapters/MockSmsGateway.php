<?php

namespace Infrastructure\Adapters;

use Domain\Contracts\SmsGatewayInterface;

class MockSmsGateway implements SmsGatewayInterface
{
    public function send(string $to, string $message): bool
    {
        \Log::info('Mock SMS sent', [
            'to' => $to,
            'message' => $message,
        ]);

        return true;
    }
}
