@props(['tour'])

@php
    $tourParams = array_filter([
        'slug' => $tour->slug,
        'departure_date' => request('departure_date'),
        'slot' => request('slot'),
    ]);
@endphp

<div class="tour-box-items position-relative">
    <div class="thumb position-relative overflow-hidden">
        <img src="{{ asset($tour->resolvedFeaturedImage()) }}"
             alt="{{ $tour->title }}"
             loading="lazy"
             decoding="async"
             width="320"
             height="200"
             class="w-100 object-fit-cover"
             style="height: 200px; transition: transform 0.4s ease;">
        @if($tour->badge_text)
            <span class="position-absolute top-0 start-0 m-2 px-2 py-1 text-white fw-bold rounded-pill" style="background-color: var(--theme-color, #d34038); font-size: 11px;">
                {{ $tour->badge_text }}
            </span>
        @endif
        @if($tour->starting_price)
            <span class="position-absolute bottom-0 end-0 m-2 px-2 py-1 text-white fw-bold rounded-pill" style="background-color: #fb5b32; font-size: 12px;">
                From {{ $tour->formattedPrice() }}
            </span>
        @endif
    </div>
    <div class="content p-2 p-sm-3">
        <h4 class="fs-6 mb-2">
            <a href="{{ route('tours.show', $tourParams) }}" class="text-dark fw-bold text-decoration-none stretched-link">
                {{ $tour->title }}
            </a>
        </h4>
        <ul class="list d-flex justify-content-between align-items-center ps-0 mb-0 text-muted fs-7">
            <li>
                <i class="far fa-calendar text-success" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">{{ $tour->duration_days }} Days{{ $tour->duration_nights ? ' / ' . $tour->duration_nights . 'N' : '' }}</span>
                <span class="d-sm-none">{{ $tour->duration_days }}D{{ $tour->duration_nights ? '/' . $tour->duration_nights . 'N' : '' }}</span>
            </li>
            <li>
                <i class="far fa-flag text-danger" aria-hidden="true"></i>
                <span>{{ $tour->places_count }} {{ Str::plural('place', (int) $tour->places_count) }}</span>
            </li>
        </ul>
        <div class="mt-2 mt-sm-3 pt-1">
            <a href="{{ route('tours.show', $tourParams) }}#book-tour"
               class="theme-btn tour-card-book-btn w-100 justify-content-center position-relative z-2">
                <i class="far fa-calendar-check" aria-hidden="true"></i>
                <span>Book This Tour</span>
            </a>
        </div>
    </div>
</div>
