<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign In | {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset($siteSettings['site_logo'] ?? 'assets/images/logo.webp') }}" type="image/x-icon">

    <!-- Bootstrap 5 & Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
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
        .login-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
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
    @include('components.nav-loader', [
        'mode' => 'auth',
        'brand' => $siteSettings['company_name'] ?? 'Bongo Tanbo Travels',
        'logo' => \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null),
    ])
    <div class="login-card p-4 p-sm-5">
        <!-- Logo & Branding -->
        <div class="text-center mb-4">
            <a href="{{ route('home') }}">
                <img src="{{ \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null) }}" alt="{{ $siteSettings['company_name'] ?? 'Bongo Tanbo' }} Logo" width="65" height="61" class="mb-2">
            </a>
            <h3 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif; color: #004d38;">{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</h3>
            <p class="text-muted fs-7">Traveler &amp; Partner Portal</p>
        </div>

        @include('components.alert')

        <!-- Login Form -->
        <form action="{{ route('login.submit', [], false) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fs-7 fw-bold text-muted">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 shadow-none" placeholder="you@example.com" required autofocus value="{{ old('email') }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fs-7 fw-bold text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 shadow-none" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 fs-7">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label text-muted" for="remember">Keep me logged in</label>
                </div>
                <a href="{{ route('password.request') }}" class="text-success fw-semibold text-decoration-none">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-theme w-100 mb-3">
                <span>Sign In</span> <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        @if(config('app.demo_admin_login'))
            <a href="{{ route('login.admin', [], false) }}" class="btn btn-outline-success w-100 rounded-pill fw-bold py-2 mb-3">
                <i class="fas fa-user-shield me-2"></i> Login as Admin
            </a>
        @endif

        <div class="text-center fs-7 text-muted mb-3">
            Don't have an account yet? 
            <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Create Account</a>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none fs-7 text-muted">
                <i class="fas fa-arrow-left me-1"></i> Return to Homepage
            </a>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" nonce="{{ $cspNonce ?? '' }}"></script>
</body>
</html>
