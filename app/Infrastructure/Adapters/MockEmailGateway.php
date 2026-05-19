<?php

namespace Infrastructure\Adapters;

use Domain\Contracts\EmailGatewayInterface;

class MockEmailGateway implements EmailGatewayInterface
{
    public function send(string $to, string $message): bool
    {
        \Log::info('Mock Email sent', [
            'to' => $to,
            'message' => $message,
        ]);

        return true;
    }
}
