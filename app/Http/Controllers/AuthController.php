<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['bail', 'required', 'string', 'max:255', 'regex:/^[^\s<>]+$/'],
            'password' => ['bail', 'required', 'string', 'max:255'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'login.regex' => 'Username atau email memiliki format yang tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Brute-force protection: max 5 attempts per minute per login + IP
        $throttleKey = Str::lower(trim($credentials['login'])) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.",
            ])->withInput($request->only('login'));
        }

        $loginValue = trim($credentials['login']);
        $fieldType = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if ($fieldType === 'email') {
            $loginValue = \App\Models\User::whereRaw('LOWER(email) = ?', [Str::lower($loginValue)])->value('email') ?? $loginValue;
        }

        if (Auth::attempt([$fieldType => $loginValue, 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Username/email atau kata sandi yang dimasukkan salah.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar sistem.');
    }
}
