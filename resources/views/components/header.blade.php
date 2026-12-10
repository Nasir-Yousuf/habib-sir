@php
    $bdEmail = $siteSettings['bd_email'] ?? 'bongotanbo@gmail.com';
    $jpAddress = $siteSettings['jp_office_address'] ?? 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201 Japan';
    $bdAddress = $siteSettings['bd_office_address'] ?? 'House No. 6 Road No. 8 Sector 11 Uttara, Dhaka 1230';
    $fbUrl = $siteSettings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=61590056545286';
    $igUrl = $siteSettings['instagram_url'] ?? 'https://www.instagram.com/bongotanbo.1952991';
    $waNum = \App\Services\SiteCacheService::formatWhatsAppNumber($siteSettings['bd_whatsapp_number'] ?? '+8801577509112');
    $companyName = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
@endphp

<header class="header-section">
    <!-- Top Information Bar -->
    <div class="header-top-section">
        <div class="container-fluid px-lg-5">
            <div class="header-top-wrapper">
                <!-- Left Info: Email & Office Addresses -->
                <ul class="top-left d-flex align-items-center mb-0 ps-0">
                    <li class="d-flex align-items-center me-4">
                        <i class="far fa-envelope me-2" aria-hidden="true"></i>
                        <a href="mailto:{{ $bdEmail }}" title="Email us">{{ $bdEmail }}</a>
                    </li>
                    <li class="d-none d-lg-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-2" aria-hidden="true"></i>
                        <span class="header-address">{{ $jpAddress }} | {{ $bdAddress }}</span>
                    </li>
                </ul>

                <!-- Right Info: Social Links & Language Switcher -->
                <div class="header-top-right d-flex align-items-center gap-3">
                    <div class="dropdown language-dropdown">
                        <a class="dropdown-toggle d-inline-flex align-items-center gap-1" href="#" role="button" id="langDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Select Language">
                            <i class="fas fa-globe" aria-hidden="true"></i>
                            <span id="currentLangLabel">EN</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdownBtn">
                            <li><a class="dropdown-item lang-option" href="#" data-lang="en">English (EN)</a></li>
                            <li><a class="dropdown-item lang-option" href="#" data-lang="bn">বাংলা (BN)</a></li>
                            <li><a class="dropdown-item lang-option" href="#" data-lang="ja">日本語 (JA)</a></li>
                        </ul>
                    </div>
                    <div id="google_translate_element" class="d-none" aria-hidden="true"></div>
                    <div class="social-icon d-flex align-items-center gap-2">
                        <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar (Sticky) -->
    <div class="header-main-nav" id="headerNav">
        <div class="container-fluid px-lg-5">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <!-- Brand Logo -->
                    <div class="header-left">
                        <a href="{{ route('home') }}" class="header-logo d-flex align-items-center gap-2" title="{{ $companyName }} Home">
                            <img src="{{ asset($siteSettings['site_logo'] ?? 'assets/images/logo.webp') }}" alt="{{ $companyName }} Logo" width="60" height="60">
                            <span class="header-brand-title d-none d-sm-inline mb-0">{{ $companyName }}</span>
                        </a>
                    </div>

                    <!-- Desktop Nav Links -->
                    <div class="main-menu d-none d-xl-block">
                        <nav aria-label="Main Navigation">
                            <ul>
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home') }}"><span>Home</span></a>
                                </li>

                                <li class="has-dropdown {{ request()->routeIs('about', 'about.*', 'attractions.*', 'faq') ? 'active' : '' }}">
                                    <a href="{{ route('about') }}">
                                        <span>About Us</span>
                                        <i class="fas fa-chevron-down ms-1"></i>
                                    </a>
                                    <ul class="submenu shadow-lg">
                                        <li><a href="{{ route('about') }}">About {{ $companyName }}</a></li>
                                        <li><a href="{{ route('about.bangladesh') }}">About Bangladesh</a></li>
                                        <li><a href="{{ route('about.japan') }}">About Japan</a></li>
                                        <li><a href="{{ route('attractions.index') }}">Bangladesh Divisions &amp; Districts</a></li>
                                        <li><a href="{{ route('about.partners') }}">About Partners</a></li>
                                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                                    </ul>
                                </li>

                                <li class="has-dropdown {{ request()->routeIs('services.*') ? 'active' : '' }}">
                                    <a href="{{ route('services.index') }}">
                                        <span>Services</span>
                                        <i class="fas fa-chevron-down ms-1"></i>
                                    </a>
                                    <ul class="submenu shadow-lg">
                                        <li><a href="{{ route('services.index') }}">All Services</a></li>
                                        @foreach(($navServices ?? collect()) as $navService)
                                            <li><a href="{{ route('services.show', $navService->slug) }}">{{ $navService->title }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>

                                <li class="has-dropdown {{ request()->routeIs('tours.*', 'tailor-made*') ? 'active' : '' }}">
                                    <a href="{{ route('tours.index') }}">
                                        <span>Tour Packages</span>
                                        <i class="fas fa-chevron-down ms-1"></i>
                                    </a>
                                    <ul class="submenu shadow-lg">
                                        <li><a href="{{ route('tours.index') }}">All Tour Packages</a></li>
                                        <li><a href="{{ route('tailor-made') }}">Tailor-Made Packages</a></li>
                                        @foreach(($navCategories ?? collect()) as $cat)
                                            <li><a href="{{ route('tours.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>

                                <li class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">
                                    <a href="{{ route('blog.index') }}"><span>Travel Blog</span></a>
                                </li>

                                <li class="has-dropdown {{ request()->routeIs('gallery.index', 'archive.*') ? 'active' : '' }}">
                                    <a href="{{ route('archive.index') }}">
                                        <span>Archive</span>
                                        <i class="fas fa-chevron-down ms-1"></i>
                                    </a>
                                    <ul class="submenu shadow-lg">
                                        <li><a href="{{ route('archive.index') }}">Tour Archive</a></li>
                                        <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                                    </ul>
                                </li>

                                <li class="{{ request()->routeIs('contact.index') ? 'active' : '' }}">
                                    <a href="{{ route('contact.index') }}"><span>Contact</span></a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <!-- Action Controls -->
                    <div class="header-actions d-flex align-items-center gap-3">
                        <a href="{{ route('tailor-made') }}" class="book-btn" title="Request a tailor-made tour">
                            <i class="far fa-calendar-check me-2"></i> Book Now
                        </a>

                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="login-btn d-none d-sm-inline-flex" title="Admin Dashboard">
                                    <i class="fas fa-tachometer-alt me-2"></i> Admin
                                </a>
                            @else
                                <a href="{{ route('my-bookings') }}" class="login-btn d-none d-sm-inline-flex" title="My Bookings">
                                    <i class="fas fa-suitcase-rolling me-2"></i> My Trips
                                </a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="d-none d-sm-inline-flex">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center rounded-pill px-3 py-1" style="font-size: 13px;" title="Logout">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="login-btn d-none d-sm-inline-flex" title="User Sign In">
                                <i class="far fa-user me-2"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="register-btn d-none d-md-inline-flex align-items-center justify-content-center" title="Register Account">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </a>
                        @endauth

                        <button class="search-toggle" id="searchOpenBtn" aria-label="Open search modal" title="Search tours">
                            <i class="fas fa-search"></i>
                        </button>

                        <button class="sidebar__toggle d-xl-none" id="mobileToggleBtn" aria-label="Toggle navigation drawer">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
