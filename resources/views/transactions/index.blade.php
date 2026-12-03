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
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm" role="dialog"
            aria-modal="true" aria-labelledby="add-transaction-title">
            <div x-show="showModal" x-transition @click.outside="showModal = false"
                class="ui-card max-h-[90vh] w-full max-w-lg overflow-y-auto p-6 shadow-2xl sm:p-7">
                <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Catat keuangan</p>
                        <h3 id="add-transaction-title" class="mt-1 text-xl font-bold text-gray-800">Tambah transaksi baru</h3>
                        <p class="mt-1 text-xs text-gray-400">Saldo dompet akan disesuaikan otomatis.</p>
                    </div>
                    <button type="button" @click="showModal = false" class="rounded-xl p-2 text-2xl leading-none text-gray-400 hover:bg-gray-100 hover:text-gray-700" aria-label="Tutup modal">&times;</button>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="transaction-type" class="block text-xs font-semibold text-gray-600">Jenis transaksi</label>
                        <select id="transaction-type" name="type" x-model="transactionType" @change="categoryId = ''" required class="ui-input mt-1">
                            <option value="expense">Pengeluaran</option>
                            <option value="income">Pemasukan</option>
                        </select>
                    </div>
                    <div>
                        <label for="transaction-amount" class="block text-xs font-semibold text-gray-600">Nominal (Rp)</label>
                        <input id="transaction-amount" type="number" name="amount" min="1" step="0.01" value="{{ old('amount') }}" placeholder="50.000" required class="ui-input mt-1">
                    </div>
                    <div>
                        <label for="transaction-wallet" class="block text-xs font-semibold text-gray-600">Dompet / rekening</label>
                        <select id="transaction-wallet" name="wallet_id" required class="ui-input mt-1">
                            @foreach ($wallets as $wallet)
                                <option value="{{ $wallet->id }}" @selected(old('wallet_id') == $wallet->id)>{{ $wallet->name }} · Rp {{ number_format($wallet->balance, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="transaction-category" class="block text-xs font-semibold text-gray-600">Kategori</label>
                        <select id="transaction-category" name="category_id" x-model="categoryId" required class="ui-input mt-1">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" x-bind:disabled="transactionType !== '{{ $category->type }}'">{{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="transaction-description" class="block text-xs font-semibold text-gray-600">Keterangan <span class="font-normal text-gray-400">(opsional)</span></label>
                        <input id="transaction-description" type="text" name="description" value="{{ old('description') }}" maxlength="1000" placeholder="Contoh: Makan siang" class="ui-input mt-1">
                    </div>
                    <div class="flex gap-3 border-t border-gray-100 pt-5">
                        <button type="button" @click="showModal = false" class="ui-button-secondary flex-1">Batal</button>
                        <button type="submit" class="ui-button-primary flex-1">Simpan transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
