<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim($__env->yieldContent('title', 'DompetKu')) }} · DompetKu</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body x-data="{ sidebarOpen: false, desktopSidebarOpen: true }" @keydown.escape.window="sidebarOpen = false">
    @php
        $pageTitle = match (true) {
            request()->routeIs('dashboard') => 'Dashboard',
            request()->routeIs('transactions.*') => 'Transaksi',
            request()->routeIs('reports.*') => 'Laporan',
            request()->routeIs('budgets.*') => 'Anggaran Bulanan',
            request()->routeIs('wallets.*') => 'Dompet & Rekening',
            request()->routeIs('categories.*') => 'Kategori',
            request()->routeIs('profile') => 'Profil',
            default => 'DompetKu',
        };
    @endphp

    @if (session('success') || in_array(session('status'), ['profile-updated', 'password-updated'], true))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            role="status"
            aria-live="polite"
            class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 z-[60] sm:w-full sm:max-w-sm">
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-white p-4 shadow-xl shadow-gray-900/10">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600"
                    aria-hidden="true">✓</span>
                <p class="flex-1 pt-1 text-sm font-medium text-gray-800">
                    {{ session('success') ?? 'Perubahan berhasil disimpan.' }}
                </p>
                <button type="button" @click="show = false"
                    class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700"
                    aria-label="Tutup notifikasi">
                    &times;
                </button>
            </div>
        </div>
    @endif

    <div class="min-h-screen lg:flex">
        <aside
            x-show="desktopSidebarOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col overflow-hidden border-r border-slate-800 bg-slate-950 text-white lg:flex">
            <div class="flex shrink-0 items-center justify-between gap-3 border-b border-white/5 px-6 py-6">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-400 text-slate-950 shadow-lg shadow-emerald-950/30">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="3" />
                            <path d="M3 10h18m-5 4h2" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-lg font-bold tracking-tight">Dompet<span class="text-emerald-400">Ku</span></span>
                        <span class="block truncate text-[11px] font-medium tracking-wide text-slate-500">KEUANGAN LEBIH TERATUR</span>
                    </span>
                </a>
                <button type="button" @click="desktopSidebarOpen = false"
                    class="shrink-0 rounded-xl p-2 text-slate-400 transition-colors hover:bg-white/10 hover:text-white"
                    aria-label="Tutup menu"
                    title="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div class="sidebar-scroll flex min-h-0 flex-1 flex-col overflow-y-auto overflow-x-hidden overscroll-contain">
                <div class="shrink-0 px-5 pt-5">
                    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Menu utama</p>
                    <x-sidebar-nav />
                </div>

                <div class="mt-auto shrink-0 p-5">
                    <div class="mb-4 rounded-2xl border border-white/5 bg-white/[0.03] p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-400/15 text-sm font-bold text-emerald-300">
                                {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'U', 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                                <p class="truncate text-xs text-slate-500">Akun DompetKu</p>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="group flex w-full items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-slate-400 transition-colors hover:bg-rose-500/10 hover:text-rose-300">
                            <svg class="h-5 w-5 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 17l5-5-5-5m5 5H3" />
                                <path d="M12 3h6a2 2 0 012 2v14a2 2 0 01-2 2h-6" />
                            </svg>
                            Keluar dari akun
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div
            x-cloak
            x-show="sidebarOpen"
            class="fixed inset-0 z-50 lg:hidden"
            role="dialog"
            aria-modal="true"
            aria-label="Menu navigasi">
            <div x-show="sidebarOpen" x-transition.opacity class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"
                @click="sidebarOpen = false"></div>
            <aside
                x-show="sidebarOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="absolute inset-y-0 left-0 flex w-[min(20rem,85vw)] flex-col overflow-hidden bg-slate-950 text-white shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-white/5 px-5 py-5">
                    <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3" @click="sidebarOpen = false">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-400 text-slate-950">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="3" />
                                <path d="M3 10h18m-5 4h2" />
                            </svg>
                        </span>
                        <span class="truncate text-lg font-bold">Dompet<span class="text-emerald-400">Ku</span></span>
                    </a>
                    <button type="button" @click="sidebarOpen = false"
                        class="shrink-0 rounded-xl p-2 text-slate-400 hover:bg-white/10 hover:text-white"
                        aria-label="Tutup menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
                <div class="sidebar-scroll flex min-h-0 flex-1 flex-col overflow-y-auto overflow-x-hidden overscroll-contain">
                    <div class="shrink-0 px-5 pt-5">
                        <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Menu utama</p>
                        <x-sidebar-nav :close-on-click="true" />
                    </div>
                    <div class="mt-auto shrink-0 p-5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-slate-400 hover:bg-rose-500/10 hover:text-rose-300">
                                Keluar dari akun
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>

        <div class="min-w-0 flex-1 transition-[padding] duration-300 ease-out lg:pl-72"
            :class="{ 'lg:pl-72': desktopSidebarOpen, 'lg:pl-0': !desktopSidebarOpen }">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
                <div class="flex h-[4.5rem] items-center justify-between gap-4 px-4 sm:px-7 lg:px-9">
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button"
                            @click="window.innerWidth >= 1024 ? desktopSidebarOpen = true : sidebarOpen = true"
                            :class="{ 'lg:hidden': desktopSidebarOpen, 'lg:inline-flex': !desktopSidebarOpen }"
                            class="rounded-xl border border-slate-200 bg-white p-2.5 text-slate-600 shadow-sm hover:border-emerald-200 hover:text-emerald-700 lg:hidden"
                            aria-label="Buka menu navigasi"
                            title="Buka menu navigasi">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">DompetKu</p>
                            <h1 class="truncate text-base font-bold text-slate-800 sm:text-lg">{{ $pageTitle }}</h1>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <span class="hidden text-right sm:block">
                            <span class="block text-xs text-slate-400">Selamat datang,</span>
                            <span class="block max-w-40 truncate text-sm font-semibold text-slate-700">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-sm font-bold text-emerald-700 ring-1 ring-emerald-100">
                            {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1600px] p-4 sm:p-6 lg:p-8">
                <div class="animate-page-enter">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>

</html>
