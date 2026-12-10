@extends('layouts.admin')

@section('title', 'Homepage & Pages CMS')
@section('header_title', 'Homepage & Pages CMS')

@section('content')
@php
    $riverine = $sections['home_riverine'] ?? null;
    $homeAbout = $sections['home_about'] ?? null;
    $whyUs = $sections['home_why_choose_us'] ?? null;
    $promo = $sections['home_promo_deals'] ?? null;
    $collage = $sections['home_popular_collage'] ?? null;
    $cta = $sections['home_cta_highlight'] ?? null;
    $homeHeaders = $sections['home_section_headers'] ?? null;
    $aboutPage = $sections['about_page'] ?? null;
    $privacy = $sections['privacy_policy'] ?? null;
    $terms = $sections['terms_conditions'] ?? null;
    $partnersPage = $sections['partners_page'] ?? null;
    $aboutBd = $sections['about_bangladesh'] ?? null;
    $aboutJp = $sections['about_japan'] ?? null;
@endphp

<form action="{{ route('admin.cms.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <ul class="nav nav-pills mb-4 gap-2" id="cmsTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-home" type="button">Homepage Sections</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-why-promo" type="button">Why Us, Deals &amp; Collage</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-pages" type="button">About, Partners, Privacy &amp; Terms</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-countries" type="button">Bangladesh &amp; Japan Pages</button></li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: Riverine, Home About & CTA -->
        <div class="tab-pane fade show active" id="tab-home">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">1. Bangladesh Showcase ("A Riverine Country")</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Badge</label>
                        <input type="text" name="riverine_badge" class="form-control rounded-3" value="{{ $riverine?->content['badge'] ?? 'Bangladesh' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Title Line 1</label>
                        <input type="text" name="riverine_title" class="form-control rounded-3" value="{{ $riverine?->title ?? 'A Riverine' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Title Line 2 (Cursive)</label>
                        <input type="text" name="riverine_subtitle" class="form-control rounded-3" value="{{ $riverine?->subtitle ?? 'Country' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Description (supports {bd_area}, {bd_population}, {bd_capital})</label>
                        <textarea name="riverine_description" class="form-control rounded-3" rows="3">{{ $riverine?->content['description'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Highlight Tags (Comma separated)</label>
                        <input type="text" name="riverine_tags" class="form-control rounded-3" value="{{ implode(', ', $riverine?->content['tags'] ?? []) }}">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">2. Homepage About Section</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="home_about_subtitle" class="form-control rounded-3" value="{{ $homeAbout?->subtitle ?? 'About Us' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Heading</label>
                        <input type="text" name="home_about_title" class="form-control rounded-3" value="{{ $homeAbout?->title ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Upload About Image</label>
                        <input type="file" name="about_image_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Or Image Path</label>
                        <input type="text" name="about_image_path" class="form-control rounded-3" value="{{ $homeAbout?->image_path ?? 'assets/images/about-img.webp' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="home_about_description" class="form-control rounded-3" rows="3">{{ $homeAbout?->content['description'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Quote</label>
                        <input type="text" name="home_about_quote" class="form-control rounded-3" value="{{ $homeAbout?->content['quote'] ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Checklist Features (One per line)</label>
                        <textarea name="home_about_features" class="form-control rounded-3" rows="3">{{ implode("\n", $homeAbout?->content['features'] ?? []) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-success mb-3">3. Travel Highlight CTA Banner</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Badge / Subtitle</label>
                        <input type="text" name="cta_subtitle" class="form-control rounded-3" value="{{ $cta?->subtitle ?? 'Travel Highlight' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Headline</label>
                        <input type="text" name="cta_title" class="form-control rounded-3" value="{{ $cta?->title ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Button Text</label>
                        <input type="text" name="cta_button_text" class="form-control rounded-3" value="{{ $cta?->content['button_text'] ?? 'Book Now' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Button URL</label>
                        <input type="text" name="cta_button_url" class="form-control rounded-3" value="{{ $cta?->content['button_url'] ?? '#heroBookingForm' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Upload CTA Background</label>
                        <input type="file" name="cta_bg_file" class="form-control rounded-3" accept="image/*">
                        <input type="hidden" name="cta_bg_path" value="{{ $cta?->image_path ?? 'assets/images/cta-bg.webp' }}">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mt-4">
                <h5 class="fw-bold text-success mb-3">4. Homepage Catalog &amp; Blog Section Headings</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Tour Packages Subtitle</label>
                        <input type="text" name="tours_sec_subtitle" class="form-control rounded-3" value="{{ $homeHeaders?->subtitle ?? 'Explore Best Offers' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Tour Packages Heading</label>
                        <input type="text" name="tours_sec_title" class="form-control rounded-3" value="{{ $homeHeaders?->title ?? 'Our Tour Packages' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Categories Subtitle</label>
                        <input type="text" name="cats_sec_subtitle" class="form-control rounded-3" value="{{ $homeHeaders?->content['categories_subtitle'] ?? 'Our Top Destination Packages' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Categories Heading</label>
                        <input type="text" name="cats_sec_title" class="form-control rounded-3" value="{{ $homeHeaders?->content['categories_title'] ?? 'Inspiration For Future Travel' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Categories Description</label>
                        <input type="text" name="cats_sec_desc" class="form-control rounded-3" value="{{ $homeHeaders?->content['categories_desc'] ?? 'Our curated destination passes save you more than individual tickets for your tailored holiday experience.' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Blog Section Subtitle</label>
                        <input type="text" name="blogs_sec_subtitle" class="form-control rounded-3" value="{{ $homeHeaders?->content['blogs_subtitle'] ?? 'Latest Blog & Experience' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Blog Section Heading</label>
                        <input type="text" name="blogs_sec_title" class="form-control rounded-3" value="{{ $homeHeaders?->content['blogs_title'] ?? 'Latest Travel Insights and Destination Guides' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Blog Section Background</label>
                        <input type="file" name="blogs_bg_file" class="form-control form-control-sm rounded-3 mb-1" accept="image/*">
                        <input type="text" name="blogs_bg_path" class="form-control form-control-sm rounded-3" value="{{ $homeHeaders?->image_path ?? 'assets/images/blog-bg.webp' }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Why Choose Us, Promo Deals, Collage -->
        <div class="tab-pane fade" id="tab-why-promo">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">Why Choose Us (6 Cards)</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="why_subtitle" class="form-control rounded-3" value="{{ $whyUs?->subtitle ?? 'Bongo Tanbo Travels' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Title</label>
                        <input type="text" name="why_title" class="form-control rounded-3" value="{{ $whyUs?->title ?? 'Why Choose Us?' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Background Image</label>
                        <input type="file" name="why_bg_file" class="form-control rounded-3" accept="image/*">
                        <input type="hidden" name="why_bg_path" value="{{ $whyUs?->image_path ?? 'assets/images/bg-choose-us.webp' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Intro Text</label>
                        <input type="text" name="why_intro" class="form-control rounded-3" value="{{ $whyUs?->content['intro'] ?? '' }}">
                    </div>
                </div>
                @php
                    $whyCardsList = $whyUs?->content['cards'] ?? [];
                    if (empty($whyCardsList)) {
                        $whyCardsList = array_fill(0, 6, ['icon' => 'fas fa-star', 'title' => '', 'description' => '']);
                    }
                @endphp
                <div class="row g-3">
                    @foreach($whyCardsList as $i => $card)
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="row g-2">
                                    <div class="col-5">
                                        <label class="form-label small text-muted">Icon Class</label>
                                        <input type="text" name="why_cards[{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $card['icon'] ?? '' }}">
                                    </div>
                                    <div class="col-7">
                                        <label class="form-label small text-muted">Card {{ $i + 1 }} Title</label>
                                        <input type="text" name="why_cards[{{ $i }}][title]" class="form-control form-control-sm" value="{{ $card['title'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="why_cards[{{ $i }}][description]" class="form-control form-control-sm" rows="2">{{ $card['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">Promotional Deal Banners (3 Cards)</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Upload Section Background</label>
                        <input type="file" name="promo_section_bg_file" class="form-control form-control-sm rounded-3" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Or Section Background Path</label>
                        <input type="text" name="promo_section_bg_path" class="form-control form-control-sm rounded-3" value="{{ $promo?->image_path ?? 'assets/images/deal-bg.webp' }}">
                    </div>
                </div>
                @php
                    $promoCardsList = $promo?->content['cards'] ?? [];
                    if (empty($promoCardsList)) {
                        $promoCardsList = array_fill(0, 3, ['title' => '', 'bg_image' => 'assets/images/deal-1.webp', 'badge_image' => 'assets/images/badge-1.webp']);
                    }
                @endphp
                <div class="row g-3">
                    @foreach($promoCardsList as $i => $deal)
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-light">
                                <label class="form-label small fw-bold">Banner {{ $i + 1 }} Headline</label>
                                <textarea name="promo_cards[{{ $i }}][title]" class="form-control form-control-sm mb-2" rows="3">{{ $deal['title'] ?? '' }}</textarea>
                                <label class="form-label small text-muted">Replace Background</label>
                                <input type="file" name="promo_bg_files[{{ $i }}]" class="form-control form-control-sm mb-1" accept="image/*">
                                <input type="text" name="promo_cards[{{ $i }}][bg_image]" class="form-control form-control-sm mb-2" value="{{ $deal['bg_image'] ?? '' }}">
                                <label class="form-label small text-muted">Badge Image</label>
                                <input type="file" name="promo_badge_files[{{ $i }}]" class="form-control form-control-sm mb-1" accept="image/*">
                                <input type="text" name="promo_cards[{{ $i }}][badge_image]" class="form-control form-control-sm" value="{{ $deal['badge_image'] ?? '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-success mb-3">Popular In Bangladesh Collage (6 Items)</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="collage_subtitle" class="form-control rounded-3" value="{{ $collage?->subtitle ?? 'Our Recommendations' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Title</label>
                        <input type="text" name="collage_title" class="form-control rounded-3" value="{{ $collage?->title ?? 'Popular In Bangladesh' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Section Background Image</label>
                        <input type="file" name="collage_bg_file" class="form-control form-control-sm rounded-3 mb-1" accept="image/*">
                        <input type="text" name="collage_bg_path" class="form-control form-control-sm rounded-3" value="{{ $collage?->image_path ?? 'assets/images/gov-bg.webp' }}">
                    </div>
                </div>
                @php
                    $collageItemsList = $collage?->content['items'] ?? [];
                    if (empty($collageItemsList)) {
                        $collageItemsList = array_fill(0, 6, ['tag' => '', 'title' => '', 'image' => 'assets/images/gov-waterfalls.webp', 'query_key' => 'search', 'query_val' => '']);
                    }
                @endphp
                <div class="row g-3">
                    @foreach($collageItemsList as $i => $item)
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label small text-muted">Tag</label>
                                        <input type="text" name="collage_items[{{ $i }}][tag]" class="form-control form-control-sm" value="{{ $item['tag'] ?? '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small text-muted">Title</label>
                                        <input type="text" name="collage_items[{{ $i }}][title]" class="form-control form-control-sm" value="{{ $item['title'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small text-muted">Upload Photo</label>
                                        <input type="file" name="collage_image_files[{{ $i }}]" class="form-control form-control-sm mb-1" accept="image/*">
                                        <input type="text" name="collage_items[{{ $i }}][image]" class="form-control form-control-sm" value="{{ $item['image'] ?? '' }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="collage_items[{{ $i }}][query_key]" class="form-control form-control-sm" value="{{ $item['query_key'] ?? 'search' }}" placeholder="search/destination">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="collage_items[{{ $i }}][query_val]" class="form-control form-control-sm" value="{{ $item['query_val'] ?? '' }}" placeholder="Filter value">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tab 3: About Us, Privacy Policy & Terms -->
        <div class="tab-pane fade" id="tab-pages">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">About Us Page Content</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Badge / Subtitle</label>
                        <input type="text" name="about_page_subtitle" class="form-control rounded-3" value="{{ $aboutPage?->subtitle ?? 'OUR HERITAGE' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Main Heading</label>
                        <input type="text" name="about_page_title" class="form-control rounded-3" value="{{ $aboutPage?->title ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Upload About Photo</label>
                        <input type="file" name="about_page_img_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Or Photo Path</label>
                        <input type="text" name="about_page_img_path" class="form-control rounded-3" value="{{ $aboutPage?->image_path ?? 'assets/images/about-img.webp' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Paragraph 1</label>
                        <textarea name="about_page_p1" class="form-control rounded-3" rows="3">{{ $aboutPage?->content['paragraph_1'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Quote</label>
                        <input type="text" name="about_page_quote" class="form-control rounded-3" value="{{ $aboutPage?->content['quote'] ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Paragraph 2</label>
                        <textarea name="about_page_p2" class="form-control rounded-3" rows="3">{{ $aboutPage?->content['paragraph_2'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Commitment Subtitle</label>
                        <input type="text" name="about_commitment_subtitle" class="form-control rounded-3" value="{{ $aboutPage?->content['commitment_subtitle'] ?? 'OUR COMMITMENT' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Commitment Heading</label>
                        <input type="text" name="about_commitment_title" class="form-control rounded-3" value="{{ $aboutPage?->content['commitment_title'] ?? 'Why Travel With Us?' }}">
                    </div>
                    @php
                        $commitCards = $aboutPage?->content['commitment_cards'] ?? [
                            ['icon' => 'fas fa-shield-alt', 'title' => 'Safety & Precision', 'description' => 'Every vehicle, vessel, hotel, and guide is rigorously vetted according to Japanese safety benchmarks.'],
                            ['icon' => 'fas fa-heart', 'title' => 'Genuine Local Immersion', 'description' => 'We take you beyond ordinary tourist stops into tea plucking villages, artisan potteries, and tribal hamlets.'],
                            ['icon' => 'fas fa-clock', 'title' => '24/7 Dedicated Support', 'description' => 'Our bilingual customer assistance coordinators in Dhaka and Fukuoka support you at every milestone.'],
                        ];
                    @endphp
                    @foreach($commitCards as $cIdx => $cCard)
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-light">
                                <input type="text" name="about_commitment_cards[{{ $cIdx }}][icon]" class="form-control form-control-sm mb-1" value="{{ $cCard['icon'] ?? 'fas fa-star' }}" placeholder="Icon">
                                <input type="text" name="about_commitment_cards[{{ $cIdx }}][title]" class="form-control form-control-sm mb-1" value="{{ $cCard['title'] ?? '' }}" placeholder="Card Title">
                                <textarea name="about_commitment_cards[{{ $cIdx }}][description]" class="form-control form-control-sm" rows="2">{{ $cCard['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">Partners Page Text</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Hero Subtitle</label>
                        <input type="text" name="partners_hero_subtitle" class="form-control rounded-3" value="{{ $partnersPage?->subtitle ?? 'Trusted partnerships built on years of experience, delivering exceptional travel experiences across Bangladesh and beyond.' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Bottom Quote</label>
                        <input type="text" name="partners_quote" class="form-control rounded-3" value="{{ $partnersPage?->content['quote'] ?? '“Travel is not an escape, but a return to the earth—more aware, more accountable, and more alive.”' }}">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">Privacy Policy</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Title</label>
                        <input type="text" name="privacy_title" class="form-control rounded-3" value="{{ $privacy?->title ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="privacy_subtitle" class="form-control rounded-3" value="{{ $privacy?->subtitle ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Intro Paragraph</label>
                        <textarea name="privacy_intro" class="form-control rounded-3" rows="2">{{ $privacy?->content['intro'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Information We Collect (One per line)</label>
                        <textarea name="privacy_collect" class="form-control rounded-3" rows="4">{{ implode("\n", $privacy?->content['collect_items'] ?? []) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">How We Use Information (One per line)</label>
                        <textarea name="privacy_use" class="form-control rounded-3" rows="4">{{ implode("\n", $privacy?->content['use_items'] ?? []) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Data Protection &amp; Sharing</label>
                        <textarea name="privacy_protection" class="form-control rounded-3" rows="2">{{ $privacy?->content['protection_text'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Your Rights &amp; User Responsibility</label>
                        <textarea name="privacy_rights" class="form-control rounded-3" rows="2">{{ $privacy?->content['rights_text'] ?? 'You have the right to request access to your personal data, ask for corrections, or request deletion where applicable. Travelers are responsible for providing accurate personal and passport information during booking.' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Service Policy (One bullet per line)</label>
                        <textarea name="privacy_service_policy" class="form-control rounded-3" rows="4">{{ implode("\n", $privacy?->content['service_policy_items'] ?? []) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Our Commitment Note</label>
                        <textarea name="privacy_commitment" class="form-control rounded-3" rows="2">{{ $privacy?->content['commitment_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-success mb-3">Terms &amp; Conditions</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Title</label>
                        <input type="text" name="terms_title" class="form-control rounded-3" value="{{ $terms?->title ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="terms_subtitle" class="form-control rounded-3" value="{{ $terms?->subtitle ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Top Notice</label>
                        <textarea name="terms_notice" class="form-control rounded-3" rows="2">{{ $terms?->content['notice'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Terms List (One item per line)</label>
                        <textarea name="terms_list" class="form-control rounded-3" rows="5">{{ implode("\n", $terms?->content['terms_list'] ?? []) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Refund Policy Items (One item per line)</label>
                        <textarea name="terms_refund_list" class="form-control rounded-3" rows="5">{{ implode("\n", $terms?->content['refund_policy_items'] ?? []) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Our Commitment Note</label>
                        <textarea name="terms_commitment" class="form-control rounded-3" rows="2">{{ $terms?->content['commitment_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: About Bangladesh & About Japan Pages -->
        <div class="tab-pane fade" id="tab-countries">
            @php
                $bdStatsText = collect($aboutBd?->content['stats'] ?? [])->map(fn($s) => ($s['value'] ?? '') . ' | ' . ($s['label'] ?? ''))->implode("\n");
                $bdFactCardsText = collect($aboutBd?->content['fact_cards'] ?? [])->map(fn($c) => ($c['icon'] ?? '') . ' | ' . ($c['title'] ?? '') . ' | ' . ($c['desc'] ?? ''))->implode("\n");
                $bdArchText = collect($aboutBd?->content['archaeology'] ?? [])->map(fn($a) => ($a['badge'] ?? '') . ' | ' . ($a['title'] ?? '') . ' | ' . ($a['icon'] ?? '') . ' | ' . ($a['desc'] ?? ''))->implode("\n");
                $bdFestText = collect($aboutBd?->content['festivals'] ?? [])->map(fn($f) => ($f['icon'] ?? '') . ' | ' . ($f['title'] ?? '') . ' | ' . ($f['desc'] ?? ''))->implode("\n");
                $bdLandText = collect($aboutBd?->content['landscapes'] ?? [])->map(fn($l) => ($l['tag'] ?? '') . ' | ' . ($l['title'] ?? '') . ' | ' . ($l['icon'] ?? '') . ' | ' . ($l['img'] ?? '') . ' | ' . ($l['slug'] ?? '') . ' | ' . ($l['desc'] ?? ''))->implode("\n");
                $bdSeasonsText = collect($aboutBd?->content['seasons'] ?? [])->map(fn($s) => ($s['name'] ?? '') . ' | ' . ($s['period'] ?? '') . ' | ' . ($s['icon'] ?? '') . ' | ' . ($s['bg'] ?? '') . ' | ' . ($s['color'] ?? '') . ' | ' . ($s['desc'] ?? ''))->implode("\n");
                $jpHighlightsText = collect($aboutJp?->content['highlights'] ?? [])->map(fn($h) => ($h['title'] ?? '') . ' | ' . ($h['desc'] ?? ''))->implode("\n");
            @endphp
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-success mb-3">About Bangladesh Page</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Hero Badge</label>
                        <input type="text" name="bd_hero_badge" class="form-control rounded-3" value="{{ $aboutBd?->content['hero_badge'] ?? "Discover South Asia's Hidden Gem" }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Intro Subtitle</label>
                        <input type="text" name="bd_intro_subtitle" class="form-control rounded-3" value="{{ $aboutBd?->subtitle ?? 'ABOUT BANGLADESH' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Intro Title</label>
                        <input type="text" name="bd_intro_title" class="form-control rounded-3" value="{{ $aboutBd?->title ?? 'The Land of Rivers & Timeless Beauty' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Hero Lead Text</label>
                        <textarea name="bd_hero_lead" class="form-control rounded-3" rows="2">{{ $aboutBd?->content['hero_lead'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Intro Paragraph 1</label>
                        <textarea name="bd_intro_p1" class="form-control rounded-3" rows="3">{{ $aboutBd?->content['intro_p1'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Intro Paragraph 2</label>
                        <textarea name="bd_intro_p2" class="form-control rounded-3" rows="3">{{ $aboutBd?->content['intro_p2'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Hero Stat Pills (Value | Label per line)</label>
                        <textarea name="bd_stats_text" class="form-control rounded-3" rows="4">{{ $bdStatsText }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Festivals (Icon | Title | Desc per line)</label>
                        <textarea name="bd_festivals_text" class="form-control rounded-3" rows="4">{{ $bdFestText }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Key Fact Cards (Icon | Title | Desc per line; supports {bd_area})</label>
                        <textarea name="bd_fact_cards_text" class="form-control rounded-3" rows="4">{{ $bdFactCardsText }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Archaeological Wonders (Badge | Title | Icon | Desc per line)</label>
                        <textarea name="bd_archaeology_text" class="form-control rounded-3" rows="4">{{ $bdArchText }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Landscapes &amp; Biodiversity (Tag | Title | Icon | ImagePath | DestinationSlug | Desc per line)</label>
                        <textarea name="bd_landscapes_text" class="form-control rounded-3" rows="5">{{ $bdLandText }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Six Seasons (Name | Period | Icon | BgHex | ColorHex | Desc per line)</label>
                        <textarea name="bd_seasons_text" class="form-control rounded-3" rows="5">{{ $bdSeasonsText }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-success mb-3">About Japan Page</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Badge</label>
                        <input type="text" name="jp_badge" class="form-control rounded-3" value="{{ $aboutJp?->content['badge'] ?? 'Bangladesh–Japan Joint Venture' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Banner Title</label>
                        <input type="text" name="jp_page_title" class="form-control rounded-3" value="{{ $aboutJp?->title ?? 'About Japan' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Banner Subtitle</label>
                        <input type="text" name="jp_page_subtitle" class="form-control rounded-3" value="{{ $aboutJp?->subtitle ?? 'Timeless Shrines, Bullet Trains & Our Fukuoka Home Base' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Intro Subtitle</label>
                        <input type="text" name="jp_intro_subtitle" class="form-control rounded-3" value="{{ $aboutJp?->content['intro_subtitle'] ?? 'Where Tradition Meets Innovation' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Intro Heading</label>
                        <input type="text" name="jp_intro_title" class="form-control rounded-3" value="{{ $aboutJp?->content['intro_title'] ?? 'Why Travel to Japan with Bongo Tanbo Travels?' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Paragraph 1</label>
                        <textarea name="jp_intro_p1" class="form-control rounded-3" rows="3">{{ $aboutJp?->content['intro_p1'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Paragraph 2</label>
                        <textarea name="jp_intro_p2" class="form-control rounded-3" rows="3">{{ $aboutJp?->content['intro_p2'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Key Japan Highlights (Title | Description per line)</label>
                        <textarea name="jp_highlights_text" class="form-control rounded-3" rows="4">{{ $jpHighlightsText }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold">
            <i class="fas fa-save me-1"></i> Save All CMS Changes
        </button>
    </div>
</form>
@endsection
