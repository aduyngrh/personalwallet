@props(['closeOnClick' => false])

@php
    $items = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z'],
        ['route' => 'transactions.index', 'label' => 'Transaksi', 'active' => 'transactions.*', 'icon' => 'M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01'],
        ['route' => 'reports.index', 'label' => 'Laporan', 'active' => 'reports.*', 'icon' => 'M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9'],
        ['route' => 'budgets.index', 'label' => 'Anggaran Bulanan', 'active' => 'budgets.*', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['route' => 'wallets.index', 'label' => 'Dompet & Rekening', 'active' => 'wallets.*', 'icon' => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm0 3h18m-5 4h2'],
        ['route' => 'categories.index', 'label' => 'Kategori', 'active' => 'categories.*', 'icon' => 'M7 7h.01M7 3h5l9 9-8 8-9-9V6a3 3 0 013-3z'],
        ['route' => 'profile', 'label' => 'Profil', 'active' => 'profile', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0'],
    ];
@endphp

<nav class="space-y-1.5" aria-label="Navigasi utama">
    @foreach ($items as $item)
        @php
            $active = request()->routeIs($item['active'] ?? $item['route']);
        @endphp
        <a href="{{ route($item['route']) }}"
            @if ($active) aria-current="page" @endif
            @if ($closeOnClick) @click="sidebarOpen = false" @endif
            @class([
                'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium transition-all duration-200',
                'bg-emerald-500/15 text-emerald-300 shadow-inner shadow-emerald-950/10' => $active,
                'text-slate-400 hover:bg-white/5 hover:text-white' => !$active,
            ])>
            <span @class([
                'flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-colors',
                'bg-emerald-400/15 text-emerald-300' => $active,
                'bg-white/5 text-slate-400 group-hover:bg-white/10 group-hover:text-emerald-300' => !$active,
            ])>
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="{{ $item['icon'] }}" />
                </svg>
            </span>
            <span>{{ $item['label'] }}</span>
            @if ($active)
                <span class="ml-auto h-1.5 w-1.5 rounded-full bg-emerald-300" aria-hidden="true"></span>
            @endif
        </a>
    @endforeach
</nav>
