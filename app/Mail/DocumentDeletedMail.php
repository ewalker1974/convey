<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentDeletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $deletedFilename,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'The file is deleted',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.document-deleted',
            with: [
                'deletedFilename' => $this->deletedFilename,
            ],
        );
    }
}
