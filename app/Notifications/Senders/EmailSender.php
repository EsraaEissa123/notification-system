<?php

namespace App\Notifications\Senders;

use App\Notifications\Contracts\NotificationSender;
use Illuminate\Support\Facades\Log;

class EmailSender implements NotificationSender
{
    public function send(string $message): void
    {
        // In a real application, this would call an email service or use Laravel's Mail facade.
        Log::info("Sending Email: " . $message);
        dump("Email sent: " . $message);
    }
}
