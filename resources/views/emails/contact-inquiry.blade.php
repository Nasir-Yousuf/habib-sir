@php
    $brand = $settings['company_name'] ?? 'Bongo Tanbo Travels';
@endphp
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Contact Inquiry</title></head>
<body style="font-family: Arial, sans-serif; background: #f4f6f9; color: #1e293b; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #006a4e; color: #ffffff; padding: 24px 28px;">
            <h2 style="margin: 0; font-size: 20px;">{{ $brand }}</h2>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.9;">
                {{ $forAdmin ? 'New Website Contact Message' : 'Contact Inquiry Acknowledgment' }}
            </p>
        </div>
        <div style="padding: 28px;">
            <p style="margin-top: 0;">
                @if($forAdmin)
                    You received a new message via the Contact Us page:
                @else
                    Dear {{ $contactMessage->name }}, thank you for contacting <strong>{{ $brand }}</strong>. Our travel specialist will respond shortly.
                @endif
            </p>
            <p style="font-size: 14px;">
                <strong>From:</strong> {{ $contactMessage->name }} ({{ $contactMessage->email }})<br>
                @if($contactMessage->phone)
                    <strong>Phone:</strong> {{ $contactMessage->phone }}<br>
                @endif
                <strong>Subject:</strong> {{ $contactMessage->subject ?: 'General Inquiry' }}
            </p>
            <div style="background: #f8fafc; border-left: 3px solid #006a4e; padding: 12px 14px; font-size: 14px;">
                {!! nl2br(e($contactMessage->message)) !!}
            </div>
        </div>
    </div>
</body>
</html>
