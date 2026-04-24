<?php

namespace App\Jobs;

use App\Mail\DocumentDeletedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDocumentDeletedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $filename,
    ) {}

    public function handle(): void
    {
        $notifyAddress = config('mail.notify_address');
        Mail::to($notifyAddress)->send(new DocumentDeletedMail($this->filename));
    }
}
