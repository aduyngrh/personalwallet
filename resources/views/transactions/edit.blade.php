@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <section class="ui-card bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
            <h2 class="font-bold text-gray-800 text-lg">Edit Transaksi</h2>
            <p class="text-xs text-gray-400">Perubahan nominal, jenis, atau dompet akan menyesuaikan saldo otomatis.</p>
        </section>

        <form method="POST" action="{{ route('transactions.update', $transaction->id) }}"
            class="ui-card space-y-4 p-5 sm:p-7">
            @csrf
            @method('PUT')

            <div>
                <label for="type" class="block text-xs font-semibold text-gray-600 mb-1">Jenis transaksi</label>
                <select id="type" name="type" required
                    class="ui-input">
                    <option value="expense" @selected(old('type', $transaction->type) === 'expense')>Pengeluaran</option>
                    <option value="income" @selected(old('type', $transaction->type) === 'income')>Pemasukan</option>
                </select>
                @error('type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="amount" class="block text-xs font-semibold text-gray-600 mb-1">Nominal (Rp)</label>
                <input id="amount" type="number" name="amount" min="0.01" step="0.01" required
                    value="{{ old('amount', $transaction->amount) }}"
                    class="ui-input">
                @error('amount') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="transaction_date" class="block text-xs font-semibold text-gray-600 mb-1">Tanggal</label>
                <input id="transaction_date" type="date" name="transaction_date" required
                    value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                    class="ui-input">
                @error('transaction_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="wallet_id" class="block text-xs font-semibold text-gray-600 mb-1">Dompet</label>
                <select id="wallet_id" name="wallet_id" required
                    class="ui-input">
                    @foreach ($wallets as $wallet)
                        <option value="{{ $wallet->id }}" @selected((string) old('wallet_id', $transaction->wallet_id) === (string) $wallet->id)>
                            {{ $wallet->name }}
                        </option>
                    @endforeach
                </select>
                @error('wallet_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                <select id="category_id" name="category_id" required
                    class="ui-input">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $transaction->category_id) === (string) $category->id)>
                            {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-gray-600 mb-1">Keterangan</label>
                <textarea id="description" name="description" rows="3" maxlength="1000"
                    class="ui-input">{{ old('description', $transaction->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-2">
                <a href="{{ route('transactions.index') }}"
                    class="ui-button-secondary flex-1">
                    Batal
                </a>
                <button type="submit"
                    class="ui-button-primary flex-1">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
