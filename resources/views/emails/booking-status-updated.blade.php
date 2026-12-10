@php
    $brand = $settings['company_name'] ?? 'Bongo Tanbo Travels';
    $tourTitle = $booking->resolvedTourTitle();
@endphp
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Booking Status Updated</title></head>
<body style="font-family: Arial, sans-serif; background: #f4f6f9; color: #1e293b; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #006a4e; color: #ffffff; padding: 24px 28px;">
            <h2 style="margin: 0; font-size: 20px;">{{ $brand }}</h2>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.9;">Booking Reservation Update</p>
        </div>
        <div style="padding: 28px;">
            <p style="margin-top: 0;">Dear {{ $booking->customer_name }},</p>
            <p>
                The status of your booking inquiry <strong>{{ $booking->booking_reference }}</strong> for
                <strong>{{ $tourTitle }}</strong> has been updated to:
                <strong style="text-transform: uppercase; color: #006a4e;">{{ $booking->status }}</strong>.
            </p>
            <p style="font-size: 14px; color: #475569;">
                Departure Date: {{ $booking->departure_date ? $booking->departure_date->format('F d, Y') : 'Flexible Schedule' }}<br>
                Travelers: {{ $booking->adults_count }} Adult(s)@if($booking->children_count > 0), {{ $booking->children_count }} Child(ren)@endif
            </p>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 0;">
                Need assistance? Contact us via WhatsApp at {{ $settings['bd_whatsapp_number'] ?? '+8801577509112' }} or reply to {{ $settings['bd_email'] ?? 'bongotanbo@gmail.com' }}.
            </p>
        </div>
    </div>
</body>
</html>
