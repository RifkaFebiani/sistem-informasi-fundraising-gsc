@extends('layouts.admin')

@section('title', 'Tambah Staf Pengelola Baru')
@section('page_title', 'Tambah Pengelola')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ route('admin.users.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Akun Pengelola Baru</h2>
            <p class="text-xs text-slate-500">Buat akun untuk Administrator atau Bendahara Gerak Sedekah Cilacap.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    placeholder="Contoh: Ahmad Zaki"
                    class="w-full px-4 py-2.5 bg-slate-50 border @error('name') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Alamat Email (Login) <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@gsc.org"
                    class="w-full px-4 py-2.5 bg-slate-50 border @error('email') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                @error('email')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Peran / Hak Akses <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-blue-50/40">
                        <input type="radio" name="role" value="treasurer" {{ old('role', 'treasurer') === 'treasurer' ? 'checked' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97]">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800">Bendahara</p>
                            <p class="text-slate-500 mt-0.5">Akses verifikasi mutasi donasi, laporan keuangan, dan rekening bank.</p>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-purple-300 bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-purple-700 has-[:checked]:bg-purple-50/40">
                        <input type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}
                            class="mt-0.5 text-purple-700 focus:ring-purple-700">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800">Administrator</p>
                            <p class="text-slate-500 mt-0.5">Akses penuh mengelola program donasi, berita/artikel, dan akun pengguna.</p>
                        </div>
                    </label>
                </div>
                @error('role')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border @error('password') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password', this)"
                        class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                        title="Sandi disembunyikan (klik untuk melihat)">
                        <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Ulangi Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                        placeholder="Ketik ulang password"
                        class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)"
                        class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                        title="Sandi disembunyikan (klik untuk melihat)">
                        <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                    </button>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Tambahkan Akun</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) return;

        const isCurrentlyHidden = input.type === 'password';
        input.type = isCurrentlyHidden ? 'text' : 'password';

        const icon = btn.querySelector('.eye-icon');
        if (icon) {
            if (isCurrentlyHidden) {
                icon.setAttribute('data-lucide', 'eye');
                btn.setAttribute('title', 'Sandi ditampilkan (klik untuk menyembunyikan)');
            } else {
                icon.setAttribute('data-lucide', 'eye-off');
                btn.setAttribute('title', 'Sandi disembunyikan (klik untuk melihat)');
            }
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    }
</script>
@endpush
@endsection

