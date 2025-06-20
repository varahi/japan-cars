<?php

namespace App\Mail;

use App\Models\Feedback;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackCallFormMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public Feedback $feedback;
    public string $fromEmail; // новое поле для динамического email

    /**
     * Create a new message instance.
     */
    public function __construct(Feedback $feedback)
    {
        $this->feedback = $feedback;
        //$this->fromEmail = $feedback->email ?: env('MAIL_FROM_ADDRESS');
        $this->fromEmail = env('MAIL_FROM_ADDRESS');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новое обращение из формы заказа звонка',
            from: new Address($this->fromEmail, $this->feedback->name),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.feedback_call_form',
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
