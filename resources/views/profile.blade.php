@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- HEADER HALAMAN -->
        <div class="ui-card bg-gradient-to-r from-white to-emerald-50/40 p-6">
            <h2 class="font-bold text-gray-800 text-lg">Profil Pengguna</h2>
            <p class="text-xs text-gray-400 mt-0.5">Kelola informasi akun dan keamanan kata sandi Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- INFORMASI AKUN -->
            <div class="ui-card space-y-4 p-6">
                <h3 class="font-bold text-gray-800 text-base border-b border-gray-100 pb-3">Informasi Profil</h3>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                            class="ui-input">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                            class="ui-input">
                    </div>

                    <button type="submit"
                        class="ui-button-primary">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- UBAH PASSWORD -->
            <div class="ui-card space-y-4 p-6">
                <h3 class="font-bold text-gray-800 text-base border-b border-gray-100 pb-3">Keamanan (Ubah Password)</h3>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    @if (session('status') === 'password-updated')
                        <p role="status" class="rounded-xl bg-emerald-50 px-3 py-2 text-sm text-emerald-800">Password berhasil diperbarui.</p>
                    @endif

                    <div>
                        <label for="current-password" class="block text-xs font-semibold text-gray-600 mb-1">Password Saat Ini</label>
                        <input id="current-password" type="password" name="current_password" autocomplete="current-password" required
                            class="ui-input" @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                        @error('current_password')
                            <p id="current-password-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-password" class="block text-xs font-semibold text-gray-600 mb-1">Password Baru</label>
                        <input id="new-password" type="password" name="password" autocomplete="new-password" required
                            class="ui-input" aria-describedby="new-password-hint{{ $errors->has('password') ? ' new-password-error' : '' }}"
                            @error('password') aria-invalid="true" @enderror>
                        <p id="new-password-hint" class="mt-1 text-sm text-gray-600">Minimal 8 karakter.</p>
                        @error('password')
                            <p id="new-password-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password-confirmation" class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                        <input id="password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required
                            class="ui-input" @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirmation-error" @enderror>
                        @error('password_confirmation')
                            <p id="password-confirmation-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="ui-button-primary">
                        Perbarui Password
                    </button>
                </form>
            </div>

        </div>

    </div>
@endsection
