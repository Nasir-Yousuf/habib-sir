<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $settings;

    public function __construct(
        public Booking $booking,
        public string $previousStatus = 'pending'
    ) {
        $this->booking->loadMissing('tour');
        $this->settings = SiteSetting::allCached();
    }

    public function envelope(): Envelope
    {
        $brand = $this->settings['company_name'] ?? 'Bongo Tanbo Travels';
        $statusLabel = ucfirst($this->booking->status);

        return new Envelope(
            subject: "Booking {$statusLabel} ({$this->booking->booking_reference}) | {$brand}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-status-updated',
        );
    }
}
