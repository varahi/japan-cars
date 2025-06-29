<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Queue\SerializesModels;

class CustomVerifyEmail extends VerifyEmail
{
    use Queueable;
    use SerializesModels;

    protected function buildMailMessage($url)
    {
        return (new MailMessage())
            ->subject('Пожалуйста, подтвердите ваш адрес электронной почты')
            ->greeting('Здравствуйте!')
            ->line('Пожалуйста, подтвердите, что вы являетесь владельцем этого адреса электронной почты.')
            ->action('Подтвердить Email', $url)
            ->line('Если вы не создали аккаунт, проигнорируйте это сообщение.');
    }
}
