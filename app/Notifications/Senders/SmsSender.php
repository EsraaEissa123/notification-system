<?php

namespace App\Notifications\Senders;

use App\Notifications\Contracts\NotificationSender;
use Illuminate\Support\Facades\Log;

class SmsSender implements NotificationSender
{
    public function send(string $message): void
    {
        // In a real application, this would call an SMS gateway API.
        Log::info("Sending SMS: " . $message);
        dump("SMS sent: " . $message);
    }
}
