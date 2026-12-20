<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): mixed
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        request()->session()->regenerate();

        return $this->redirect(route('dashboard'), navigate: true);
    }
};
?>

<div style="min-height:100vh;background:#E6E9D8;display:grid;place-items:center;padding:24px;font-family:Arial,sans-serif;color:#17211F">
    <main style="width:min(480px,100%);background:white;padding:40px;border-radius:20px;box-shadow:0 18px 50px #17211F14">
        <a href="/" aria-label="GoStudy beranda" style="display:inline-flex;align-items:center;gap:10px;font-size:14px;color:#239ECA;text-decoration:none;font-weight:700"><img src="{{ asset('images/logo-gostudy.jpg') }}" alt="Logo GoStudy" style="width:40px;height:40px;border-radius:10px;object-fit:cover">GoStudy</a>
        <h1 style="margin:18px 0 8px;font-size:30px">Buat akun GoStudy</h1>
        <p style="color:#53605c;margin:0 0 28px">Daftar dan temukan ruang belajar yang cocok untukmu.</p>
        <form wire:submit="register" style="display:grid;gap:16px">
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Nama lengkap
                <input wire:model="name" type="text" autocomplete="name" required maxlength="100" style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
                @error('name') <span style="color:#d92d20;font-weight:400">{{ $message }}</span> @enderror
            </label>
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Email
                <input wire:model="email" type="email" autocomplete="email" required style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
                @error('email') <span style="color:#d92d20;font-weight:400">{{ $message }}</span> @enderror
            </label>
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Password
                <input wire:model="password" type="password" autocomplete="new-password" required minlength="8" style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
                @error('password') <span style="color:#d92d20;font-weight:400">{{ $message }}</span> @enderror
            </label>
            <label style="display:grid;gap:8px;font-size:14px;font-weight:600">Konfirmasi password
                <input wire:model="password_confirmation" type="password" autocomplete="new-password" required minlength="8" style="padding:13px 14px;border:1px solid #d3d9c6;border-radius:10px;font-size:15px">
            </label>
            <button type="submit" wire:loading.attr="disabled" style="padding:14px;border:0;border-radius:10px;background:#03695E;color:white;font-size:15px;font-weight:700;cursor:pointer">Daftar</button>
        </form>
        <p style="margin:24px 0 0;text-align:center;color:#53605c;font-size:14px">Sudah punya akun? <a href="{{ route('login') }}" style="color:#239ECA;font-weight:700">Masuk</a></p>
    </main>
</div>
