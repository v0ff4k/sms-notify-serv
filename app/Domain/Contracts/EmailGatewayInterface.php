<?php

namespace Domain\Contracts;

interface EmailGatewayInterface
{
    /**
     * Send an email message.
     *
     * @param  string  $to  Recipient email
     * @param  string  $message  Message body
     */
    public function send(string $to, string $message): bool;
}
