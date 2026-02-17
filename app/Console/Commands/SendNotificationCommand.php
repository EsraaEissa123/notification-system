<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:send {type : The type of notification (email, sms, push)} {message : The message to send}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a notification via a specific type using the Factory Method pattern';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $type = $this->argument('type');
        $message = $this->argument('message');

        try {
            // Using the Factory to get the appropriate sender
            $sender = \App\Notifications\Factories\NotificationSenderFactory::make($type);
            
            // Sending the notification
            $sender->send($message);

            $this->info("Notification processed successfully.");
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());
        } catch (\Exception $e) {
            $this->error("An unexpected error occurred: " . $e->getMessage());
        }
    }
}
