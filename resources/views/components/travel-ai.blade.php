@php
    $companyName = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
    $fbUrl = $siteSettings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=61590056545286';
    $whatsappNumber = $siteSettings['bd_whatsapp_number'] ?? '+8801577509112';
    $defaultMessage = isset($tour) && $tour
        ? "Hello {$companyName}! I have an inquiry about the {$tour->title} tour package."
        : "Hello {$companyName}! I would like to inquire about booking a tour package.";
    $whatsappLink = "https://wa.me/" . \App\Services\SiteCacheService::formatWhatsAppNumber($whatsappNumber) . "?text=" . urlencode($defaultMessage);
@endphp

<!-- Floating Action Stack (Facebook, WhatsApp, Travel AI) -->
<aside id="ai-chatbot" class="ai-chatbot" aria-label="Quick Social & AI Support">
    <a href="{{ $fbUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       class="floating-action-btn floating-fb-btn"
       aria-label="Visit us on Facebook"
       title="Follow {{ $companyName }} on Facebook">
        <i class="fab fa-facebook-f" aria-hidden="true"></i>
        <span class="fab-tooltip">Facebook</span>
    </a>

    <a href="{{ $whatsappLink }}"
       target="_blank"
       rel="noopener noreferrer"
       class="floating-action-btn floating-whatsapp-btn"
       id="whatsappPill"
       aria-label="Chat with us on WhatsApp"
       title="Chat with us on WhatsApp ({{ $whatsappNumber }})">
        <i class="fab fa-whatsapp" aria-hidden="true"></i>
        <span class="fab-tooltip">WhatsApp</span>
    </a>

    <button type="button"
            id="chat-icon"
            class="floating-action-btn floating-chat-btn"
            aria-label="Open Travel AI Assistant"
            aria-expanded="false"
            aria-controls="chat-window">
        <span class="fab-pulse-ring"></span>
        <span class="fab-status-dot"><span class="fab-status-ping"></span></span>
        <i class="fab fa-rocketchat" aria-hidden="true"></i>
        <span class="fab-tooltip">Ask Travel AI</span>
    </button>
</aside>

<!-- Travel AI Chat Window -->
<section id="chat-window"
         class="chat-window"
         role="dialog"
         aria-label="Travel AI Assistant"
         aria-hidden="true"
         data-endpoint="{{ route('travel-ai.ask') }}"
         data-history-url="{{ route('travel-ai.history') }}"
         data-clear-url="{{ route('travel-ai.clear') }}"
         data-brand="{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}"
         data-authenticated="{{ auth()->check() ? '1' : '0' }}"
         data-csrf="{{ csrf_token() }}">
    <div class="chat-header">
        <div class="d-flex align-items-center gap-2">
            <span class="chat-avatar"><i class="fas fa-robot" aria-hidden="true"></i></span>
            <div>
                <div class="chat-title">Travel AI Assistant</div>
                <div class="chat-subtitle"><span class="chat-online-dot"></span> <span id="chat-status-text">{{ $siteSettings['company_name'] ?? 'Bongo Tanbo' }} Guide</span></div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" id="reset-chat" class="reset-chat" title="Start new chat" aria-label="Reset Chat">
                <i class="fas fa-rotate-right" aria-hidden="true"></i>
            </button>
            <button type="button" id="close-chat" class="close-chat" aria-label="Close Chat">&times;</button>
        </div>
    </div>

    <div id="chat-body" class="chat-body">
        <div class="ai-msg">
            Welcome to <strong>{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</strong>! I'm your Travel AI Guide — ask me anything about our tour packages, destinations, visa &amp; flight services, or custom trips!
        </div>
        <div id="chat-quick-prompts" class="chat-quick-prompts" aria-label="Suggested questions">
            <button type="button" class="quick-prompt-chip" data-prompt="What are your most popular tour packages?">
                Popular Tour Packages
            </button>
            <button type="button" class="quick-prompt-chip" data-prompt="Suggest a 7-day Bangladesh tour itinerary.">
                7-Day Bangladesh Trip
            </button>
            <button type="button" class="quick-prompt-chip" data-prompt="Tell me about {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }} and your Bangladesh–Japan joint venture.">
                About Our Agency
            </button>
            <button type="button" class="quick-prompt-chip" data-prompt="How can I request a tailor-made or custom tour package?">
                Custom / Tailor-Made Trip
            </button>
            <button type="button" class="quick-prompt-chip" data-prompt="What are your Bangladesh and Japan office addresses and WhatsApp numbers?">
                Offices &amp; Contact
            </button>
        </div>
    </div>

    <form id="chat-form" class="chat-footer" autocomplete="off">
        <input type="text"
               id="chat-input"
               maxlength="1000"
               placeholder="Ask about tours, destinations, prices..."
               aria-label="Ask Travel AI">
        <button type="submit" id="send-chat" class="send-chat" aria-label="Send Message">
            <i class="fas fa-paper-plane" aria-hidden="true"></i>
        </button>
    </form>
</section>
