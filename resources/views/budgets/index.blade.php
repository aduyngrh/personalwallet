@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="ui-card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Anggaran Bulanan</h2>
                <p class="text-xs text-gray-400">Pantau pengeluaran untuk setiap kategori pada {{ $periodLabel }}.</p>
            </div>
            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-end gap-2">
                <div>
                    <label for="month" class="block text-xs font-semibold text-gray-600 mb-1">Pilih bulan</label>
                    <input id="month" type="month" name="month" value="{{ $month }}"
                        class="ui-input">
                </div>
                <button type="submit"
                    class="ui-button-primary">
                    Tampilkan
                </button>
            </form>
        </section>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm p-4 rounded-xl">
                <p class="font-semibold">Anggaran belum tersimpan.</p>
                <p class="text-xs mt-1">{{ $errors->first() }}</p>
            </div>
        @endif

        <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="ui-card p-5 sm:p-6">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total anggaran</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">Rp {{ number_format($budgetTotal, 0, ',', '.') }}</p>
            </div>
            <div class="ui-card p-5 sm:p-6">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengeluaran bulan ini</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">
                    Rp {{ number_format($spentTotal, 0, ',', '.') }}
                </p>
            </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            @forelse ($budgetItems as $item)
                <article class="ui-card space-y-4 p-5 sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $item['category']->name }}</h3>
                            <p class="text-xs text-gray-400 mt-1">
                                Terpakai Rp {{ number_format($item['spent'], 0, ',', '.') }}
                                @if ($item['budget'])
                                    dari Rp {{ number_format((float) $item['budget']->amount, 0, ',', '.') }}
                                @else
                                    · Belum ada batas anggaran
                                @endif
                            </p>
                        </div>
                        @if ($item['budget'] && $item['remaining'] < 0)
                            <span class="bg-rose-50 text-rose-600 text-xs font-semibold px-2.5 py-1 rounded-lg">Melebihi batas</span>
                        @elseif ($item['budget'])
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-lg">
                                Sisa Rp {{ number_format($item['remaining'], 0, ',', '.') }}
                            </span>
                        @endif
                    </div>

                    @if ($item['budget'])
                        <div>
                            <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $item['percentage'] > 100 ? 'bg-rose-500' : 'bg-emerald-500' }} rounded-full"
                                    style="width: {{ min($item['percentage'], 100) }}%"></div>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-1">{{ number_format($item['percentage'], 0) }}% terpakai</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('budgets.store') }}"
                        class="flex flex-col sm:flex-row sm:items-end gap-3 border-t border-gray-100 pt-4">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="category_id" value="{{ $item['category']->id }}">
                        <div class="flex-1">
                            <label for="amount-{{ $item['category']->id }}"
                                class="block text-xs font-semibold text-gray-600 mb-1">Batas anggaran (Rp)</label>
                            <input id="amount-{{ $item['category']->id }}" type="number" name="amount" min="0.01"
                                step="0.01" required
                                value="{{ old('category_id') == $item['category']->id ? old('amount') : $item['budget']?->amount }}"
                                placeholder="Contoh: 1000000"
                                class="ui-input">
                        </div>
                        <button type="submit"
                            class="ui-button-primary">
                            {{ $item['budget'] ? 'Perbarui' : 'Atur anggaran' }}
                        </button>
                    </form>
                </article>
            @empty
                <div class="ui-card xl:col-span-2 p-10 text-center">
                    <p class="font-medium text-gray-600">Belum ada kategori pengeluaran.</p>
                    <p class="text-xs text-gray-400 mt-1">Tambahkan kategori pengeluaran terlebih dahulu untuk mengatur anggaran.</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
