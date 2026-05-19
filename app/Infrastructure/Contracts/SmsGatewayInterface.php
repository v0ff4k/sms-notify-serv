<?php

namespace Infrastructure\Contracts;

interface SmsGatewayInterface
{
    /**
     * Отправляет SMS-уведомление получателю.
     *
     * @param  string  $to  Номер телефона получателя в международном формате
     * @param  string  $message  Текст сообщения
     * @return bool Возвращает true при успешной отправке, false при ошибке
     *
     * @throws \Exception В случае критической ошибки при отправке
     */
    public function send(string $to, string $message): bool;
}
