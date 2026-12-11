<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $mailSubject,
        public string $customerName,
        public string $thanksMessage,
        public string $siteName,
        public string $siteUrl,
        public string $siteEmail,
        public string $formName,
        public string $customerHeading,
        public string $siteTagline,
        public string $siteLogoUrl,
        public bool $siteLogoIsCustom,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->mailSubject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer-thank-you',
            text: 'emails.text.customer-thank-you',
        );
    }
}
