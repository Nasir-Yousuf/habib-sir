<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $settings;

    public function __construct(
        public ContactMessage $contactMessage,
        public bool $forAdmin = true
    ) {
        $this->settings = SiteSetting::allCached();
    }

    public function envelope(): Envelope
    {
        $brand = $this->settings['company_name'] ?? 'Bongo Tanbo Travels';
        $topic = $this->contactMessage->subject ?: 'General Travel Inquiry';
        $subject = $this->forAdmin
            ? "New Website Contact Inquiry: {$topic} ({$this->contactMessage->name})"
            : "We Received Your Inquiry | {$brand}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
        );
    }
}
