<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserAwaitingApproval extends Notification
{
    public function __construct(public User $user)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // The name is typed by a stranger: keep it from becoming a link in the mail.
        $name = preg_replace('/[\[\]()<>*`]/', '', $this->user->name);

        return (new MailMessage)
            ->subject('Nouvelle inscription à valider')
            ->greeting('Bonjour,')
            ->line('Un nouvel utilisateur a vérifié son adresse email et demande un accès au générateur de fiches techniques.')
            ->line('Nom : '.$name)
            ->line('Email : '.$this->user->email)
            ->action('Valider le compte', route('admin.dashboard'))
            ->salutation('Orcival');
    }
}
