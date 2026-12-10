<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInputMiddleware
{
    /**
     * Fields that must never be modified by input sanitization.
     *
     * @var list<string>
     */
    private const EXCLUDED_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    /**
     * Handle an incoming request and strip dangerous XSS constructs without corrupting plain text.
     * Output escaping is handled by Laravel Blade's {{ }} and e().
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $fileKeys = array_keys($request->allFiles());
        $input = $fileKeys !== [] ? $request->except($fileKeys) : $request->all();

        array_walk_recursive($input, function (&$value, $key) {
            if (! is_string($value) || in_array((string) $key, self::EXCLUDED_KEYS, true)) {
                return;
            }

            $value = $this->sanitizeString($value);
        });

        $request->merge($input);

        return $next($request);
    }

    private function sanitizeString(string $value): string
    {
        // Loop until fixed-point so nested payloads like <scr<script>...</script>ipt> or javajavascript: cannot reconstruct.
        do {
            $previous = $value;

            // Remove executable/embedded HTML containers and unclosed dangerous tags
            $value = (string) preg_replace(
                '/<(script|iframe|object|embed|svg|style)\b[^>]*>.*?<\/\1\s*>/is',
                '',
                $value
            );
            $value = (string) preg_replace(
                '/<\/?(script|iframe|object|embed|svg)\b[^>]*>/is',
                '',
                $value
            );

            // Strip inline event handlers (including spaces or '/' before '=') and dangerous URI schemes inside HTML tags
            $value = (string) preg_replace_callback('/<[a-z!\/][^>]*>/is', function (array $matches): string {
                $tag = $matches[0];
                $tag = (string) preg_replace('/(?:^|[\s\/])on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $tag);
                $tag = (string) preg_replace('/(?:javascript|vbscript)\s*:|data\s*:\s*text\/html/i', '', $tag);

                return $tag;
            }, $value);

            // Strip standalone dangerous URI schemes
            $value = (string) preg_replace('/(?:javascript|vbscript)\s*:|data\s*:\s*text\/html/i', '', $value);
        } while ($value !== $previous);

        return trim($value);
    }
}
