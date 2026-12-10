@php
    $brand = $settings['company_name'] ?? 'Bongo Tanbo Travels';
    $tourTitle = $booking->resolvedTourTitle();
    $totalFormatted = $booking->formattedTotalPrice();
@endphp
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Booking Inquiry</title></head>
<body style="font-family: Arial, sans-serif; background: #f4f6f9; color: #1e293b; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #006a4e; color: #ffffff; padding: 24px 28px;">
            <h2 style="margin: 0; font-size: 20px;">{{ $brand }}</h2>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.9;">
                {{ $forAdmin ? 'New Customer Booking Notification' : 'Booking Inquiry Confirmation' }}
            </p>
        </div>
        <div style="padding: 28px;">
            <p style="margin-top: 0;">
                @if($forAdmin)
                    A new booking inquiry has been submitted on the website.
                @else
                    Dear {{ $booking->customer_name }}, thank you for submitting your travel inquiry with <strong>{{ $brand }}</strong>. Our trip coordinator will reach out within 24 hours.
                @endif
            </p>

            <table style="width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Reference ID</td>
                    <td style="padding: 8px 0; font-weight: bold; border-bottom: 1px solid #f1f5f9;">{{ $booking->booking_reference }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Tour / Package</td>
                    <td style="padding: 8px 0; font-weight: bold; border-bottom: 1px solid #f1f5f9;">{{ $tourTitle }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Customer</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">{{ $booking->customer_name }} ({{ $booking->customer_email }}, {{ $booking->customer_phone }})</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Departure Date</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">{{ $booking->departure_date ? $booking->departure_date->format('F d, Y') : 'Flexible' }} ({{ $booking->time_slot }})</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Guests</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        {{ $booking->adults_count }} Adult(s)@if($booking->children_count > 0), {{ $booking->children_count }} Child(ren)@endif @if($booking->infants_count > 0), {{ $booking->infants_count }} Infant(s)@endif
                    </td>
                </tr>
                @if($totalFormatted !== '')
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; border-bottom: 1px solid #f1f5f9;">Estimated Base Total</td>
                        <td style="padding: 8px 0; font-weight: bold; border-bottom: 1px solid #f1f5f9;">
                            {{ $totalFormatted }} {{ $booking->resolvedCurrency() }}
                            @if($booking->children_count > 0)
                                <span style="font-weight: normal; color: #64748b; font-size: 12px;">(Adults base; child pricing confirmed separately)</span>
                            @endif
                        </td>
                    </tr>
                @endif
            </table>

            @if($booking->special_requests)
                <div style="background: #f8fafc; border-left: 3px solid #006a4e; padding: 12px 14px; font-size: 13px; margin-bottom: 16px;">
                    <strong>Notes / Details:</strong><br>
                    {!! nl2br(e($booking->special_requests)) !!}
                </div>
            @endif

            <p style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                Questions? WhatsApp: {{ $settings['bd_whatsapp_number'] ?? '+8801577509112' }} | Email: {{ $settings['bd_email'] ?? 'bongotanbo@gmail.com' }}
            </p>
        </div>
    </div>
</body>
</html>
