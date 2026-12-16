@extends('layouts.public')

@section('title', 'About Our Partners | Leadership & Expertise | Bongo Tanbo Travels')
@section('meta_description', 'Meet the leadership partners behind Bongo Tanbo Travels — bridging Bangladesh hospitality and Japanese precision with decades of tourism expertise.')
@section('canonical_url', route('about.partners'))

@section('extra_css')
<style>
    .btt-partners {
        --bp-green-dark: #1a4a2e;
        --bp-green-mid: #2d7a4f;
        --bp-green-light: #4caf7d;
        --bp-gold: #e8a020;
        --bp-gold-light: #f5c842;
        --bp-cream: #fdf8f0;
        --bp-cream-dark: #f0e8d8;
        --bp-white: #ffffff;
        --bp-text-dark: #1a2520;
        --bp-text-mid: #3d5245;
        --bp-text-light: #6b8878;
        background-color: var(--bp-cream);
    }

    .btt-partners *,
    .btt-partners *::before,
    .btt-partners *::after {
        box-sizing: border-box;
    }

    /* ── HERO ── */
    .btt-partners__hero {
        position: relative;
        background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%),
                    url('{{ asset($siteSettings['about_partners_banner'] ?? 'assets/images/about-img.webp') }}') center/cover no-repeat;
        padding: 48px 20px 42px;
        text-align: center;
        overflow: hidden;
    }

    .btt-partners__hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse at 20% 50%, rgba(255, 255, 255, .06) 0%, transparent 60%),
            radial-gradient(ellipse at 80% 30%, rgba(232, 160, 32, .15) 0%, transparent 55%);
        pointer-events: none;
    }

    .btt-partners__hero-badge {
        display: inline-block;
        background: rgba(232, 160, 32, .2);
        border: 1px solid rgba(232, 160, 32, .5);
        color: var(--bp-gold-light);
        font-size: .75rem;
        letter-spacing: .2em;
        text-transform: uppercase;
        padding: 6px 20px;
        border-radius: 50px;
        margin-bottom: 20px;
        position: relative;
    }

    .btt-partners__hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.2rem, 5vw, 3.8rem);
        color: var(--bp-white);
        line-height: 1.15;
        margin-bottom: 16px;
        position: relative;
        font-weight: 700;
    }

    .btt-partners__hero h1 span {
        color: var(--bp-gold-light);
        font-style: italic;
    }

    .btt-partners__hero p {
        color: rgba(255, 255, 255, .78);
        font-size: 1.05rem;
        font-weight: 400;
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.7;
        position: relative;
    }

    .btt-partners__divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin: 32px auto 0;
        position: relative;
    }

    .btt-partners__divider span {
        width: 60px;
        height: 2px;
        background: var(--bp-gold);
        display: block;
    }

    .btt-partners__divider i {
        width: 10px;
        height: 10px;
        background: var(--bp-gold);
        border-radius: 50%;
        display: block;
    }

    /* ── SECTION WRAPPER ── */
    .btt-partners__section {
        padding-top: 40px;
        padding-bottom: 56px;
    }

    /* ── PARTNER CARD ── */
    .btt-partners__card {
        width: 100%;
        background: var(--bp-white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(26, 74, 46, .10);
        margin-bottom: 50px;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .btt-partners__card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 56px rgba(26, 74, 46, .16);
    }

    /* ── CARD HEADER ── */
    .btt-partners__card-header {
        background: linear-gradient(135deg, var(--bp-green-dark), var(--bp-green-mid));
        padding: 28px 36px;
        display: flex;
        align-items: flex-start;
        gap: 24px;
        position: relative;
        overflow: hidden;
    }

    .btt-partners__card-header::after {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, .04);
        border-radius: 50%;
        pointer-events: none;
    }

    .btt-partners__card-header::before {
        content: '';
        position: absolute;
        right: 60px;
        bottom: -60px;
        width: 140px;
        height: 140px;
        background: rgba(232, 160, 32, .07);
        border-radius: 50%;
        pointer-events: none;
    }

    .btt-partners__avatar {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        border: 3px solid var(--bp-gold);
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(255, 255, 255, .1);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    .btt-partners__avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .btt-partners__header-info {
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .btt-partners__header-info h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.65rem;
        color: var(--bp-white);
        line-height: 1.2;
        margin: 0 0 6px;
        font-weight: 700;
    }

    .btt-partners__role {
        color: var(--bp-gold-light);
        font-size: .78rem;
        letter-spacing: .13em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .btt-partners__exp-badge {
        display: inline-block;
        background: rgba(232, 160, 32, .22);
        border: 1px solid rgba(232, 160, 32, .45);
        color: var(--bp-gold-light);
        font-size: .72rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 50px;
        margin-top: 10px;
        letter-spacing: .07em;
    }

    .btt-partners__tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 12px;
    }

    .btt-partners__tag {
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .25);
        color: rgba(255, 255, 255, .88);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: 4px 11px;
        border-radius: 50px;
    }

    .btt-partners__tag--hl {
        background: rgba(232, 160, 32, .22);
        border-color: rgba(232, 160, 32, .5);
        color: var(--bp-gold-light);
    }

    .btt-partners__card-number {
        margin-left: auto;
        font-family: 'Playfair Display', serif;
        font-size: 3.8rem;
        color: rgba(255, 255, 255, .12);
        font-weight: 700;
        line-height: 1;
        position: relative;
        z-index: 1;
        user-select: none;
        flex-shrink: 0;
    }

    /* ── CARD BODY ── */
    .btt-partners__card-body {
        padding: 34px 36px 32px;
    }

    .btt-partners__bio {
        color: var(--bp-text-mid);
        line-height: 1.85;
        font-size: .95rem;
    }

    .btt-partners__bio p {
        margin-bottom: 13px;
    }

    .btt-partners__bio p:last-child {
        margin-bottom: 0;
    }

    /* ── HIGHLIGHTS ── */
    .btt-partners__highlights {
        margin-top: 28px;
        border-top: 1px solid var(--bp-cream-dark);
        padding-top: 22px;
    }

    .btt-partners__highlights-title {
        font-size: .72rem;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: var(--bp-text-light);
        font-weight: 700;
        margin-bottom: 16px;
    }

    .btt-partners__highlights-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .btt-partners__highlight-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .btt-partners__h-icon {
        width: 34px;
        height: 34px;
        background: linear-gradient(135deg, var(--bp-green-light), var(--bp-green-mid));
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
        color: white;
        font-size: .85rem;
    }

    .btt-partners__h-text {
        font-size: .84rem;
        color: var(--bp-text-dark);
        line-height: 1.45;
    }

    .btt-partners__h-text strong {
        display: block;
        font-weight: 700;
        color: var(--bp-green-dark);
        font-size: .74rem;
        margin-bottom: 2px;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    /* ── EDU BAR ── */
    .btt-partners__edu-bar {
        margin-top: 22px;
        display: flex;
        align-items: center;
        gap: 14px;
        padding-top: 16px;
        border-top: 1px dashed var(--bp-cream-dark);
    }

    .btt-partners__edu-icon {
        width: 38px;
        height: 38px;
        background: var(--bp-gold);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--bp-green-dark);
        font-size: 1rem;
    }

    .btt-partners__edu-text {
        font-size: .84rem;
        color: var(--bp-text-mid);
        line-height: 1.55;
    }

    .btt-partners__edu-text strong {
        color: var(--bp-green-dark);
    }

    /* ── QUOTE STRIP ── */
    .btt-partners__quote {
        background: linear-gradient(135deg, var(--bp-green-dark), var(--bp-green-mid));
        border-radius: 16px;
        padding: 48px 52px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .btt-partners__quote::before {
        content: '\201C';
        position: absolute;
        top: -20px;
        left: 24px;
        font-family: 'Playfair Display', serif;
        font-size: 200px;
        color: rgba(255, 255, 255, .06);
        line-height: 1;
        pointer-events: none;
    }

    .btt-partners__quote p {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 1.3rem;
        color: var(--bp-white);
        line-height: 1.7;
        max-width: 680px;
        margin: 0 auto 16px;
        position: relative;
    }

    .btt-partners__quote span {
        color: var(--bp-gold-light);
        font-size: .82rem;
        letter-spacing: .15em;
        text-transform: uppercase;
        font-weight: 700;
        position: relative;
    }

    @media (max-width: 767px) {
        .btt-partners__card-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 24px 20px;
            gap: 16px;
        }
        .btt-partners__avatar {
            width: 120px;
            height: 120px;
        }
        .btt-partners__tags {
            justify-content: center;
        }
        .btt-partners__card-number {
            display: none;
        }
        .btt-partners__card-body {
            padding: 26px 20px 24px;
        }
        .btt-partners__highlights-grid {
            grid-template-columns: 1fr;
        }
        .btt-partners__quote {
            padding: 34px 22px;
        }
        .btt-partners__quote p {
            font-size: 1.05rem;
        }
    }
