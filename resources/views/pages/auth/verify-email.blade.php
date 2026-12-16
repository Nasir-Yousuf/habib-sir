@php
    $siteBrand = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
    $siteLogo = \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Verify Email Address | {{ $siteBrand }}</title>

    <link rel="shortcut icon" href="{{ $siteLogo }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #0e1b27 0%, #121915 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .verify-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            max-width: 480px;
            width: 100%;
        }
        .btn-theme {
            background-color: #d34038;
            color: #ffffff;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 24px;
            transition: all 0.3s;
            border: none;
        }
        .btn-theme:hover {
            background-color: #b5322b;
            color: #ffffff;
        }
    </style>
</head>
<body>
    @include('components.nav-loader', ['mode' => 'auth', 'brand' => $siteBrand, 'logo' => $siteLogo])
    <div class="verify-card p-4 p-sm-5 text-center">
        <a href="{{ route('home') }}">
            <img src="{{ $siteLogo }}" alt="{{ $siteBrand }} Logo" width="60" height="60" class="mb-3">
        </a>
        <h3 class="fw-bold mb-2" style="font-family: 'Outfit', sans-serif; color: #004d38;">Verify Your Email</h3>
        <p class="text-muted small mb-4">
            To protect traveler privacy, guest bookings submitted with <strong>{{ auth()->user()->email }}</strong> are only accessible after you verify your email address.
        </p>

        @include('components.alert')

        <form action="{{ route('verification.send') }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-theme w-100">
                <i class="far fa-paper-plane me-1"></i> Resend Verification Email
            </button>
        </form>

        <div class="d-flex justify-content-center gap-3 mt-4 pt-3 border-top small">
            <a href="{{ route('my-bookings') }}" class="text-success fw-bold text-decoration-none">My Bookings</a>
            <span class="text-muted">|</span>
            <a href="{{ route('home') }}" class="text-muted text-decoration-none">Homepage</a>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" nonce="{{ $cspNonce ?? '' }}"></script>
</body>
</html>
