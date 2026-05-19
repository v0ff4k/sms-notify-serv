<?php

namespace Domain\Contracts;

interface SmsGatewayInterface
{
    /**
     * Send a SMS message.
     *
     * @param  string  $to  Recipient phone number in E.164 format
     * @param  string  $message  Text of the message
     * @return bool True on successful dispatch, false otherwise
     */
    public function send(string $to, string $message): bool;
}
