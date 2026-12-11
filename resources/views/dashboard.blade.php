@extends('layouts.app')

@section('content')
    <div x-data="{ activeTab: 'monthly', showModal: @js(request()->query('add') === '1' || $errors->any()), transactionType: @js(old('type', 'expense')), categoryId: @js(old('category_id', '')) }" class="space-y-6">

        <!-- BARIS FILTER WAKTU & TOMBOL TAMBAH -->
        <div
            class="ui-card flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Ringkasan Keuangan</h2>
                <p class="text-xs text-gray-400">Pilih periode rekap data keuangan Anda</p>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                <!-- Tombol Filter (Interaktif pakai Alpine.js bawaan Laravel) -->
                <div class="flex bg-gray-100 p-1 rounded-xl text-sm font-medium">
                    <a href="{{ route('dashboard', ['filter' => 'daily']) }}"
                        class="px-4 py-2 rounded-lg transition-all {{ ($filter ?? 'monthly') === 'daily' ? 'bg-white text-emerald-600 shadow-sm font-bold' : 'text-gray-500 hover:text-gray-800' }}">
                        Harian
                    </a>
                    <a href="{{ route('dashboard', ['filter' => 'weekly']) }}"
                        class="px-4 py-2 rounded-lg transition-all {{ ($filter ?? 'monthly') === 'weekly' ? 'bg-white text-emerald-600 shadow-sm font-bold' : 'text-gray-500 hover:text-gray-800' }}">
                        Mingguan
                    </a>
                    <a href="{{ route('dashboard', ['filter' => 'monthly']) }}"
                        class="px-4 py-2 rounded-lg transition-all {{ ($filter ?? 'monthly') === 'monthly' ? 'bg-white text-emerald-600 shadow-sm font-bold' : 'text-gray-500 hover:text-gray-800' }}">
                        Bulanan
                    </a>
                </div>
                <!-- Tombol Trigger Modal -->
                <button @click="showModal = true"
                    class="ui-button-primary">
                    <span>+</span> <span class="hidden sm:inline">Tambah</span>
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- KARTU RINGKASAN (Grid: 1 kolom di HP, 3 kolom di Desktop) -->
        <!-- KARTU RINGKASAN KEUANGAN (DINAMIS DARI DATABASE) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- 1. Total Saldo Keseluruhan -->
            <div class="ui-card group flex items-center justify-between p-5 sm:p-6 hover:-translate-y-0.5">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Saldo</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                        Rp {{ number_format($totalBalance ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Akumulasi seluruh dompet</p>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl transition-transform group-hover:scale-105">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 4h2" />
                    </svg>
                </div>
            </div>

            <!-- 2. Pemasukan Sesuai Filter -->
            <div class="ui-card group flex items-center justify-between p-5 sm:p-6 hover:-translate-y-0.5">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pemasukan Periode Ini</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-1">
                        + Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-emerald-500 mt-1">Berdasarkan filter aktif</p>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl transition-transform group-hover:scale-105">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3" />
                    </svg>
                </div>
            </div>

            <!-- 3. Pengeluaran Sesuai Filter -->
            <div class="ui-card group flex items-center justify-between p-5 sm:p-6 hover:-translate-y-0.5">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengeluaran Periode Ini</p>
                    <h3 class="text-2xl font-bold text-rose-600 mt-1">
                        - Rp {{ number_format($totalExpense ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-rose-500 mt-1">Berdasarkan filter aktif</p>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xl transition-transform group-hover:scale-105">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l-4-4m4 4l4-4M5 7V4h14v3" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- TABEL TRANSAKSI TERBARU -->
        <div class="ui-card overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Riwayat Transaksi</h3>
                    <p class="text-xs text-gray-400">Daftar transaksi berdasarkan filter periode yang dipilih</p>
                </div>
                <a href="{{ route('transactions.index') }}"
                    class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Lihat semua</a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($transactions as $trx)
                    <div class="p-4 sm:px-6 flex justify-between items-center hover:bg-gray-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl {{ $trx->type == 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center font-bold text-lg shrink-0">
                                {{ $trx->type == 'income' ? '📥' : '🛒' }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">
                                    {{ $trx->description ?: $trx->category->name ?? 'Tanpa Keterangan' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }} •
                                    <span
                                        class="font-medium text-gray-600">{{ $trx->wallet->name ?? 'Dompet Dihapus' }}</span>
                                    ({{ $trx->category->name ?? 'Kategori Dihapus' }})
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <span
                                    class="{{ $trx->type == 'income' ? 'text-emerald-600' : 'text-rose-600' }} font-bold text-sm block">
                                    {{ $trx->type == 'income' ? '+' : '-' }} Rp
                                    {{ number_format($trx->amount, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-medium">
                                    {{ $trx->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </div>

                            <a href="{{ route('transactions.edit', $trx->id) }}"
                                class="text-gray-400 hover:text-emerald-600 p-2 rounded-lg transition-colors"
                                title="Edit Transaksi" aria-label="Edit transaksi">
                                ✏️
                            </a>
                            <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Saldo dompet akan disesuaikan kembali.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-gray-300 hover:text-rose-600 p-2 rounded-lg transition-colors"
                                    title="Hapus Transaksi" aria-label="Hapus transaksi">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div
                            class="w-12 h-12 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                            📂</div>
                        <p class="text-gray-600 font-medium text-sm">Belum ada transaksi pada periode ini.</p>
                        <p class="text-xs text-gray-400 mt-1">Yuk, catat transaksi pertamamu lewat tombol "+ Tambah" di
                            atas!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <x-add-transaction-modal :wallets="$wallets" :categories="$categories" />

    </div>
@endsection