</style>
@endsection

@section('content')
@php
    $partnersCms = $cmsSections['partners_page'] ?? null;
@endphp
<div class="btt-partners">
    <!-- HERO -->
    <section class="btt-partners__hero">
        <div class="btt-partners__hero-badge">✦ {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }} ✦</div>
        <h1>About Our <span>Partners</span></h1>
        <p>{{ $partnersCms?->subtitle ?: 'Trusted partnerships built on years of experience, delivering exceptional travel experiences across Bangladesh and beyond.' }}</p>
        <div class="btt-partners__divider">
            <span></span><i></i><span></span>
        </div>
    </section>

    <!-- CONTENT -->
    <div class="container btt-partners__section">
        @forelse($partners as $idx => $p)
            <article class="btt-partners__card">
                <div class="btt-partners__card-header">
                    <div class="btt-partners__avatar">
                        <img src="{{ asset($p->photo ?? 'assets/images/about-img.webp') }}" alt="{{ $p->name }}" width="160" height="160" loading="lazy" decoding="async">
                    </div>

                    <div class="btt-partners__header-info">
                        <h2>{{ $p->name }}</h2>
                        <div class="btt-partners__role">
                            <i class="fas fa-handshake me-1"></i> {{ $p->role }}
                        </div>
                        @if($p->experience)
                            <span class="btt-partners__exp-badge">
                                <i class="fas fa-star me-1"></i> {{ $p->experience }}
                            </span>
                        @endif
                        @if(!empty($p->tags))
                            <div class="btt-partners__tags">
                                @foreach($p->tags as $tag)
                                    <span class="btt-partners__tag {{ !empty($tag['hl']) ? 'btt-partners__tag--hl' : '' }}">{{ $tag['label'] ?? '' }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="btt-partners__card-number">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="btt-partners__card-body">
                    @if(!empty($p->bios))
                        <div class="btt-partners__bio">
                            @foreach($p->bios as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($p->roles))
                        <div class="btt-partners__highlights">
                            <div class="btt-partners__highlights-title">
                                <i class="fas fa-trophy me-2" style="color: var(--bp-gold);"></i>Key Leadership Roles
                            </div>
                            <div class="btt-partners__highlights-grid">
                                @foreach($p->roles as $role)
                                    <div class="btt-partners__highlight-item">
                                        <div class="btt-partners__h-icon">
                                            <i class="{{ $role['icon'] ?? 'fas fa-briefcase' }}"></i>
                                        </div>
                                        <div class="btt-partners__h-text">
                                            <strong>{{ $role['title'] ?? '' }}</strong>
                                            {{ $role['org'] ?? '' }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($p->edu_title)
                        <div class="btt-partners__edu-bar">
                            <div class="btt-partners__edu-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="btt-partners__edu-text">
                                <strong>{{ $p->edu_title }}</strong>{{ $p->edu_desc }}
                            </div>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white mb-5">
                <p class="text-muted mb-0">Leadership &amp; partner profiles will appear here once published from the Admin panel.</p>
            </div>
        @endforelse

        <!-- QUOTE -->
        <div class="btt-partners__quote">
            <p>{{ $partnersCms?->content['quote'] ?? '“Travel is not an escape, but a return to the earth—more aware, more accountable, and more alive.”' }}</p>
            <span>— {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</span>
        </div>
    </div>
</div>
@endsection
