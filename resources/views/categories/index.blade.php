@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data>

    <!-- HEADER & TOMBOL TAMBAH -->
    <div class="ui-card flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white to-emerald-50/40 p-5 sm:p-6">
        <div>
            <h2 class="font-bold text-gray-800 text-lg">Kelola Kategori Transaksi</h2>
            <p class="text-xs text-gray-400">Atur kategori pemasukan dan pengeluaran agar laporan lebih terstruktur</p>
        </div>
        <button type="button" @click="$refs.addCategory.showModal()" aria-haspopup="dialog" aria-controls="add-category" class="ui-button-primary">
            <span>+</span> <span>Tambah Kategori</span>
        </button>
    </div>

    @error('category', 'categoryDelete')
        <p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ $message }}</p>
    @enderror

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
                @php($editingCategory = $errors->categoryUpdate->any() && (string) old('editing_category') === (string) $cat->id)
                <div x-data="{ showError: @js($editingCategory) }" class="space-y-3">
                    <h3 class="break-words text-base font-bold text-gray-800">{{ $cat->name }}</h3>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="$refs.dialog.showModal()" aria-haspopup="dialog"
                            aria-controls="edit-category-{{ $cat->id }}" class="ui-button-secondary">Edit</button>
                        <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                            onsubmit="return confirm('Hapus kategori ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ui-button-secondary border-rose-200 text-rose-700 hover:bg-rose-50 hover:text-rose-800">Hapus</button>
                        </form>
                    </div>

                    <dialog id="edit-category-{{ $cat->id }}" x-ref="dialog"
                        x-init="if (showError) $nextTick(() => $el.showModal())"
                        @click.self="$el.close()"
                        @close="$refs.name.value = @js($cat->name); $refs.type.value = @js($cat->type); showError = false"
                        aria-labelledby="edit-category-title-{{ $cat->id }}"
                        class="m-auto w-[calc(100%-2rem)] max-w-md overflow-auto rounded-2xl bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/50">
                        <form method="POST" action="{{ route('categories.update', $cat) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="editing_category" value="{{ $cat->id }}">

                            <header class="flex items-start justify-between gap-4 border-b border-emerald-100 bg-emerald-50 px-5 py-4 sm:px-6">
                                <div>
                                    <p class="text-xs font-semibold text-emerald-700">{{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</p>
                                    <h3 id="edit-category-title-{{ $cat->id }}" class="text-lg font-bold text-slate-900">Edit kategori</h3>
                                </div>
                                <button type="button" @click="$refs.dialog.close()" aria-label="Tutup modal"
                                    class="ui-button-secondary h-10 w-10 shrink-0 !p-0 text-lg">&times;</button>
                            </header>

                            <div class="px-5 py-5 sm:px-6">
                                <label for="category-name-{{ $cat->id }}" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama kategori</label>
                                <input id="category-name-{{ $cat->id }}" x-ref="name" type="text" name="name"
                                    value="{{ $editingCategory ? old('name') : $cat->name }}" required maxlength="255" autofocus class="ui-input"
                                    :aria-invalid="showError && @js($errors->categoryUpdate->has('name'))">
                                @if ($editingCategory && $errors->categoryUpdate->has('name'))
                                    <p x-show="showError" role="alert" class="mt-2 text-sm text-rose-700">{{ $errors->categoryUpdate->first('name') }}</p>
                                @endif
                            </div>

                            <div class="px-5 pb-5 sm:px-6">
                                @php($typeLocked = $cat->transactions_exists || $cat->budgets_exists)
                                @php($editType = $editingCategory && ! $typeLocked ? old('type', $cat->type) : $cat->type)
                                <label for="category-type-{{ $cat->id }}" class="mb-1.5 block text-sm font-semibold text-slate-700">Jenis kategori</label>
                                <select id="category-type-{{ $cat->id }}" x-ref="type" name="type" required
                                    @disabled($typeLocked) class="ui-input disabled:opacity-70">
                                    <option value="expense" @selected($editType === 'expense')>Pengeluaran</option>
                                    <option value="income" @selected($editType === 'income')>Pemasukan</option>
                                </select>
                                @if ($typeLocked)
                                    <p class="mt-2 text-xs text-slate-600">Jenis dikunci karena kategori sudah dipakai dalam transaksi atau anggaran.</p>
                                @endif
                                @if ($editingCategory && $errors->categoryUpdate->has('type'))
                                    <p x-show="showError" role="alert" class="mt-2 text-sm text-rose-700">{{ $errors->categoryUpdate->first('type') }}</p>
                                @endif
                            </div>

                            <footer class="grid grid-cols-[auto_1fr] gap-2 border-t border-slate-100 bg-slate-50 px-5 py-3 sm:flex sm:justify-end sm:px-6">
                                <button type="button" @click="$refs.dialog.close()" class="ui-button-secondary">Batal</button>
                                <button type="submit" class="ui-button-primary">Simpan perubahan</button>
                            </footer>
                        </form>
                    </dialog>
                </div>
            </div>
        @empty
            <div class="ui-card col-span-1 p-8 text-center text-sm text-gray-400 md:col-span-3">
                Belum ada kategori yang terdaftar.
            </div>
        @endforelse
    </div>

    <dialog id="add-category" x-ref="addCategory" @click.self="$el.close()"
        @if ($errors->hasAny(['name', 'type'])) x-init="$nextTick(() => $el.showModal())" @endif
        aria-labelledby="add-category-title" aria-describedby="add-category-description"
        class="m-auto w-[calc(100%-2rem)] max-w-md overflow-auto rounded-2xl bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/50">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <header class="flex items-start gap-3 border-b border-emerald-100 bg-gradient-to-br from-emerald-50 to-teal-50 px-5 py-5 sm:px-6">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 13l-7 7a2 2 0 0 1-3 0l-7-7V4h9l8 6a2 2 0 0 1 0 3Z" />
                        <path d="M7.5 8h.01" />
                    </svg>
                </span>
                <div class="flex-1">
                    <h3 id="add-category-title" class="text-lg font-bold text-slate-900">Tambah kategori</h3>
                    <p id="add-category-description" class="text-sm text-slate-600">Kelompokkan transaksi agar lebih mudah dilacak.</p>
                </div>
                <button type="button" @click="$refs.addCategory.close()" aria-label="Tutup modal"
                    class="ui-button-secondary h-10 w-10 shrink-0 !p-0 text-lg">&times;</button>
            </header>

            <div class="grid gap-5 px-5 py-5 sm:px-6">
                <div>
                    <label for="add-category-name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama kategori</label>
                    <input id="add-category-name" type="text" name="name" value="{{ old('name') }}"
                        placeholder="Contoh: Makan siang" required maxlength="255" autofocus class="ui-input"
                        @error('name') aria-invalid="true" aria-describedby="add-category-name-error" @enderror>
                    @error('name')
                        <p id="add-category-name-error" class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                    @enderror
                </div>
                <fieldset x-data="{ selectedType: @js(old('type', 'expense')) }">
                    <legend class="mb-1.5 text-sm font-semibold text-slate-700">Jenis kategori</legend>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="type" value="expense" x-model="selectedType" @checked(old('type', 'expense') === 'expense') required class="peer sr-only">
                            <span class="flex h-full flex-col gap-1 rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-focus-visible:ring-2 peer-focus-visible:ring-rose-500">
                                <span class="font-semibold"><span class="text-rose-700" aria-hidden="true">−</span> Pengeluaran</span>
                                <span class="text-xs text-slate-600">Makan, transportasi</span>
                                <span x-cloak x-show="selectedType === 'expense'" class="text-xs font-bold text-rose-700" aria-hidden="true">✓ Dipilih</span>
                            </span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="type" value="income" x-model="selectedType" @checked(old('type') === 'income') required class="peer sr-only">
                            <span class="flex h-full flex-col gap-1 rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500">
                                <span class="font-semibold"><span class="text-emerald-700" aria-hidden="true">+</span> Pemasukan</span>
                                <span class="text-xs text-slate-600">Gaji, bonus</span>
                                <span x-cloak x-show="selectedType === 'income'" class="text-xs font-bold text-emerald-700" aria-hidden="true">✓ Dipilih</span>
                            </span>
                        </label>
                    </div>
                    @error('type')
                        <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                    @enderror
                </fieldset>
            </div>

            <footer class="grid grid-cols-[auto_1fr] gap-2 border-t border-slate-100 bg-slate-50 px-5 py-3 sm:flex sm:justify-end sm:px-6">
                <button type="button" @click="$refs.addCategory.close()" class="ui-button-secondary">Batal</button>
                <button type="submit" class="ui-button-primary">Simpan kategori</button>
            </footer>
        </form>
    </dialog>

</div>
@endsection