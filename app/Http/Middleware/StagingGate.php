<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Staging kilidi: STAGING_GATE=true iken tüm site giriş ister.
 * Kullanıcı adı ve şifre .env'den gelir; şifre bcrypt hash olarak saklanır.
 */
class StagingGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('agaz.gate.enabled') || $request->session()->get('staging_ok') === true) {
            return $next($request);
        }

        if ($request->is('giris')) {
            return $next($request);
        }

        $request->session()->put('url.intended', $request->fullUrl());

        return redirect()->route('gate.form');
    }
}
