@extends('layouts.public')

@section('title', 'Dashboard Donatur - Gerak Sedekah Cilacap')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-8 space-y-6">

    <!-- Navigasi Atas: Tombol Kembali ke Beranda -->
    <div class="flex items-center justify-between">
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#475569] hover:text-[#077A97] transition-colors py-1 group">
            <div class="w-8 h-8 rounded bg-white border border-[#E2E8F0] flex items-center justify-center group-hover:border-[#077A97] group-hover:bg-[#EDF6F8] transition-all shadow-xs">
                <i data-lucide="arrow-left" class="w-4 h-4 transition-transform group-hover:-translate-x-0.5"></i>
            </div>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <!-- Header Sapaan Donatur -->
    <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded bg-[#077A97] text-white flex items-center justify-center text-xl font-black flex-shrink-0 shadow-xs">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="space-y-0.5 min-w-0">
                <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-[-0.02em] truncate">
                    Assalamu'alaikum, {{ $user->name }}
                </h1>
                <p class="text-xs text-[#64748B] font-medium">
                    {{ $user->email }} @if($user->phone) • <span class="font-mono">{{ $user->phone }}</span> @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-shrink-0">
            <a href="{{ route('donation.form') }}"
                class="px-5 py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-all flex items-center gap-2">
                <span>Donasi Lagi</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Ringkasan Kebaikan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="p-4 sm:p-5 rounded bg-white border border-[#E2E8F0] shadow-xs space-y-1.5">
            <div class="flex items-center justify-between text-[#64748B]">
                <span class="text-[11px] font-bold uppercase tracking-[0.05em] text-[#475569]">Total Donasi</span>
                <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#059669] flex items-center justify-center">
                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <p class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">
                Rp {{ number_format($kpis['total_verified_amount'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-[#059669] font-semibold flex items-center gap-1">
                <i data-lucide="check" class="w-3 h-3"></i> Terverifikasi lunas
            </p>
        </div>

        <div class="p-4 sm:p-5 rounded bg-white border border-[#E2E8F0] shadow-xs space-y-1.5">
            <div class="flex items-center justify-between text-[#64748B]">
                <span class="text-[11px] font-bold uppercase tracking-[0.05em] text-[#475569]">Transaksi Lunas</span>
                <div class="w-7 h-7 rounded bg-[#077A97] text-white flex items-center justify-center">
                    <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <p class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">
                {{ $kpis['verified_count'] }} <span class="text-xs font-normal text-[#64748B]">transaksi</span>
            </p>
            <p class="text-[11px] text-[#64748B]">Sedekah sukses</p>
        </div>

        <div class="p-4 sm:p-5 rounded bg-white border border-[#E2E8F0] shadow-xs space-y-1.5">
            <div class="flex items-center justify-between text-[#64748B]">
                <span class="text-[11px] font-bold uppercase tracking-[0.05em] text-[#475569]">Program Dibantu</span>
                <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <p class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">
                {{ $kpis['programs_supported'] }} <span class="text-xs font-normal text-[#64748B]">program</span>
            </p>
            <p class="text-[11px] text-[#64748B]">Pilar kebaikan GSC</p>
        </div>

        <div class="p-4 sm:p-5 rounded bg-white border border-[#E2E8F0] shadow-xs space-y-1.5">
            <div class="flex items-center justify-between text-[#64748B]">
                <span class="text-[11px] font-bold uppercase tracking-[0.05em] text-[#475569]">Menunggu</span>
                <div class="w-7 h-7 rounded bg-amber-50 border border-amber-200 text-[#F59E0B] flex items-center justify-center">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <p class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">
                {{ $kpis['pending_count'] }} <span class="text-xs font-normal text-[#64748B]">transaksi</span>
            </p>
            <p class="text-[11px] {{ $kpis['pending_count'] > 0 ? 'text-[#B45309] font-semibold' : 'text-[#64748B]' }}">
                {{ $kpis['pending_count'] > 0 ? 'Perlu tindakan / transfer' : 'Semua transaksi selesai' }}
            </p>
        </div>
    </div>

    <!-- Sistem Tab Menu -->
    <div class="border-b border-[#E2E8F0]">
        <nav class="flex items-center gap-2 sm:gap-4 -mb-px">
            <a href="{{ route('donor.dashboard', ['tab' => 'donations']) }}"
                class="pb-3.5 px-3 border-b-2 font-bold text-sm sm:text-base flex items-center gap-2 transition-colors {{ $currentTab !== 'profile' ? 'border-[#077A97] text-[#077A97]' : 'border-transparent text-[#64748B] hover:text-[#0F172A] hover:border-[#CBD5E1]' }}">
                <i data-lucide="history" class="w-4 h-4"></i>
                <span>Riwayat Donasi &amp; Kuitansi</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-extrabold {{ $currentTab !== 'profile' ? 'bg-[#EDF6F8] text-[#077A97] border border-[#D4EAEF]' : 'bg-[#F1F6F7] text-[#64748B]' }}">
                    {{ $counts['all'] }}
                </span>
            </a>

            <a href="{{ route('donor.dashboard', ['tab' => 'profile']) }}"
                class="pb-3.5 px-3 border-b-2 font-bold text-sm sm:text-base flex items-center gap-2 transition-colors {{ $currentTab === 'profile' ? 'border-[#077A97] text-[#077A97]' : 'border-transparent text-[#64748B] hover:text-[#0F172A] hover:border-[#CBD5E1]' }}">
                <i data-lucide="user-cog" class="w-4 h-4"></i>
                <span>Pengaturan Akun &amp; Sandi</span>
            </a>
        </nav>
    </div>

    <!-- KONTEN TAB 1: RIWAYAT DONASI -->
    @if($currentTab !== 'profile')
        <div class="space-y-4">

            <!-- Filter Status Cepat -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
                <a href="{{ route('donor.dashboard', ['tab' => 'donations', 'status' => 'all']) }}"
                    class="px-3.5 py-1.5 rounded font-bold transition-all {{ $status === 'all' ? 'bg-[#077A97] text-white shadow-xs' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97]' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('donor.dashboard', ['tab' => 'donations', 'status' => 'verified']) }}"
                    class="px-3.5 py-1.5 rounded font-bold transition-all {{ $status === 'verified' ? 'bg-[#059669] text-white shadow-xs' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97]' }}">
                    Lunas &amp; Kuitansi ({{ $counts['verified'] }})
                </a>
                <a href="{{ route('donor.dashboard', ['tab' => 'donations', 'status' => 'pending']) }}"
                    class="px-3.5 py-1.5 rounded font-bold transition-all {{ $status === 'pending' ? 'bg-[#F59E0B] text-white shadow-xs' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97]' }}">
                    Menunggu ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('donor.dashboard', ['tab' => 'donations', 'status' => 'cancelled']) }}"
                    class="px-3.5 py-1.5 rounded font-bold transition-all {{ $status === 'cancelled' ? 'bg-[#334155] text-white shadow-xs' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97]' }}">
                    Kedaluwarsa ({{ $counts['cancelled'] }})
                </a>
            </div>

            <!-- List Riwayat Donasi -->
            <div class="bg-white rounded border border-[#E2E8F0] shadow-xs overflow-hidden">
                @if($donations->isEmpty())
                    <div class="p-12 text-center space-y-3">
                        <div class="w-14 h-14 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[#94A3B8] flex items-center justify-center mx-auto">
                            <i data-lucide="inbox" class="w-7 h-7"></i>
                        </div>
                        <h3 class="text-sm font-bold text-[#0F172A]">Tidak Ada Transaksi</h3>
                        <p class="text-xs text-[#64748B] max-w-sm mx-auto">
                            @if($status !== 'all')
                                Tidak ditemukan transaksi dengan status ini.
                            @else
                                Anda belum memiliki riwayat donasi. Mulai sedekah pertama Anda hari ini.
                            @endif
                        </p>
                        @if($status !== 'all')
                            <div class="pt-2">
                                <a href="{{ route('donor.dashboard', ['tab' => 'donations', 'status' => 'all']) }}" class="text-xs font-bold text-[#077A97] hover:underline">
                                    Tampilkan Semua Transaksi &raquo;
                                </a>
                            </div>
                        @else
                            <div class="pt-2">
                                <a href="{{ route('donation.form') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold uppercase tracking-[0.05em] shadow-sm">
                                    <span>Salurkan Donasi</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="divide-y divide-[#E2E8F0]">
                        @foreach($donations as $trx)
                            <div class="p-5 sm:p-6 hover:bg-[#F8FAFC] transition-colors flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-2 flex-1 min-w-0">
                                    <div class="flex items-center gap-2.5 flex-wrap">
                                        <span class="font-mono text-xs font-extrabold text-[#077A97]">
                                            {{ $trx->transaction_number }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-bold border {{ $trx->status_badge_class }}">
                                            {{ $trx->status_label }}
                                        </span>
                                        @if($trx->is_anonymous)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#B45309]">
                                                <i data-lucide="eye-off" class="w-3 h-3"></i> Anonim (Hamba Allah)
                                            </span>
                                        @endif
                                    </div>

                                    <h4 class="text-base font-extrabold text-[#0F172A] leading-snug">
                                        {{ $trx->program->title ?? 'Donasi Umum Gerak Sedekah Cilacap' }}
                                    </h4>

                                    <div class="flex items-center gap-4 text-xs text-[#64748B]">
                                        <span class="flex items-center gap-1.5">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
                                            {{ $trx->created_at->format('d M Y, H:i') }} WIB
                                        </span>
                                        @if($trx->bankAccount)
                                            <span class="flex items-center gap-1.5">
                                                <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
                                                {{ $trx->bankAccount->bank_name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center justify-between md:justify-end gap-6 pt-3 md:pt-0 border-t md:border-t-0 border-[#E2E8F0] flex-shrink-0">
                                    <div class="text-left md:text-right">
                                        <span class="text-[10px] text-[#64748B] uppercase font-bold tracking-[0.05em] block">Total Nominal</span>
                                        <span class="text-lg font-black text-[#0F172A] font-mono">
                                            Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if($trx->status === \App\Models\Donation::STATUS_VERIFIED)
                                            <a href="{{ route('donation.receipt', $trx->transaction_number) }}" target="_blank"
                                                class="px-4 py-2 rounded bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold uppercase tracking-[0.05em] transition-all flex items-center gap-1.5 shadow-sm"
                                                title="Lihat & Cetak Kuitansi Resmi">
                                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                                <span>Lihat Kuitansi</span>
                                            </a>
                                        @elseif($trx->status === \App\Models\Donation::STATUS_CANCELLED)
                                            <span class="px-3 py-1.5 rounded bg-[#F1F6F7] text-[#64748B] text-xs font-semibold flex items-center gap-1.5" title="Batas waktu transfer 24 jam telah berakhir">
                                                <i data-lucide="x-circle" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
                                                <span>Kedaluwarsa</span>
                                            </span>
                                        @else
                                            <a href="{{ route('donation.instruction', ['transaction_number' => $trx->transaction_number, 'token' => $trx->tracking_token]) }}"
                                                class="px-4 py-2 rounded bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold uppercase tracking-[0.05em] transition-all flex items-center gap-1.5 shadow-sm">
                                                <i data-lucide="arrow-right-circle" class="w-4 h-4"></i>
                                                <span>Instruksi Bayar</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="p-5 border-t border-[#E2E8F0] bg-[#F8FAFC] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#64748B]">
                        <div>
                            Menampilkan data ke-<strong class="text-[#0F172A]">{{ $donations->firstItem() ?? 0 }}</strong> sampai <strong class="text-[#0F172A]">{{ $donations->lastItem() ?? 0 }}</strong> dari total <strong class="text-[#077A97]">{{ $donations->total() }}</strong> transaksi
                        </div>
                        <div>
                            {{ $donations->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    @endif

    <!-- KONTEN TAB 2: PENGATURAN AKUN -->
    @if($currentTab === 'profile')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card 1: Perbarui Profil -->
            <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-[#E2E8F0]">
                    <div class="w-10 h-10 rounded bg-[#077A97] text-white flex items-center justify-center">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#0F172A]">Perbarui Profil</h3>
                        <p class="text-xs text-[#64748B]">Informasi identitas akun donatur Anda.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('donor.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Nama Lengkap <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-semibold text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Nomor WhatsApp <span class="text-[#DC2626]">*</span></label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-mono font-semibold text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <p class="text-[11px] text-[#64748B] mt-1">Digunakan untuk sinkronisasi riwayat donasi Anda.</p>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Alamat Email <span class="text-[#DC2626]">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-semibold text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-all flex items-center justify-center gap-2">
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </form>
            </div>

            <!-- Card 2: Ganti Kata Sandi -->
            <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-[#E2E8F0]">
                    <div class="w-10 h-10 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center">
                        <i data-lucide="key-round" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#0F172A]">Ganti Kata Sandi</h3>
                        <p class="text-xs text-[#64748B]">Amankan akun Anda dengan kata sandi baru.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('donor.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="donor_current_password" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Kata Sandi Saat Ini <span class="text-[#DC2626]">*</span></label>
                        <div class="relative">
                            <input type="password" id="donor_current_password" name="current_password" required placeholder="••••••••"
                                class="w-full pl-4 pr-11 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                            <button type="button" onclick="togglePasswordVisibility('donor_current_password', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-[#64748B] hover:text-[#0F172A] flex items-center transition-colors"
                                title="Sandi disembunyikan (klik untuk melihat)">
                                <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="donor_password" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Kata Sandi Baru <span class="text-[#DC2626]">*</span></label>
                        <div class="relative">
                            <input type="password" id="donor_password" name="password" required placeholder="Minimal 8 karakter"
                                class="w-full pl-4 pr-11 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                            <button type="button" onclick="togglePasswordVisibility('donor_password', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-[#64748B] hover:text-[#0F172A] flex items-center transition-colors"
                                title="Sandi disembunyikan (klik untuk melihat)">
                                <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="donor_password_confirmation" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Ulangi Sandi Baru <span class="text-[#DC2626]">*</span></label>
                        <div class="relative">
                            <input type="password" id="donor_password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                                class="w-full pl-4 pr-11 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                            <button type="button" onclick="togglePasswordVisibility('donor_password_confirmation', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-[#64748B] hover:text-[#0F172A] flex items-center transition-colors"
                                title="Sandi disembunyikan (klik untuk melihat)">
                                <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded bg-white border-[1.5px] border-[#077A97] hover:bg-[#EDF6F8] text-[#077A97] font-bold text-xs uppercase tracking-[0.05em] transition-all flex items-center justify-center gap-2">
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </form>
            </div>

        </div>
    @endif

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
