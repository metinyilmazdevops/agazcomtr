<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $h = $response->headers;

        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('X-Frame-Options', 'SAMEORIGIN');
        $h->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $h->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $h->set('Cross-Origin-Opener-Policy', 'same-origin');
        if ($request->isSecure()) {
            $h->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        $h->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "img-src 'self' data: https://www.agaz.com.tr https://agaz.com.tr https://www.agazmarket.com",
            "style-src 'self'",
            "script-src 'self'",
            "font-src 'self'",
            "connect-src 'self'",
            'frame-src https://www.google.com https://maps.google.com',
            "form-action 'self' https://wa.me https://api.whatsapp.com",
            "base-uri 'self'",
            "frame-ancestors 'self'",
            "object-src 'none'",
        ]));

        if (config('agaz.noindex')) {
            $h->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }
        $h->remove('X-Powered-By');

        return $response;
    }
}
