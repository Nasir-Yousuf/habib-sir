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
    <title>Forgot Password | {{ $siteBrand }}</title>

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
        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            max-width: 440px;
            width: 100%;
        }
        .btn-theme {
            background-color: #d34038;
            color: #ffffff;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px;
            transition: all 0.3s;
            border: none;
        }
        .btn-theme:hover {
            background-color: #b5322b;
            color: #ffffff;
        }
        .fs-7 { font-size: 0.875rem !important; }
    </style>
</head>
<body>
    @include('components.nav-loader', ['mode' => 'auth', 'brand' => $siteBrand, 'logo' => $siteLogo])
    <div class="auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}">
                <img src="{{ $siteLogo }}" alt="{{ $siteBrand }} Logo" width="65" height="65" class="mb-2">
            </a>
            <h3 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif; color: #004d38;">Reset Your Password</h3>
            <p class="text-muted fs-7 mb-0">Enter your email address and we will send you a password reset link.</p>
        </div>

        @include('components.alert')

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label fs-7 fw-bold text-muted">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 shadow-none" placeholder="you@example.com" required autofocus value="{{ old('email') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-theme w-100 mb-3">
                <span>Send Reset Link</span> <i class="far fa-paper-plane ms-2"></i>
            </button>

            <div class="text-center fs-7 text-muted mt-3">
                Remembered your password?
                <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Back to Sign In</a>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" nonce="{{ $cspNonce ?? '' }}"></script>
</body>
</html>
