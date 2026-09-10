<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeReinitialisationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public string $prenom
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Code de réinitialisation du mot de passe',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.code-reinitialisation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}