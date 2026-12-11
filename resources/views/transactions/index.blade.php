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

        <x-add-transaction-modal :wallets="$wallets" :categories="$categories" />
    </div>
@endsection
