<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AnswerFormMail extends Mailable
{
    use Queueable;

    use SerializesModels;

    public Ticket $ticket;

    public string $fromEmail;
    public string $fromName;

    public string $answer;

    /**
     * Create a new message instance.
     */
    public function __construct(Ticket $ticket, string $answer)
    {
        $this->ticket = $ticket;
        $this->fromEmail = env('MAIL_FROM_ADDRESS');
        $this->fromName = env('MAIL_FROM_NAME');
        $this->answer = $answer;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новый ответ из службы поддержки',
            from: new Address($this->fromEmail, $this->fromName),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.answer_form',
            with: [
                'ticket' => $this->ticket,
                'fromEmail' =>  $this->fromEmail,
                'fromName' =>  $this->fromName,
                'answer' =>  $this->answer,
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
