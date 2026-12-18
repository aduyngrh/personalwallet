@props(['wallets', 'categories'])

<template x-teleport="body">
    <div x-cloak x-show="showModal" x-transition.opacity @keydown.escape.window="showModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-3 sm:p-6"
        role="dialog" aria-modal="true" aria-labelledby="add-transaction-title">
        <div x-show="showModal" x-transition @click.outside="showModal = false"
            class="flex max-h-[calc(100dvh-1.5rem)] w-full max-w-lg sm:max-h-[calc(100dvh-3rem)] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-950/25">
            <header class="shrink-0 border-b border-emerald-100 bg-emerald-50 px-4 py-4 text-slate-900 sm:px-6">
                <div class="relative flex items-start justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 sm:h-12 sm:w-12 sm:rounded-2xl">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="3" />
                                <path d="M3 10h18m-5 4h2" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700 sm:text-xs sm:tracking-[0.16em]">Pencatatan keuangan</p>
                            <h3 id="add-transaction-title" class="mt-0.5 text-lg font-bold tracking-tight sm:text-xl">Tambah transaksi baru</h3>
                            <p class="mt-0.5 text-xs text-slate-600 sm:mt-1 sm:text-sm">Catat pemasukan atau pengeluaranmu.</p>
                        </div>
                    </div>
                    <button type="button" @click="showModal = false"
                        class="shrink-0 rounded-xl p-2 text-slate-600 transition hover:bg-emerald-100 hover:text-slate-900"
                        aria-label="Tutup modal">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </header>

            <form action="{{ route('transactions.store') }}" method="POST" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6">
                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="grid gap-4">
                        <div class="space-y-4">
                            <fieldset>
                                <legend class="mb-2 block text-sm font-semibold text-slate-700">Jenis transaksi</legend>
                                <input type="hidden" name="type" x-model="transactionType">
                                <div class="grid grid-cols-2 gap-2 rounded-2xl bg-slate-100 p-1.5">
                                    <button type="button" @click="transactionType = 'expense'; categoryId = ''"
                                        :aria-pressed="transactionType === 'expense'"
                                        :class="transactionType === 'expense' ? 'bg-white text-rose-600 shadow-sm ring-1 ring-slate-200/70' : 'text-slate-500 hover:text-slate-700'"
                                        class="flex items-center justify-center gap-2 rounded-xl px-2 py-3 text-sm font-semibold transition sm:px-3">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600">−</span>
                                        Pengeluaran
                                    </button>
                                    <button type="button" @click="transactionType = 'income'; categoryId = ''"
                                        :aria-pressed="transactionType === 'income'"
                                        :class="transactionType === 'income' ? 'bg-white text-emerald-700 shadow-sm ring-1 ring-slate-200/70' : 'text-slate-500 hover:text-slate-700'"
                                        class="flex items-center justify-center gap-2 rounded-xl px-2 py-3 text-sm font-semibold transition sm:px-3">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">+</span>
                                        Pemasukan
                                    </button>
                                </div>
                            </fieldset>

                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-3">
                                <label for="transaction-amount" class="block text-sm font-semibold text-slate-700">Nominal transaksi</label>
                                <div class="mt-2 flex items-center gap-3 rounded-xl border border-emerald-100 bg-white px-4 focus-within:border-emerald-400 focus-within:ring-4 focus-within:ring-emerald-500/10">
                                    <span class="text-base font-bold text-emerald-700">Rp</span>
                                    <input id="transaction-amount" type="number" name="amount" inputmode="decimal" min="0.01" step="0.01"
                                        value="{{ old('amount') }}" placeholder="0" required
                                        class="min-w-0 w-full border-0 bg-transparent py-3 text-2xl font-bold tracking-tight text-slate-800 placeholder:text-slate-300 focus:outline-none focus:ring-0">
                                </div>
                                <p class="mt-2 text-xs text-slate-500">Masukkan nominal dalam Rupiah.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="transaction-wallet" class="mb-1.5 block text-sm font-semibold text-slate-700">Dompet / rekening</label>
                                <select id="transaction-wallet" name="wallet_id" required class="ui-input">
                                    @foreach ($wallets as $wallet)
                                        <option value="{{ $wallet->id }}" @selected(old('wallet_id') == $wallet->id)>
                                            {{ $wallet->name }} · Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="transaction-category" class="mb-1.5 block text-sm font-semibold text-slate-700">Kategori</label>
                                <select id="transaction-category" name="category_id" x-model="categoryId" required class="ui-input">
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" x-bind:disabled="transactionType !== '{{ $category->type }}'">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="transaction-date" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal transaksi</label>
                                <input id="transaction-date" type="date" name="transaction_date"
                                    value="{{ old('transaction_date', today()->toDateString()) }}" required class="ui-input">
                            </div>
                            <div>
                                <label for="transaction-description" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                    Keterangan <span class="font-normal text-slate-400">(opsional)</span>
                                </label>
                                <input id="transaction-description" type="text" name="description" value="{{ old('description') }}"
                                    maxlength="1000" placeholder="Contoh: Makan siang" class="ui-input">
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="grid shrink-0 grid-cols-[auto_1fr] gap-2 border-t border-slate-100 bg-slate-50 px-4 py-3 sm:flex sm:justify-end sm:px-6">
                    <button type="button" @click="showModal = false" class="ui-button-secondary sm:min-w-32">Batal</button>
                    <button type="submit" class="ui-button-primary sm:min-w-44">Simpan transaksi</button>
                </footer>
            </form>
        </div>
    </div>
</template>
