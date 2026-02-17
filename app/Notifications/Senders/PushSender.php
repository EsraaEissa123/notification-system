<?php

namespace App\Notifications\Senders;

use App\Notifications\Contracts\NotificationSender;
use Illuminate\Support\Facades\Log;

class PushSender implements NotificationSender
{
    public function send(string $message): void
    {
        // In a real application, this would call a push notification service like Firebase (FCM).
        Log::info("Sending Push Notification: " . $message);
        dump("Push notification sent: " . $message);
    }
}
