@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="ui-card flex flex-col gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Laporan Keuangan</h2>
                <p class="text-sm text-slate-500">Pantau tren pemasukan dan pengeluaran serta kategori terbesar.</p>
            </div>
            <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-2">
                <div>
                    <label for="month" class="mb-1 block text-xs font-semibold text-slate-600">Pilih bulan</label>
                    <input id="month" type="month" name="month" value="{{ $selectedMonth->format('Y-m') }}"
                        class="ui-input">
                </div>
                <button type="submit" class="ui-button-primary">Tampilkan</button>
            </form>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan laporan {{ $selectedMonth->locale('id')->translatedFormat('F Y') }}">
            <article class="ui-card p-5 sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pemasukan bulan ini</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($incomeTotal, 0, ',', '.') }}</p>
            </article>
            <article class="ui-card p-5 sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengeluaran bulan ini</p>
                <p class="mt-2 text-2xl font-bold text-rose-600">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</p>
            </article>
            <article class="ui-card p-5 sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selisih bulan ini</p>
                <p class="mt-2 text-2xl font-bold {{ $netTotal >= 0 ? 'text-slate-800' : 'text-rose-600' }}">
                    {{ $netTotal < 0 ? '-' : '' }}Rp {{ number_format(abs($netTotal), 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-400">Pemasukan dikurangi pengeluaran</p>
            </article>
        </section>

        <section class="ui-card p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Tren enam bulan</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Berakhir pada {{ $selectedMonth->locale('id')->translatedFormat('F Y') }}. Transfer antar-dompet tidak termasuk.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs font-medium text-slate-600">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-sm bg-emerald-500" aria-hidden="true"></span>
                        Pemasukan
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-sm bg-rose-400" aria-hidden="true"></span>
                        Pengeluaran
                    </span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-6 gap-2 sm:gap-4" role="img" aria-label="Grafik batang pemasukan dan pengeluaran enam bulan terakhir">
                @foreach ($monthlyTrend as $month)
                    <div class="flex min-w-0 flex-col items-center gap-2">
                        <div class="flex h-40 w-full items-end justify-center gap-1 border-b border-slate-200 px-1 sm:gap-2">
                            <div
                                class="w-1/2 max-w-8 rounded-t-md bg-emerald-500 transition-all duration-300"
                                style="height: {{ max(2, $month['incomeHeight']) }}%"
                                title="Pemasukan {{ $month['label'] }}: Rp {{ number_format($month['income'], 0, ',', '.') }}"
                                aria-hidden="true"></div>
                            <div
                                class="w-1/2 max-w-8 rounded-t-md bg-rose-400 transition-all duration-300"
                                style="height: {{ max(2, $month['expenseHeight']) }}%"
                                title="Pengeluaran {{ $month['label'] }}: Rp {{ number_format($month['expense'], 0, ',', '.') }}"
                                aria-hidden="true"></div>
                        </div>
                        <span class="text-[11px] font-medium text-slate-500">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-4 text-center text-[11px] text-slate-400">Arahkan kursor ke batang untuk melihat nominal.</p>
        </section>

        <section class="ui-card p-5 sm:p-6">
            <div>
                <h3 class="font-bold text-slate-800">Pengeluaran per kategori</h3>
                <p class="mt-1 text-xs text-slate-500">{{ $selectedMonth->locale('id')->translatedFormat('F Y') }}</p>
            </div>

            @forelse ($categoryExpenses as $category)
                <div class="mt-5 space-y-2">
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="truncate font-medium text-slate-700">{{ $category['name'] }}</span>
                        <span class="shrink-0 text-right text-xs text-slate-500">
                            Rp {{ number_format($category['total'], 0, ',', '.') }}
                            <span class="font-semibold text-slate-700">({{ $category['percentage'] }}%)</span>
                        </span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100"
                        role="img"
                        aria-label="{{ $category['name'] }}: {{ $category['percentage'] }} persen dari total pengeluaran">
                        <div class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                            style="width: {{ $category['percentage'] }}%"></div>
                    </div>
                </div>
            @empty
                <div class="mt-5 rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-8 text-center">
                    <p class="font-medium text-slate-600">Belum ada pengeluaran pada bulan ini.</p>
                    <p class="mt-1 text-xs text-slate-400">Catat transaksi pengeluaran untuk melihat rincian kategori.</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
