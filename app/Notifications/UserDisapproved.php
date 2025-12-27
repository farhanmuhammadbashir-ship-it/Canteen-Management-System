<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class UserDisapproved extends Notification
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
                    ->subject('Account Not Approved')
                    ->greeting('Hello '.$notifiable->name)
                    ->line('Your account was not approved by the administrator.')
                    ->line('If you think this is a mistake, please contact support.')
                    ->line('Thank you.');
    }
}
