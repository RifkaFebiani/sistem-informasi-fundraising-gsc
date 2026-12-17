@extends('layouts.admin')

@section('title', 'Edit Pengguna & Hak Akses')
@section('page_title', 'Edit Pengguna')

@section('content')
@php
    $isSelf = $user->id === auth()->id();
    $selectedRole = old('role', $user->role);
@endphp

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ route('admin.users.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-0.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#077A97] transition-colors">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <a href="{{ route('admin.users.index') }}" class="hover:text-[#077A97] transition-colors">Manajemen Pengguna</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-slate-800 font-semibold">Edit</span>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Edit Pengguna & Hak Akses</h2>
            <p class="text-xs text-slate-500">Perbarui informasi akun serta peran (role) untuk {{ $user->name }}.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    placeholder="Contoh: Ahmad Zaki"
                    class="w-full px-4 py-2.5 bg-slate-50 border @error('name') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Alamat Email (Login) <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        placeholder="nama@gsc.org"
                        class="w-full px-4 py-2.5 bg-slate-50 border @error('email') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Nomor WhatsApp / HP
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full px-4 py-2.5 bg-slate-50 border @error('phone') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    @error('phone')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Peran / Hak Akses (Role) <span class="text-rose-500">*</span>
                </label>

                @if($isSelf)
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-2.5 text-xs mb-3">
                        <i data-lucide="lock" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"></i>
                        <p>Hak akses untuk akun Anda sendiri yang sedang login tidak dapat diubah agar Anda tidak kehilangan akses Administrator.</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-3">
                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 {{ $isSelf ? 'opacity-65 cursor-not-allowed bg-slate-50' : 'hover:border-purple-300 bg-slate-50/50 cursor-pointer' }} transition-colors has-[:checked]:border-purple-700 has-[:checked]:bg-purple-50/40">
                        <input type="radio" name="{{ $isSelf ? 'role_display' : 'role' }}" value="{{ \App\Models\User::ROLE_ADMIN }}"
                            {{ $selectedRole === \App\Models\User::ROLE_ADMIN ? 'checked' : '' }}
                            {{ $isSelf ? 'disabled' : '' }}
                            class="mt-0.5 text-purple-700 focus:ring-purple-700">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <span>Administrator</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-purple-100 text-purple-800 border border-purple-200">Akses Penuh</span>
                            </p>
                            <p class="text-slate-500 mt-0.5">Mengelola program donasi, kabar penyaluran, transaksi donasi, rekening resmi, dan akun pengguna.</p>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 {{ $isSelf ? 'opacity-65 cursor-not-allowed bg-slate-50' : 'hover:border-[#077A97] bg-slate-50/50 cursor-pointer' }} transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-[#D4EAEF]/40">
                        <input type="radio" name="{{ $isSelf ? 'role_display' : 'role' }}" value="{{ \App\Models\User::ROLE_TREASURER }}"
                            {{ $selectedRole === \App\Models\User::ROLE_TREASURER ? 'checked' : '' }}
                            {{ $isSelf ? 'disabled' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97]">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <span>Bendahara</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#077A97] border border-blue-200">Keuangan</span>
                            </p>
                            <p class="text-slate-500 mt-0.5">Berfokus pada verifikasi mutasi donasi, laporan keuangan, rekap donatur, dan rekening bank resmi.</p>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 {{ $isSelf ? 'opacity-65 cursor-not-allowed bg-slate-50' : 'hover:border-[#077A97] bg-slate-50/50 cursor-pointer' }} transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-[#D4EAEF]/40">
                        <input type="radio" name="{{ $isSelf ? 'role_display' : 'role' }}" value="{{ \App\Models\User::ROLE_DONOR }}"
                            {{ $selectedRole === \App\Models\User::ROLE_DONOR ? 'checked' : '' }}
                            {{ $isSelf ? 'disabled' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97]">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <span>Donatur / User</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#D4EAEF]/70 text-[#077A97] border border-[#A9D4DF]">Publik</span>
                            </p>
                            <p class="text-slate-500 mt-0.5">Akun pengguna publik untuk memantau riwayat donasi dan mengunduh kuitansi digital.</p>
                        </div>
                    </label>
                </div>

                @error('role')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-500 flex items-center gap-2.5">
                <i data-lucide="info" class="w-4 h-4 text-[#077A97] flex-shrink-0"></i>
                <span>Untuk mengganti kata sandi akun ini, gunakan tombol <strong>Reset Sandi</strong> pada halaman daftar Manajemen Pengguna.</span>
            </div>

            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
