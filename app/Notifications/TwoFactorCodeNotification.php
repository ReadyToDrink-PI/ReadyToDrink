<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    public function __construct(public string $code) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Seu código de verificação - Ready To Drink')
            ->greeting('Olá, '.($notifiable->name ?? 'usuário').'!')
            ->line('Recebemos uma tentativa de acesso à sua conta.')
            ->line('Seu código de verificação é: **'.$this->code.'**')
            ->line('Este código é válido por 3 minutos e pode ser usado apenas uma vez.')
            ->line('Se você não tentou acessar sua conta, ignore este e-mail.');
    }
}
