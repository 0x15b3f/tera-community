<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = true;

    public function mount(): void
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            $this->redirectRoute('admin.dashboard');
        }
    }

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'اكتب الإيميل.',
            'email.email' => 'الإيميل مش صح.',
            'password.required' => 'اكتب الباسورد.',
        ]);

        // Brute force: five wrong tries per email, then a 15 minute lock. The
        // address is deliberately left out of this key so a spoofed
        // X-Forwarded-For cannot reset the counter on the admin account; the
        // wider per-address cap below still catches spraying many emails.
        $key = 'login|'.Str::lower($credentials['email']);
        $ipKey = 'login-ip|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5) || RateLimiter::tooManyAttempts($ipKey, 20)) {
            $wait = max(RateLimiter::availableIn($key), RateLimiter::availableIn($ipKey));
            $this->addError('email', 'محاولات دخول كتير. استنى '.max(1, (int) ceil($wait / 60)).' دقيقة وجرب تاني.');

            return null;
        }

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($key, 900);
            RateLimiter::hit($ipKey, 900);
            $this->addError('email', 'الإيميل أو الباسورد غلط.');

            return null;
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();
            $this->addError('email', 'الحساب ده مش حساب أدمن.');

            return null;
        }

        RateLimiter::clear($key);
        RateLimiter::clear($ipKey);
        session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function render()
    {
        return view('livewire.admin.login')->layout('components.layouts.admin', ['title' => 'دخول الأدمن']);
    }
}
