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
        $this->feedback = $feedback;
        $this->fromEmail = $feedback->email ?: env('MAIL_FROM_ADDRESS');
        //$this->fromEmail = env('MAIL_FROM_ADDRESS');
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
