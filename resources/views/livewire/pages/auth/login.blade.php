<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest-auth', ['title' => 'Masuk - DompetKu'])] class extends Component {
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

    <!-- Kotak Form Login -->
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
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Selamat Datang Kembali</h1>
            <p class="text-xs text-gray-400">Masuk untuk mengelola keuangan harian Anda</p>
        </div>

        <!-- Error Validasi -->
        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-600 text-xs p-3.5 rounded-2xl space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form wire:submit="login" class="space-y-4">

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Email</label>
                <input type="email" wire:model="form.email" required autofocus
                    placeholder="nama@email.com"
                    class="ui-input">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-600">Password</label>
                <input type="password" wire:model="form.password" required placeholder="••••••••"
                    class="ui-input">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer text-gray-600 select-none">
                    <input type="checkbox" wire:model="form.remember"
                        class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="font-medium">Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}"
                    class="text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">
                    Lupa password?
                </a>
            </div>

            <button type="submit"
                class="ui-button-primary w-full py-3.5">
                Masuk ke Dashboard
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center text-xs text-gray-400 border-t border-gray-100 pt-5">
            Belum punya akun keuangan?
            <a href="{{ route('register') }}"
                class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors ml-1">
                Daftar sekarang
            </a>
        </div>

    </div>
