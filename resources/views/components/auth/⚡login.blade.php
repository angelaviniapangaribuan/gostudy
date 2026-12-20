<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login(): mixed
    {
        $this->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($this->email).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.']);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'Email atau password tidak sesuai.']);
        }

        RateLimiter::clear($key);
        request()->session()->regenerate();

        return $this->redirectIntended(auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard'), navigate: true);
    }
};
?>

<div style="min-height:100vh;background:#E6E9D8;display:grid;place-items:center;padding:24px;font-family:Arial,sans-serif;color:#17211F">
    <main style="width:min(440px,100%);background:white;padding:40px;border-radius:20px;box-shadow:0 18px 50px #17211F14">
        <a href="/" aria-label="GoStudy beranda" style="display:inline-flex;align-items:center;gap:10px;font-size:14px;color:#239ECA;text-decoration:none;font-weight:700"><img src="{{ asset('images/logo-gostudy.jpg') }}" alt="Logo GoStudy" style="width:40px;height:40px;border-radius:10px;object-fit:cover">GoStudy</a>
        <h1 style="margin:18px 0 8px;font-size:30px">Selamat datang kembali</h1>
        <p style="color:#53605c;margin:0 0 28px">Masuk untuk melanjutkan perjalanan belajarmu.</p>
        <form wire:submit="login" style="display:grid;gap:18px">
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Email
                <input wire:model="email" type="email" autocomplete="email" required placeholder="nama@email.com" style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
                @error('email') <span style="color:#d92d20;font-weight:400">{{ $message }}</span> @enderror
            </label>
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Password
                <input wire:model="password" type="password" autocomplete="current-password" required style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
                @error('password') <span style="color:#d92d20;font-weight:400">{{ $message }}</span> @enderror
            </label>
            <label style="display:flex;gap:9px;align-items:center;font-size:14px;color:#53605c"><input wire:model="remember" type="checkbox"> Ingat saya</label>
            <button type="submit" wire:loading.attr="disabled" style="padding:14px;border:0;border-radius:10px;background:#03695E;color:white;font-size:15px;font-weight:700;cursor:pointer">Masuk</button>
        </form>
        <p style="margin:24px 0 0;text-align:center;color:#53605c;font-size:14px">Belum punya akun? <a href="{{ route('register') }}" style="color:#239ECA;font-weight:700">Daftar</a></p>
    </main>
</div>
