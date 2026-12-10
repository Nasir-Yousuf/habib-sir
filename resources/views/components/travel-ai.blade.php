<!-- Floating Travel AI Assistant Trigger -->
<div id="ai-chatbot" class="ai-chatbot">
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
</div>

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
            Hello! I'm the <strong>{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }} AI</strong>. Ask me anything about our tour packages, destinations, Bangladesh–Japan services, or custom trips!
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
