<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BulkDocumentDeletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly array $deletedFilenames,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'The files are deleted',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bulk-document-deleted',
            with: [
                'deletedFilenames' => implode(', ', $this->deletedFilenames),
            ],
        );
    }
}
