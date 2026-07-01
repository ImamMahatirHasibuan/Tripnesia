<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SecurityHeaders
 *
 * Menambahkan HTTP security headers standar yang mencegah class serangan umum:
 * - X-Frame-Options: mencegah clickjacking (situs di-embed via iframe)
 * - X-Content-Type-Options: mencegah MIME sniffing
 * - Referrer-Policy: membatasi informasi referrer yang bocor ke situs lain
 * - Permissions-Policy: membatasi akses fitur browser yang tidak dipakai
 * - Strict-Transport-Security: paksa browser selalu pakai HTTPS (hanya di production)
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if (config('app.env') === 'production') {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
