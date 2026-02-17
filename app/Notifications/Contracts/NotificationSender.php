<?php

namespace App\Notifications\Contracts;

interface NotificationSender
{
    /**
     * Send a notification with the given message.
     *
     * @param string $message
     * @return void
     */
    public function send(string $message): void;
}
