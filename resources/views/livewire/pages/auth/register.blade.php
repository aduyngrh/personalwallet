<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest-auth', ['title' => 'Daftar Akun - DompetKu'])] class extends Component {
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

    <div
        class="ui-card animate-page-enter w-full max-w-md space-y-6 border-white/80 bg-white/90 p-7 shadow-xl shadow-slate-900/5 backdrop-blur-xl sm:p-9">

        <!-- Header Branding -->
        <div class="text-center space-y-2">
            <div
                class="mb-1 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 shadow-sm">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 4h2" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Buat Akun Baru</h1>
            <p class="text-xs text-gray-400">Mulai catat dan atur keuanganmu dengan lebih rapi</p>
        </div>

        <!-- Error Validasi -->
        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-600 text-xs p-3.5 rounded-2xl space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form Register -->
        <form wire:submit="register" class="space-y-4">

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Nama Lengkap</label>
                <input type="text" wire:model="name" required autofocus autocomplete="name"
                    placeholder="Nama Anda"
                    class="ui-input">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Email</label>
                <input type="email" wire:model="email" required autocomplete="username"
                    placeholder="nama@email.com"
                    class="ui-input">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Password</label>
                <input type="password" wire:model="password" required autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="ui-input">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Konfirmasi Password</label>
                <input type="password" wire:model="password_confirmation" required autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="ui-input">
            </div>

            <button type="submit"
                class="ui-button-primary mt-2 w-full py-3.5">
                Daftar & Masuk
            </button>
        </form>

        <!-- Footer / Tautan ke Login -->
        <div class="text-center text-xs text-gray-400 border-t border-gray-100 pt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}"
                class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors ml-1">
                Masuk di sini
            </a>
        </div>

    </div>
