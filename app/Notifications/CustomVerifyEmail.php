<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class CustomVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('Пожалуйста, подтвердите ваш адрес электронной почты')
            ->greeting('Здравствуйте!')
            ->line('Пожалуйста, подтвердите, что вы являетесь владельцем этого адреса электронной почты.')
            ->action('Подтвердить Email', $url)
            ->line('Если вы не создали аккаунт, проигнорируйте это сообщение.');
    }
}
