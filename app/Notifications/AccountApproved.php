<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountApproved extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre compte a été validé')
            ->greeting('Bonjour,')
            ->line('Votre compte a été validé. Vous pouvez maintenant utiliser le générateur de fiches techniques.')
            ->action('Se connecter', route('login'))
            ->salutation('Orcival');
    }
}
