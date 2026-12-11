<?php

namespace App\Services;

use App\Mail\AdminFormSubmissionMail;
use App\Mail\CustomerThankYouMail;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use LogicException;

class PublicFormMailer
{
    public function send(
        string $formName,
        array $details,
        string $customerEmail,
        string $customerName,
        string $thanksMessage,
    ): void {
        $adminEmail = Setting::where('key', 'email')->value('value');
        if (! is_string($adminEmail) || ! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            throw new LogicException('Set a valid site email in Admin > Site Settings to receive form notifications.');
        }

        $siteName = Setting::where('key', 'site_name')->value('value') ?: 'Unlimited Yatra';
        $siteTagline = Setting::where('key', 'tagline')->value('value') ?: 'Tailor-made pilgrimage journeys.';
        $siteUrl = url('/');
        $logos = Setting::whereIn('key', ['footer_logo', 'header_logo'])->pluck('value', 'key');
        $logoPath = $logos->get('footer_logo') ?: $logos->get('header_logo');
        $siteLogoIsCustom = is_string($logoPath) && $logoPath !== '';
        $siteLogoUrl = $siteLogoIsCustom
            ? (preg_match('~^https?://~i', $logoPath) ? $logoPath : Storage::disk('public')->url($logoPath))
            : asset('images/email-brand-mark.svg');
        $customerEmailContent = match ($formName) {
            'Enquiry' => [
                'Your enquiry with '.$siteName,
                'We have received your enquiry',
            ],
            'Newsletter subscription' => [
                'Welcome to '.$siteName.' updates',
                'Welcome to our newsletter',
            ],
            'Yatra review' => [
                'Your Yatra review has been received',
                'Thank you for sharing your Yatra experience',
            ],
            'Transport review' => [
                'Your transport review has been received',
                'Thank you for sharing your transport experience',
            ],
            default => [
                'Thank you for contacting '.$siteName,
                'Thank you for getting in touch',
            ],
        };

        Mail::to($adminEmail)->send(new AdminFormSubmissionMail(
            $formName,
            $details,
            $siteName,
            $siteUrl,
            $adminEmail,
            $siteTagline,
            $siteLogoUrl,
            $siteLogoIsCustom,
        ));
        Mail::to($customerEmail)->send(new CustomerThankYouMail(
            $customerEmailContent[0],
            $customerName,
            $thanksMessage,
            $siteName,
            $siteUrl,
            $adminEmail,
            $formName,
            $customerEmailContent[1],
            $siteTagline,
            $siteLogoUrl,
            $siteLogoIsCustom,
        ));
    }
}
