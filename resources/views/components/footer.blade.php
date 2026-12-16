@php
    $companyName = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
    $btbUrl = $siteSettings['btb_verify_url'] ?? 'https://btbregistration.gov.bd/to-company-info/Nzc/bongo-tanbo-travels';
    $fbUrl = $siteSettings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=61590056545286';
    $igUrl = $siteSettings['instagram_url'] ?? 'https://www.instagram.com/bongotanbo.1952991';
    $bdWaRaw = $siteSettings['bd_whatsapp_number'] ?? '+8801577509112';
    $bdWaDigits = \App\Services\SiteCacheService::formatWhatsAppNumber($bdWaRaw);
    $bdAddress = $siteSettings['bd_office_address'] ?? 'Nipobon (First Floor) House No. 6 Road No. 8 Sector 11 Uttara, Dhaka 1230.';
    $bdPhone = $siteSettings['bd_phone'] ?? '+88028991482';
    $bdWaDisplay = $siteSettings['bd_whatsapp_display'] ?? '+8801612320995 | +8801577509112';
    $bdEmail = $siteSettings['bd_email'] ?? 'bongotanbo@gmail.com';
    $jpAddress = $siteSettings['jp_office_address'] ?? 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201 Japan';
    $jpPhone = $siteSettings['jp_phone'] ?? '81-90-714-0758';
    $jpMobile = $siteSettings['jp_mobile'] ?? '81-90-2932-4271';
    $jpEmail = $siteSettings['jp_email'] ?? 'hyderlemon@gmail.com';
@endphp

<footer class="footer-section" id="footer" style="background-image: url('{{ asset($siteSettings['footer_bg'] ?? 'assets/images/footer-bg.webp') }}');">
    <div class="container">
        <div class="row g-4">
            <!-- Col 1: BTB Registration Badge & Socials -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="footer-widget-items">
                    <h3 class="footer-widget-title">Bangladesh Tourism Board</h3>
                    <div class="btb-registration-box mt-3">
                        <a href="{{ $btbUrl }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('assets/images/btb-logo.png') }}" alt="BTB Official Logo" width="110" height="55" loading="lazy" decoding="async">
                        </a>
                        <div>
                            <span class="d-block text-danger fs-7 fw-semibold">Registered by</span>
                            <span class="d-block text-dark fw-bold fs-6">Bangladesh Tourism Board (BTB)</span>
                        </div>
                    </div>

                    <div class="social-icon mt-4 d-flex align-items-center gap-2">
                        <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/{{ $bdWaDigits }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="col-xl-2 col-lg-3 col-md-6">
                <div class="footer-widget-items">
                    <h3 class="footer-widget-title">Quick Links</h3>
                    <ul class="list-items ps-0 mb-0">
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('tours.index') }}">Tour Packages</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('tailor-made') }}">Tailor-Made Packages</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('about.bangladesh') }}">About Bangladesh</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('about.japan') }}">About Japan</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('about.partners') }}">Our Partners</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                        <li><i class="fas fa-chevron-right me-1"></i><a href="{{ route('contact.index') }}">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 3: Bangladesh Office -->
            <div class="col-xl-4 col-lg-5 col-md-6">
                <div class="footer-widget-items">
                    <h3 class="footer-widget-title">Bangladesh Office</h3>
                    <div class="contact-info-items mt-3">
                        <div class="contact-items d-flex align-items-start mb-3">
                            <div class="footer-contact-icon me-3"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="content"><p class="footer-contact-text mb-0">{{ $bdAddress }}</p></div>
                        </div>
                        <div class="contact-items d-flex align-items-center mb-2">
                            <div class="footer-contact-icon-small me-3"><i class="fas fa-phone"></i></div>
                            <div class="content"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $bdPhone) }}" class="footer-contact-text">{{ $bdPhone }}</a></div>
                        </div>
                        <div class="contact-items d-flex align-items-center mb-2">
                            <div class="footer-contact-icon-small me-3"><i class="fab fa-whatsapp"></i></div>
                            <div class="content"><a href="https://wa.me/{{ $bdWaDigits }}" target="_blank" rel="noopener noreferrer" class="footer-contact-text">{{ $bdWaDisplay }}</a></div>
                        </div>
                        <div class="contact-items d-flex align-items-center">
                            <div class="footer-contact-icon-small me-3"><i class="fas fa-envelope"></i></div>
                            <div class="content"><a href="mailto:{{ $bdEmail }}" class="footer-contact-text">{{ $bdEmail }}</a></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 4: Japan Office -->
            <div class="col-xl-3 col-lg-5 col-md-6">
                <div class="footer-widget-items">
                    <h3 class="footer-widget-title">Japan Office</h3>
                    <div class="contact-info-items mt-3">
                        <div class="contact-items d-flex align-items-start mb-3">
                            <div class="footer-contact-icon me-3"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="content"><p class="footer-contact-text mb-0">{{ $jpAddress }}</p></div>
                        </div>
                        <div class="contact-items d-flex align-items-center mb-2">
                            <div class="footer-contact-icon-small me-3"><i class="fas fa-phone"></i></div>
                            <div class="content"><span class="footer-contact-text">{{ $jpPhone }}</span></div>
                        </div>
                        <div class="contact-items d-flex align-items-center mb-2">
                            <div class="footer-contact-icon-small me-3"><i class="fas fa-mobile-alt"></i></div>
                            <div class="content"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $jpMobile) }}" class="footer-contact-text">{{ $jpMobile }}</a></div>
                        </div>
                        <div class="contact-items d-flex align-items-center">
                            <div class="footer-contact-icon-small me-3"><i class="fas fa-envelope"></i></div>
                            <div class="content"><a href="mailto:{{ $jpEmail }}" class="footer-contact-text">{{ $jpEmail }}</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright Sub-Footer Bar -->
    <div class="footer-bottom-1">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} {{ $companyName }}. All rights reserved. Government Registered Tour Operator.</p>
        </div>
    </div>
</footer>

<!-- Floating Back to Top Button -->
<button id="backTopBtn" class="back-to-top" aria-label="Scroll back to top">
    <i class="fas fa-arrow-up"></i>
</button>
