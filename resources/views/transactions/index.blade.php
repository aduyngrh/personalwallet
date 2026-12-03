@extends('layouts.app')

@section('content')
    <div x-data="{ showModal: @js(request()->boolean('add') || $errors->any()), transactionType: @js(old('type', 'expense')), categoryId: @js(old('category_id', '')) }" class="space-y-6">
        <section class="ui-card bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="font-bold text-gray-800 text-lg">Riwayat Transaksi</h2>
                    <p class="text-xs text-gray-400">Cari dan kelola transaksi pemasukan serta pengeluaran.</p>
                </div>
                <button type="button" @click="showModal = true" class="ui-button-primary">
                    + Tambah transaksi
                </button>
            </div>
        </section>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm p-4 rounded-xl">
                Periksa kembali filter yang dipilih.
            </div>
        @endif

        <form method="GET" action="{{ route('transactions.index') }}"
            class="ui-card grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-3 p-5">
            <div>
                <label for="from" class="block text-xs font-semibold text-gray-600 mb-1">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ request('from') }}"
                    class="ui-input">
            </div>
            <div>
                <label for="to" class="block text-xs font-semibold text-gray-600 mb-1">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ request('to') }}"
                    class="ui-input">
            </div>
            <div>
                <label for="type" class="block text-xs font-semibold text-gray-600 mb-1">Jenis</label>
                <select id="type" name="type" class="ui-input">
                    <option value="">Semua jenis</option>
                    <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
                    <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
                </select>
            </div>
            <div>
                <label for="wallet_id" class="block text-xs font-semibold text-gray-600 mb-1">Dompet</label>
                <select id="wallet_id" name="wallet_id"
                    class="ui-input">
                    <option value="">Semua dompet</option>
                    @foreach ($wallets as $wallet)
                        <option value="{{ $wallet->id }}" @selected((string) request('wallet_id') === (string) $wallet->id)>
                            {{ $wallet->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category_id" class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                <select id="category_id" name="category_id"
                    class="ui-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit"
                    class="ui-button-primary flex-1">
                    Filter
                </button>
                <a href="{{ route('transactions.index') }}"
                    class="ui-button-secondary">Reset</a>
            </div>
        </form>

        <section class="ui-card overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <p class="text-sm text-gray-500">{{ $transactions->total() }} transaksi ditemukan</p>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($transactions as $transaction)
                    <article class="group p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition-colors hover:bg-slate-50/80">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-10 h-10 rounded-xl {{ $transaction->type === 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
                                {{ $transaction->type === 'income' ? '📥' : '🛒' }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-800 text-sm truncate">
                                    {{ $transaction->description ?: $transaction->category?->name ?: 'Tanpa keterangan' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $transaction->transaction_date->locale('id')->translatedFormat('d M Y') }}
                                    · {{ $transaction->wallet?->name ?? 'Dompet dihapus' }}
                                    · {{ $transaction->category?->name ?? 'Kategori dihapus' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <span
                                class="{{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }} font-bold text-sm whitespace-nowrap">
                                {{ $transaction->type === 'income' ? '+' : '-' }} Rp
                                {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('transactions.edit', $transaction->id) }}"
                                class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Edit</a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center">
                        <p class="font-medium text-gray-600">Belum ada transaksi yang cocok.</p>
                        <p class="text-xs text-gray-400 mt-1">Coba ubah filter atau catat transaksi baru dari dashboard.</p>
                    </div>
                @endforelse
            </div>
            @if ($transactions->hasPages())
                <div class="p-5 border-t border-gray-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </section>

        <div x-cloak x-show="showModal" x-transition.opacity @keydown.escape.window="showModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-2 backdrop-blur-sm sm:p-6"
            role="dialog" aria-modal="true" aria-labelledby="add-transaction-title">
            <div x-show="showModal" x-transition @click.outside="showModal = false"
                class="flex max-h-[calc(100dvh-1rem)] w-full max-w-3xl flex-col overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl shadow-slate-950/25">
                <header class="relative shrink-0 overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-500 px-4 py-4 text-white sm:px-8 sm:py-6">
                    <div class="absolute -right-8 -top-12 h-40 w-40 rounded-full bg-white/10" aria-hidden="true"></div>
                    <div class="absolute -bottom-16 right-20 h-32 w-32 rounded-full bg-white/10" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20 sm:h-12 sm:w-12 sm:rounded-2xl">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="3" />
                                    <path d="M3 10h18m-5 4h2" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-100 sm:text-xs sm:tracking-[0.16em]">Pencatatan keuangan</p>
                                <h3 id="add-transaction-title" class="mt-0.5 truncate text-lg font-bold tracking-tight sm:text-2xl">Tambah transaksi</h3>
                                <p class="mt-0.5 text-xs text-emerald-50/90 sm:mt-1 sm:text-sm">Catat pemasukan atau pengeluaranmu.</p>
                            </div>
                        </div>
                        <button type="button" @click="showModal = false"
                            class="shrink-0 rounded-xl p-2 text-white/90 transition hover:bg-white/15 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/70"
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
                    <div class="min-h-0 flex-1 overflow-y-auto px-4 py-5 sm:px-8 sm:py-6">
                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-8">
                            <div class="space-y-5">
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

                                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 sm:p-5">
                                    <label for="transaction-amount" class="block text-sm font-semibold text-slate-700">Nominal transaksi</label>
                                    <div class="mt-2 flex items-center gap-3 rounded-xl border border-emerald-100 bg-white px-4 focus-within:border-emerald-400 focus-within:ring-4 focus-within:ring-emerald-500/10">
                                        <span class="text-base font-bold text-emerald-700">Rp</span>
                                        <input id="transaction-amount" type="number" name="amount" min="1" step="0.01"
                                            value="{{ old('amount') }}" placeholder="0" required
                                            class="w-full border-0 bg-transparent py-3 text-2xl font-bold tracking-tight text-slate-800 placeholder:text-slate-300 focus:outline-none focus:ring-0">
                                    </div>
                                    <p class="mt-2 text-xs text-slate-500">Masukkan nominal dalam Rupiah.</p>
                                </div>
                            </div>

                            <div class="space-y-5">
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
                                    <label for="transaction-description" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Keterangan <span class="font-normal text-slate-400">(opsional)</span>
                                    </label>
                                    <input id="transaction-description" type="text" name="description" value="{{ old('description') }}"
                                        maxlength="1000" placeholder="Contoh: Makan siang" class="ui-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <footer class="flex shrink-0 flex-col-reverse gap-3 border-t border-slate-100 bg-white px-4 py-4 sm:flex-row sm:justify-end sm:px-8">
                        <button type="button" @click="showModal = false" class="ui-button-secondary sm:min-w-32">Batal</button>
                        <button type="submit" class="ui-button-primary sm:min-w-44">Simpan transaksi</button>
                    </footer>
                </form>
            </div>
        </div>
    </div>
@endsection
