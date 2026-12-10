@php
    $companyName = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
    $defaultMessage = isset($tour) && $tour
        ? "Hello {$companyName}! I have an inquiry about the {$tour->title} tour package."
        : "Hello {$companyName}! I would like to inquire about booking a tour package.";
    $whatsappNumber = $siteSettings['bd_whatsapp_number'] ?? '+8801577509112';
    $whatsappLink = "https://wa.me/" . \App\Services\SiteCacheService::formatWhatsAppNumber($whatsappNumber) . "?text=" . urlencode($defaultMessage);
@endphp

<!-- Floating WhatsApp Pill Button -->
<aside class="floating-whatsapp-wrapper" aria-label="Quick WhatsApp Inquiry">
    <a href="{{ $whatsappLink }}"
       target="_blank"
       rel="noopener noreferrer"
       class="floating-whatsapp-btn"
       title="Chat with us on WhatsApp ({{ $whatsappNumber }})"
       id="whatsappPill">
        <span class="whatsapp-icon-circle">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
        </span>
        <span class="whatsapp-label d-none d-sm-inline">
            Chat with us
        </span>
    </a>
</aside>
