<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class UserApproved extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Account Approved')
                    ->greeting('Hello '.$notifiable->name)
                    ->line('Your account has been approved by the administrator.')
                    ->action('Go to Dashboard', url('/dashboard'))
                    ->line('Thank you for registering!');
    }
}
