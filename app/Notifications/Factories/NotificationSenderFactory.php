<?php

namespace App\Notifications\Factories;

use App\Notifications\Contracts\NotificationSender;
use App\Notifications\Senders\EmailSender;
use App\Notifications\Senders\PushSender;
use App\Notifications\Senders\SmsSender;
use InvalidArgumentException;

class NotificationSenderFactory
{
    /**
     * Create a notification sender based on the type.
     *
     * @param string $type
     * @return NotificationSender
     * @throws InvalidArgumentException
     */
    public static function make(string $type): NotificationSender
    {
        return match (strtolower($type)) {
            'email' => new EmailSender(),
            'sms'   => new SmsSender(),
            'push'  => new PushSender(),
            default => throw new InvalidArgumentException("Unknown notification type: {$type}"),
        };
    }
}
