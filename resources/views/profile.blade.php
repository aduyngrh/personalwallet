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

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" required placeholder="••••••••"
                            class="ui-input">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="ui-input">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••"
                            class="ui-input">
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
