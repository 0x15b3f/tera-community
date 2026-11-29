<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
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

        if (! Auth::attempt($credentials, $this->remember)) {
            $this->addError('email', 'الإيميل أو الباسورد غلط.');

            return null;
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();
            $this->addError('email', 'الحساب ده مش حساب أدمن.');

            return null;
        }

        session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function render()
    {
        return view('livewire.admin.login')->layout('components.layouts.admin', ['title' => 'دخول الأدمن']);
    }
}
