<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Reviewer Admin Verification | {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</title>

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
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            max-width: 440px;
            width: 100%;
        }
        .btn-theme {
            background-color: #006a4e;
            color: #ffffff;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px;
            transition: background-color 0.25s ease;
            border: none;
        }
        .btn-theme:hover {
            background-color: #004d38;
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
        <div class="text-center mb-4">
            <a href="{{ route('home') }}">
                <img src="{{ \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null) }}" alt="{{ $siteSettings['company_name'] ?? 'Bongo Tanbo' }} Logo" width="65" height="61" class="mb-2">
            </a>
            <h1 class="h4 fw-bold mb-1" style="font-family: 'Outfit', sans-serif; color: #004d38;">Reviewer Admin Access</h1>
            <p class="text-muted fs-7 mb-0">Temporary review verification for {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</p>
        </div>

        @include('components.alert')

        @if(! $hasAccessCode)
            <div class="alert alert-warning fs-7 rounded-3">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Reviewer access code is not configured (`DEMO_ADMIN_ACCESS_CODE`). Please sign in using standard administrator credentials.
            </div>
        @else
            <form action="{{ route('login.admin.submit', [], false) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="access_code" class="form-label fs-7 fw-bold text-muted">Reviewer Access Code</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted" aria-hidden="true"></i></span>
                        <input type="password"
                               name="access_code"
                               id="access_code"
                               class="form-control border-start-0 shadow-none"
                               placeholder="Enter reviewer access code"
                               required
                               autofocus
                               autocomplete="off">
                    </div>
                    <div class="form-text fs-7">Ask the project owner for the temporary reviewer verification code.</div>
                </div>

                <button type="submit" class="btn btn-theme w-100 mb-3">
                    <i class="fas fa-user-shield me-2" aria-hidden="true"></i> Verify &amp; Enter Admin Dashboard
                </button>
            </form>
        @endif

        <div class="text-center fs-7 mt-3">
            <a href="{{ route('login', [], false) }}" class="text-success fw-bold text-decoration-none d-inline-block mb-2">
                <i class="fas fa-sign-in-alt me-1" aria-hidden="true"></i> Sign In with Email &amp; Password
            </a>
        </div>

        <div class="text-center mt-2">
            <a href="{{ route('home') }}" class="text-decoration-none fs-7 text-muted">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Return to Homepage
            </a>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" nonce="{{ $cspNonce ?? '' }}"></script>
</body>
</html>
