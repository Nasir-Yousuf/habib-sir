@extends('layouts.public')

@section('title', 'About Our Partners | Leadership & Expertise | Bongo Tanbo Travels')
@section('meta_description', 'Meet the leadership partners behind Bongo Tanbo Travels — bridging Bangladesh hospitality and Japanese precision with decades of tourism expertise.')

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
        background: linear-gradient(135deg, var(--bp-green-dark) 0%, var(--bp-green-mid) 60%, var(--bp-green-light) 100%);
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
        max-width: 1140px;
        margin: 0 auto;
        padding: 36px 20px 56px;
    }

    /* ── PARTNER CARD ── */
    .btt-partners__card {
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
    $partners = [
        [
            'num' => '01',
            'name' => 'Kamrul Hasan, PhD',
            'role' => 'Managing Partner, Bongo Tanbo Travels',
            'experience' => '15+ Years Experience',
            'photo' => 'assets/images/partners/kamrul-hasan.webp',
            'tags' => [
                ['label' => 'Explorer', 'hl' => true],
                ['label' => 'Regenerative Tourism Advocacy', 'hl' => true],
                ['label' => 'Professor of Language, Literature & Culture', 'hl' => false],
                ['label' => 'Inbound Tourism Research', 'hl' => false],
            ],
            'bios' => [
                'Dr. Kamrul Hasan — Regenerative Tourism Advocate, Professor of Language and Literature, Critical Discourse Analysis Specialist, Travelogue Writer, Fiction Writer, Poet, Researcher, Inbound Tourism Enthusiast, and Outbound Tourism Promoter. His interdisciplinary work bridges language, literature, culture, and tourism, emphasizing sustainable practices, human experiences, and meaningful cultural engagement across local and global contexts.',
            ],
            'roles' => [
                ['icon' => 'fas fa-layer-group', 'title' => 'Visiting Professor', 'org' => 'Asian University of Bangladesh'],
                ['icon' => 'fas fa-globe', 'title' => 'Visiting Professor', 'org' => 'Northern University Bangladesh'],
                ['icon' => 'fas fa-landmark', 'title' => 'Managing Director', 'org' => 'Jovial Pharmaceuticals Ltd'],
                ['icon' => 'fas fa-briefcase', 'title' => 'Proprietor', 'org' => 'Notun Prokash'],
                ['icon' => 'fas fa-briefcase', 'title' => 'Executive Director', 'org' => 'The Tamim Group'],
                ['icon' => 'fas fa-briefcase', 'title' => 'Director (Media & Publication)', 'org' => 'World Travellers Club Ltd. (WTC)'],
                ['icon' => 'fas fa-briefcase', 'title' => 'Director (Finance)', 'org' => 'United Tourism Stakeholders Association of Bangladesh (UtsHob)'],
            ],
            'edu_title' => 'PhD (Applied Linguistics & ELT)',
            'edu_desc' => '',
        ],
        [
            'num' => '02',
            'name' => 'Mr. Rezaul Ekram',
            'role' => 'Partner, Bongo Tanbo Travels',
            'experience' => '25+ Years Experience',
            'photo' => 'assets/images/partners/rezaul-ekram.webp',
            'tags' => [
                ['label' => 'Inbound Tourism', 'hl' => true],
                ['label' => 'Outbound Tourism', 'hl' => true],
                ['label' => 'Corporate Travel', 'hl' => false],
                ['label' => 'Incentive Tourism', 'hl' => false],
                ['label' => 'Destination Planning', 'hl' => false],
                ['label' => 'Policy Advocacy', 'hl' => false],
            ],
            'bios' => [
                'Mr. Rezaul Ekram is a highly respected and accomplished tourism professional with more than <strong>25 years of comprehensive experience</strong> in the travel and tourism industry. His expertise spans inbound, outbound, domestic, corporate, and incentive tourism, making him a versatile leader with a deep understanding of both local and international travel markets. Over the years, he has built a reputation for excellence in tourism development, destination promotion, and institutional leadership.',
                "A visionary in the sector, Mr. Ekram has played a significant role in advancing Bangladesh's tourism industry on the global stage. He is widely recognized for his contributions to policy advocacy, destination planning, and the development of tourism products that highlight the country's rich cultural and natural heritage. His leadership has been instrumental in strengthening industry collaboration and creating platforms that connect Bangladesh with international tourism stakeholders.",
                'His distinguished career includes several prominent leadership roles. He served as Founder President of the <strong>Bangladesh Inbound Tour Operators Association (BDINBOUND)</strong>, Founder President of the <strong>World Travellers Club (WTC)</strong>, and President of the <strong>South Asian Tourism Federation (Bangladesh Chapter)</strong>. He also served as Executive Director of the Bangladesh Foundation for Tourism Development and COO of the Bangladesh International Tourism Fair (BITF), and as Adviser &amp; Former Director of TOAB and Bangladesh Partner for SATTE.',
                'Beyond business, he is a well-known cultural figure with over <strong>40 years of involvement</strong> as a television and stage actor and a theatre leader — giving him a distinctive perspective on tourism as both an economic driver and a cultural bridge. As a Partner of Bongo Tanbo Travels, he brings strategic leadership, extensive global exposure, and a strong international network spanning continents from Australia to the United States.',
            ],
            'roles' => [
                ['icon' => 'fas fa-layer-group', 'title' => 'Founder President', 'org' => 'Bangladesh Inbound Tour Operators Association (BDINBOUND)'],
                ['icon' => 'fas fa-globe', 'title' => 'Founder President', 'org' => 'World Travellers Club (WTC)'],
                ['icon' => 'fas fa-landmark', 'title' => 'President', 'org' => 'South Asian Tourism Federation (Bangladesh Chapter)'],
                ['icon' => 'fas fa-calendar-check', 'title' => 'Chief Operating Officer', 'org' => 'Bangladesh International Tourism Fair (BITF)'],
                ['icon' => 'fas fa-building', 'title' => 'Executive Director', 'org' => 'Bangladesh Foundation for Tourism Development'],
                ['icon' => 'fas fa-handshake', 'title' => 'Adviser & Former Director', 'org' => 'TOAB & SATTE Bangladesh Partner'],
            ],
            'edu_title' => 'University of Dhaka',
            'edu_desc' => " — Master's & Bachelor's in Economics · Professional trainings in Leadership, Crisis Management, Project Management & Entrepreneurship",
        ],
        [
            'num' => '03',
            'name' => 'Mr. Hyder Lemon',
            'role' => 'Partner & Japan Operations Director, Bongo Tanbo Travels',
            'experience' => '10+ Years Experience',
            'photo' => 'assets/images/partners/lemon.webp',
            'tags' => [
                ['label' => 'Japan Operations', 'hl' => true],
                ['label' => 'Cross-Border Hospitality', 'hl' => true],
                ['label' => 'Inbound & Outbound Logistics', 'hl' => false],
                ['label' => 'Cultural Exchange', 'hl' => false],
            ],
            'bios' => [
                'Based in Fukuoka, Japan, Mr. Hyder Lemon leads Bongo Tanbo Travels’ Japanese headquarters and cross-border hospitality operations. He ensures seamless coordination for Japanese guests discovering Bangladesh as well as Bangladeshi travelers exploring Tokyo, Kyoto, Mount Fuji, and Kyushu.',
                'Combining deep familiarity with Japanese service benchmarks, logistics precision, and Bangladeshi cultural warmth, he oversees direct partner networks with Japanese hotels, transport providers, and academic and cultural delegations.',
            ],
            'roles' => [
                ['icon' => 'fas fa-building', 'title' => 'Japan Office Director', 'org' => 'Bongo Tanbo Travels — Fukuoka, Japan'],
                ['icon' => 'fas fa-globe', 'title' => 'Bilateral Tour Coordinator', 'org' => 'Bangladesh–Japan Cultural & Heritage Delegations'],
                ['icon' => 'fas fa-layer-group', 'title' => 'Logistics & Hospitality Lead', 'org' => 'Inbound & Outbound Ground Operations'],
                ['icon' => 'fas fa-handshake', 'title' => 'Client Relations Liaison', 'org' => 'Bilingual Traveler Support Desk'],
            ],
            'edu_title' => 'Japan–Bangladesh Cross-Border Hospitality',
            'edu_desc' => ' · International Travel & Logistics Management',
        ],
    ];
@endphp

<div class="btt-partners">
    <!-- HERO -->
    <section class="btt-partners__hero">
        <div class="btt-partners__hero-badge">✦ Bongo Tanbo Travels ✦</div>
        <h1>About Our <span>Partners</span></h1>
        <p>Trusted partnerships built on years of experience, delivering exceptional travel experiences across Bangladesh and beyond.</p>
        <div class="btt-partners__divider">
            <span></span><i></i><span></span>
        </div>
    </section>

    <!-- CONTENT -->
    <div class="btt-partners__section">
        @foreach($partners as $p)
            <article class="btt-partners__card">
                <div class="btt-partners__card-header">
                    <div class="btt-partners__avatar">
                        <img src="{{ asset($p['photo']) }}" alt="{{ $p['name'] }}" width="160" height="160" loading="lazy" decoding="async">
                    </div>

                    <div class="btt-partners__header-info">
                        <h2>{{ $p['name'] }}</h2>
                        <div class="btt-partners__role">
                            <i class="fas fa-handshake me-1"></i> {{ $p['role'] }}
                        </div>
                        <span class="btt-partners__exp-badge">
                            <i class="fas fa-star me-1"></i> {{ $p['experience'] }}
                        </span>
                        <div class="btt-partners__tags">
                            @foreach($p['tags'] as $tag)
                                <span class="btt-partners__tag {{ $tag['hl'] ? 'btt-partners__tag--hl' : '' }}">{{ $tag['label'] }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="btt-partners__card-number">{{ $p['num'] }}</div>
                </div>

                <div class="btt-partners__card-body">
                    <div class="btt-partners__bio">
                        @foreach($p['bios'] as $paragraph)
                            <p>{!! $paragraph !!}</p>
                        @endforeach
                    </div>

                    <div class="btt-partners__highlights">
                        <div class="btt-partners__highlights-title">
                            <i class="fas fa-trophy me-2" style="color: var(--bp-gold);"></i>Key Leadership Roles
                        </div>
                        <div class="btt-partners__highlights-grid">
                            @foreach($p['roles'] as $role)
                                <div class="btt-partners__highlight-item">
                                    <div class="btt-partners__h-icon">
                                        <i class="{{ $role['icon'] }}"></i>
                                    </div>
                                    <div class="btt-partners__h-text">
                                        <strong>{{ $role['title'] }}</strong>
                                        {{ $role['org'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="btt-partners__edu-bar">
                        <div class="btt-partners__edu-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="btt-partners__edu-text">
                            <strong>{{ $p['edu_title'] }}</strong>{{ $p['edu_desc'] }}
                        </div>
                    </div>
                </div>
            </article>
        @endforeach

        <!-- QUOTE -->
        <div class="btt-partners__quote">
            <p>“Travel is not an escape, but a return to the earth—more aware, more accountable, and more alive.”</p>
            <span>— Bongo Tanbo Travels</span>
        </div>
    </div>
</div>
@endsection
