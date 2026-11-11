@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ showCategoryModal: false }">

    <!-- HEADER & TOMBOL TAMBAH -->
    <div class="ui-card flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
        <div>
            <h2 class="font-bold text-gray-800 text-lg">Kelola Kategori Transaksi</h2>
            <p class="text-xs text-gray-400">Atur kategori pemasukan dan pengeluaran agar laporan lebih terstruktur</p>
        </div>
        <button @click="showCategoryModal = true" class="ui-button-primary">
            <span>+</span> <span>Tambah Kategori</span>
        </button>
    </div>

    <!-- GRID DAFTAR KATEGORI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @forelse($categories as $cat)
            <div class="ui-card flex flex-col justify-between space-y-4 p-6 hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 rounded-xl {{ $cat->type == 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center font-bold text-lg">
                        {{ $cat->type == 'income' ? '📥' : '🏷️' }}
                    </div>
                    <span class="text-xs {{ $cat->type == 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} px-2.5 py-1 rounded-lg font-semibold uppercase tracking-wider">
                        {{ $cat->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </span>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">{{ $cat->name }}</h3>
                </div>
            </div>
        @empty
            <div class="ui-card col-span-1 p-8 text-center text-sm text-gray-400 md:col-span-3">
                Belum ada kategori yang terdaftar.
            </div>
        @endforelse
    </div>

    <!-- MODAL TAMBAH KATEGORI -->
    <div x-cloak x-show="showCategoryModal" x-transition.opacity style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div @click.outside="showCategoryModal = false" class="ui-card w-full max-w-md space-y-4 p-6 shadow-2xl">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="font-bold text-gray-800 text-lg">Tambah Kategori Baru</h3>
                <button @click="showCategoryModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
            </div>
            
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kategori</label>
                    <input type="text" name="name" placeholder="Contoh: Investasi Saham, Netflix" required class="ui-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kategori</label>
                    <select name="type" class="ui-input">
                        <option value="expense">Pengeluaran (Expense)</option>
                        <option value="income">Pemasukan (Income)</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showCategoryModal = false" class="ui-button-secondary flex-1">Batal</button>
                    <button type="submit" class="ui-button-primary flex-1">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection