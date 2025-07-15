<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class CustomVerifyEmail extends VerifyEmail
{
    use Queueable;
    use SerializesModels;

    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage())
            ->subject('Пожалуйста, подтвердите ваш адрес электронной почты')
            ->view('emails.verify', [
                'verificationUrl' => $verificationUrl,
                'user' => $notifiable,
            ]);
    }

//    public function toMail($notifiable)
//    {
//        $verificationUrl = $this->verificationUrl($notifiable);
//
//        $data = [
//            'verificationUrl' => $verificationUrl,
//            'user' => $notifiable,
//        ];
//
//        Mail::send('emails.verify', $data, function ($message) use ($notifiable) {
//            $message->to($notifiable->email)
//                ->subject('Пожалуйста, подтвердите ваш адрес электронной почты');
//        });
//
//        //return $this; // Возвратите $this, если нужно для вызова цепочки
//        return redirect()->route('profile.profile')->with('success', __('messages.check_email'));
//    }

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(config('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
