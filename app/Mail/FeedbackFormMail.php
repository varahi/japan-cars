<?php

namespace App\Mail;

use App\Models\Feedback;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackFormMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public Feedback $feedback;
    public string $fromEmail; // dynamic email

    /**
     * Create a new message instance.
     */
    public function __construct(Feedback $feedback, string $subject, string $view)
    {
        if ($feedback->email) {
            $this->fromEmail = $feedback->email; // Email from feedback
        } elseif (env('MAIL_TO_ADDRESS') !== null) {
            $this->fromEmail = env('MAIL_FROM_ADDRESS'); // Email from .env
        } else {
            //$this->fromEmail = config('mail.mail_from_address'); // Email from config
            $this->fromEmail = 'info@t3dev.ru';
        }

        $this->feedback = $feedback;
        //$this->fromEmail = $feedback->email ?: env('MAIL_FROM_ADDRESS');
        $this->subject = $subject;
        $this->view = $view;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
            from: new Address($this->fromEmail, $this->feedback->name),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->view,
            with: [
                'contact' => $this->feedback,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
