<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class GateController extends Controller
{
    public function form()
    {
        return response()->view('gate');
    }

    public function login(Request $request)
    {
        $key = 'gate:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $wait = RateLimiter::availableIn($key);

            return back()->withErrors(['user' => "Çok fazla deneme. {$wait} saniye sonra tekrar deneyin."]);
        }

        $data = $request->validate([
            'user' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string', 'max:128'],
        ]);

        $okUser = hash_equals(config('agaz.gate.user'), $data['user']);
        $okPass = password_verify($data['password'], config('agaz.gate.password_hash'));

        if (! ($okUser && $okPass)) {
            RateLimiter::hit($key, 300);

            return back()->withErrors(['user' => 'Kullanıcı adı veya şifre hatalı.'])->onlyInput('user');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('staging_ok', true);

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('gate.form');
    }
}
