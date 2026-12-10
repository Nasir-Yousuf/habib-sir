<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $settings;

    public function __construct(
        public Booking $booking,
        public bool $forAdmin = false
    ) {
        $this->booking->loadMissing('tour');
        $this->settings = SiteSetting::allCached();
    }

    public function envelope(): Envelope
    {
        $brand = $this->settings['company_name'] ?? 'Bongo Tanbo Travels';
        $subject = $this->forAdmin
            ? "New Booking Inquiry ({$this->booking->booking_reference}) — {$this->booking->resolvedTourTitle()}"
            : "Booking Inquiry Received ({$this->booking->booking_reference}) | {$brand}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-received',
        );
    }
}
