@extends('layouts.admin')

@section('title', 'Profil & Keamanan Akun')
@section('page_title', 'Profil & Keamanan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200/80">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 transition-colors">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-slate-700 font-medium">Profil & Keamanan</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Profil & Keamanan Akun</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data profil pribadi dan perbarui kata sandi akun pengelola Anda.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-blue-50 text-[#077A97] border border-blue-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $user->role === 'admin' ? 'bg-purple-600' : 'bg-[#077A97]' }}"></span>
                <span>Role: {{ $user->role === 'admin' ? 'Administrator' : 'Bendahara' }}</span>
            </span>
        </div>
    </div>

    <!-- Dua Kolom Sejajar: Form Profil & Form Ganti Sandi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        <!-- Kartu 1: Informasi Profil -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-7">
            <div class="border-b border-slate-100 pb-4 mb-5">
                <h2 class="text-base font-bold text-slate-900">Informasi Profil</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui nama tampilan dan alamat email login Anda.</p>
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        placeholder="Nama lengkap pengelola"
                        class="w-full px-4 py-2.5 bg-slate-50 border @error('name') border-rose-400 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        placeholder="admin@gsc.org"
                        class="w-full px-4 py-2.5 bg-slate-50 border @error('email') border-rose-400 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Peran / Hak Akses
                    </label>
                    <div class="px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm text-slate-600 flex items-center justify-between">
                        <span class="font-semibold text-slate-900">{{ $user->role === 'admin' ? 'Administrator' : ($user->role === 'treasurer' ? 'Bendahara' : 'Donatur') }}</span>
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                            Hak Akses Sistem
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Kartu 2: Ganti Kata Sandi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-7">
            <div class="border-b border-slate-100 pb-4 mb-5">
                <h2 class="text-base font-bold text-slate-900">Ganti Kata Sandi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui kata sandi akun Anda secara berkala untuk menjaga keamanan.</p>
            </div>

            <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Password Saat Ini -->
                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Password Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required
                            placeholder="Masukkan password saat ini"
                            class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border @error('current_password') border-rose-400 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <button type="button" onclick="togglePasswordVisibility('current_password', this)" 
                            class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                            title="Sandi disembunyikan (klik untuk melihat)">
                            <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Baru -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            placeholder="Minimal 8 karakter"
                            class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border @error('password') border-rose-400 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" 
                            class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                            title="Sandi disembunyikan (klik untuk melihat)">
                            <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> {{ $message }}
                        </p>
                    @else
                        <p class="text-[11px] text-slate-400 mt-1.5">Gunakan minimal 8 karakter dan berbeda dari password saat ini.</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Ulangi Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            placeholder="Ketik ulang password baru"
                            class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" 
                            class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                            title="Sandi disembunyikan (klik untuk melihat)">
                            <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-400">Lupa password lama? Hubungi Administrator.</span>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                        <i data-lucide="key" class="w-4 h-4"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

@push('scripts')
<style>
    /* Sembunyikan ikon mata bawaan Microsoft Edge agar hanya menggunakan ikon mata kustom */
    input::-ms-reveal,
    input::-ms-clear {
        display: none !important;
    }
</style>
<script>
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) return;

        const isCurrentlyHidden = input.type === 'password';
        // Ubah tipe input
        input.type = isCurrentlyHidden ? 'text' : 'password';

        // Model Status:
        // Ketika password terbuka/terlihat -> gunakan icon 'eye' (mata terbuka)
        // Ketika password tersembunyi/titik-titik -> gunakan icon 'eye-off' (mata tertutup/dicoret)
        const icon = btn.querySelector('.eye-icon');
        if (icon) {
            if (isCurrentlyHidden) {
                icon.setAttribute('data-lucide', 'eye');
                btn.setAttribute('title', 'Sandi ditampilkan (klik untuk menyembunyikan)');
            } else {
                icon.setAttribute('data-lucide', 'eye-off');
                btn.setAttribute('title', 'Sandi disembunyikan (klik untuk melihat)');
            }
            lucide.createIcons();
        }
    }
</script>
@endpush
@endsection
