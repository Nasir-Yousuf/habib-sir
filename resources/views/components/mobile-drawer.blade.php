@php
    $bdEmail = $siteSettings['bd_email'] ?? 'bongotanbo@gmail.com';
    $bdPhone = $siteSettings['bd_phone'] ?? '+88028991482';
    $bdWa = $siteSettings['bd_whatsapp_number'] ?? '+8801577509112';
    $gtCookie = (string) request()->cookie('googtrans', '');
    $activeLangCode = preg_match('#/[a-z]+/([a-z]+)#i', $gtCookie, $gtMatch) && in_array(strtolower($gtMatch[1]), ['en', 'bn', 'ja'], true)
        ? strtolower($gtMatch[1])
        : 'en';
@endphp

<div class="mobile-offcanvas-overlay" id="mobileOverlay"></div>
<aside class="mobile-offcanvas" id="mobileOffcanvas" aria-label="Mobile Navigation Drawer" aria-hidden="true" inert>
    <!-- Top Row: Logo & Close Button -->
    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
        @php $drawerLogoSrcset = \App\Services\SiteCacheService::uiLogoSrcset($siteSettings['site_logo'] ?? null); @endphp
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2">
            <img src="{{ \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null) }}" @if($drawerLogoSrcset) srcset="{{ $drawerLogoSrcset }}" sizes="40px" @endif alt="Logo" width="40" height="38">
            <span class="fw-bold text-dark fs-6">{{ $siteSettings['company_name'] ?? 'Bongo Tanbo' }}</span>
        </a>
        <button class="offcanvas-close-btn" id="mobileCloseBtn" aria-label="Close menu">&times;</button>
    </div>

    <!-- Mobile Nav Links -->
    <div class="mobile-nav-links">
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li>
                <button type="button" class="mobile-dropdown-toggle" aria-expanded="false">About Us <i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('about') }}">About {{ $siteSettings['company_name'] ?? 'Bongo Tanbo' }}</a></li>
                    <li><a href="{{ route('about.bangladesh') }}">About Bangladesh</a></li>
                    <li><a href="{{ route('about.japan') }}">About Japan</a></li>
                    <li><a href="{{ route('attractions.index') }}">Bangladesh Divisions &amp; Districts</a></li>
                    <li><a href="{{ route('about.partners') }}">About Partners</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                </ul>
            </li>
            <li>
                <button type="button" class="mobile-dropdown-toggle" aria-expanded="false">Services <i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('services.index') }}">All Services</a></li>
                    @foreach(($navServices ?? collect()) as $navService)
                        <li><a href="{{ route('services.show', $navService->slug) }}">{{ $navService->title }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li>
                <button type="button" class="mobile-dropdown-toggle" aria-expanded="false">Tour Packages <i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('tours.index') }}">All Tour Packages</a></li>
                    @foreach(($navTourPackages ?? collect()) as $navItem)
                        <li><a href="{{ $navItem['url'] }}">{{ $navItem['label'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li><a href="{{ route('blog.index') }}">Travel Blog</a></li>
            <li>
                <button type="button" class="mobile-dropdown-toggle" aria-expanded="false">Archive <i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('archive.index') }}">Tour Archive</a></li>
                    <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                </ul>
            </li>
            <li><a href="{{ route('contact.index') }}">Contact</a></li>
            @auth
                @if(Auth::user()->role === 'admin')
                    <li><a href="{{ route('admin.dashboard', [], false) }}" class="text-success fw-bold"><i class="fas fa-user-shield me-1"></i> Admin Dashboard</a></li>
                @else
                    <li><a href="{{ route('my-bookings', [], false) }}" class="text-success fw-bold"><i class="fas fa-suitcase-rolling me-1"></i> My Bookings &amp; Trips</a></li>
                    @if(config('app.demo_admin_login'))
                        <li><a href="{{ route('login.admin', [], false) }}" class="text-success fw-bold"><i class="fas fa-user-shield me-1"></i> Login as Admin</a></li>
                    @endif
                @endif
                <li>
                    <form action="{{ route('logout', [], false) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0 fw-bold fs-7 text-decoration-none">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout ({{ Auth::user()->name }})
                        </button>
                    </form>
                </li>
            @else
                @if(config('app.demo_admin_login'))
                    <li><a href="{{ route('login.admin', [], false) }}" class="text-success fw-bold"><i class="fas fa-user-shield me-1"></i> Login as Admin</a></li>
                @endif
                <li><a href="{{ route('login', [], false) }}"><i class="far fa-user me-1"></i> Sign In</a></li>
                <li><a href="{{ route('register', [], false) }}" class="text-success fw-bold"><i class="fas fa-user-plus me-1"></i> Create Account</a></li>
            @endauth
        </ul>
    </div>

    <!-- Mobile Language, Contact & Social Details -->
    <div class="mt-4 pt-3 border-top">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <span class="text-muted fs-7 fw-semibold"><i class="fas fa-globe me-1 text-success"></i> Language</span>
            <div class="d-flex gap-1 notranslate" translate="no">
                <a href="#" class="btn btn-sm {{ $activeLangCode === 'en' ? 'btn-success text-white' : 'btn-outline-secondary' }} rounded-pill px-2 py-0 fs-8 lang-option" data-lang="en">EN</a>
                <a href="#" class="btn btn-sm {{ $activeLangCode === 'bn' ? 'btn-success text-white' : 'btn-outline-secondary' }} rounded-pill px-2 py-0 fs-8 lang-option" data-lang="bn">বাংলা</a>
                <a href="#" class="btn btn-sm {{ $activeLangCode === 'ja' ? 'btn-success text-white' : 'btn-outline-secondary' }} rounded-pill px-2 py-0 fs-8 lang-option" data-lang="ja">日本語</a>
            </div>
        </div>
        <a href="{{ route('tailor-made') }}" class="theme-btn w-100 justify-content-center mb-3" aria-label="Book a tailor-made tour now">
            Book Now <i class="far fa-calendar-check ms-1"></i>
        </a>
        <div class="d-flex flex-column gap-2 text-muted fs-7">
            <div><i class="far fa-envelope text-success me-2"></i> {{ $bdEmail }}</div>
            <div><i class="fas fa-phone text-success me-2"></i> {{ $bdPhone }}</div>
            <div><i class="fab fa-whatsapp text-success me-2"></i> {{ $bdWa }}</div>
        </div>
    </div>
</aside>
