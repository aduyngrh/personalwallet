@extends('layouts.app')

@section('content')
    <div class="space-y-6" x-data="{ showWalletModal: false, editBalanceModal: false, editBalanceUrl: '', editWalletName: '', editBalanceValue: '' }">

        <!-- HEADER & TOMBOL TAMBAH -->
        <div
            class="ui-card flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Kelola Dompet & Rekening</h2>
                <p class="text-xs text-gray-400">Atur semua sumber dana dan rekening keuangan Anda di sini</p>
            </div>
            <button @click="showWalletModal = true"
                class="ui-button-primary">
                <span>+</span> <span>Tambah Dompet</span>
            </button>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm p-4 rounded-xl">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- GRID DAFTAR DOMPET (Murni dari Database User) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($wallets as $wallet)
                <div
                    class="ui-card flex flex-col justify-between space-y-4 p-6 hover:-translate-y-1">
                    <div>
                        <div class="flex justify-between items-start">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="3" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 4h2" />
                                </svg>
                            </div>
                            <span
                                class="text-xs bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-lg font-semibold">Aktif</span>
                        </div>
                        <h3 class="font-bold text-gray-800 text-base mt-4">{{ $wallet->name }}</h3>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Saldo Terkini</p>
                        <p class="text-xl font-bold text-gray-800 mt-0.5">Rp
                            {{ number_format($wallet->balance, 0, ',', '.') }}</p>
                    </div>
                    <button type="button"
                        @click="editBalanceUrl = @js(route('wallets.balance.update', $wallet->id)); editWalletName = @js($wallet->name); editBalanceValue = @js(number_format((float) $wallet->balance, 2, '.', '')); editBalanceModal = true"
                        class="ui-button-secondary w-full">
                        Edit Saldo
                    </button>
                </div>
            @empty
                <div class="ui-card col-span-1 p-8 text-center md:col-span-3 sm:p-12">
                    <div
                        class="w-12 h-12 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                        💳</div>
                    <p class="text-gray-600 font-medium text-sm">Belum ada dompet yang terdaftar.</p>
                    <p class="text-xs text-gray-400 mt-1">Yuk, buat dompet atau rekening pertamamu lewat tombol "+ Tambah
                        Dompet" di atas!</p>
                </div>
            @endforelse
        </div>

        <!-- MODAL EDIT SALDO DOMPET -->
        <div x-cloak x-show="editBalanceModal" x-transition.opacity style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div @click.outside="editBalanceModal = false"
                class="ui-card w-full max-w-md space-y-4 p-6 shadow-2xl">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">Edit Saldo Dompet</h3>
                        <p class="text-xs text-gray-400" x-text="editWalletName"></p>
                    </div>
                    <button type="button" @click="editBalanceModal = false"
                        class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form :action="editBalanceUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="wallet-balance" class="block text-xs font-semibold text-gray-600 mb-1">Saldo saat ini (Rp)</label>
                        <input id="wallet-balance" type="number" name="balance" min="0" max="9999999999999.99"
                            step="0.01" x-model="editBalanceValue" required
                            class="ui-input">
                        <p class="text-[11px] text-gray-400 mt-1">Perubahan saldo tidak mengubah riwayat transaksi.</p>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="editBalanceModal = false"
                            class="ui-button-secondary flex-1">
                            Batal
                        </button>
                        <button type="submit"
                            class="ui-button-primary flex-1">
                            Simpan Saldo
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL FORM INPUT TAMBAH DOMPET -->
        <div x-cloak x-show="showWalletModal" x-transition.opacity style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div @click.outside="showWalletModal = false"
                class="ui-card w-full max-w-md space-y-4 p-6 shadow-2xl">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-bold text-gray-800 text-lg">Tambah Dompet Baru</h3>
                    <button @click="showWalletModal = false"
                        class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form action="{{ route('wallets.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Dompet / Bank</label>
                        <input type="text" name="name" placeholder="Contoh: SeaBank, OVO, Dompet Saku" required
                            class="ui-input">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Saldo Awal (Rp)</label>
                        <input type="number" name="balance" placeholder="Contoh: 100000" value="0" required
                            class="ui-input">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showWalletModal = false"
                            class="ui-button-secondary flex-1">Batal</button>
                        <button type="submit"
                            class="ui-button-primary flex-1">Simpan
                            Dompet</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
