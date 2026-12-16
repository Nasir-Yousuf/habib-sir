<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request and apply production security headers.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cspNonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $cspNonce);
        View::share('cspNonce', $cspNonce);

        $response = $next($request);

        // 1. Prevent Clickjacking: deny framing from unauthorized origins
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // 2. Prevent MIME-type Sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // 3. Cross-Site Scripting (XSS) Protection Filter
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // 4. Referrer Policy: Send referrer only on same-origin or secure origins
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // 5. Permissions Policy: Disable invasive browser hardware APIs
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');

        // 6. Cross-Origin-Opener-Policy: Isolate browsing context while allowing external social/WhatsApp popups
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        // 7. Content-Security-Policy with per-request script nonces (no unsafe-inline in script-src)
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$cspNonce}' 'strict-dynamic' https://translate.google.com https://translate.googleapis.com https://translate-pa.googleapis.com https://www.gstatic.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://www.gstatic.com https://translate.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https:",
            "frame-src 'self' https://www.google.com https://maps.google.com https://translate.google.com",
            "connect-src 'self' https://translate.google.com https://translate.googleapis.com https://translate-pa.googleapis.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
        $response->headers->set('Content-Security-Policy', $csp);

        // 7. Strict Transport Security (HSTS): Enforce HTTPS in production
        if ($request->isSecure() || app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // 7. Remove server fingerprinting headers safely before output begins
        $response->headers->remove('X-Powered-By');
        if (! headers_sent() && function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }

        return $response;
    }
}
