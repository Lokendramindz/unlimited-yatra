<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminFormSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $formName,
        public array $details,
        public string $siteName,
        public string $siteUrl,
        public string $siteEmail,
        public string $siteTagline,
        public string $siteLogoUrl,
        public bool $siteLogoIsCustom,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New '.$this->formName.' | '.$this->siteName);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-form-submission',
            text: 'emails.text.admin-form-submission',
        );
    }
}
