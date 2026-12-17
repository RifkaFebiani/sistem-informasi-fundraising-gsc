@extends('layouts.public')

@section('title', 'Status Transaksi - ' . $donation->transaction_number)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 space-y-6">
    <!-- Back to search -->
    <a href="{{ route('donation.check') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#077A97] transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Pencarian</span>
    </a>

    <!-- Main Status Card -->
    <div class="bg-white rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/50 p-6 sm:p-8 space-y-6">
        <!-- Top Info -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-[#E2E8F0] gap-4">
            <div>
                <p class="text-[11px] font-bold text-[#64748B] uppercase tracking-[0.05em]">Hasil Pelacakan Transaksi</p>
                <h1 class="text-xl sm:text-2xl font-extrabold font-mono text-[#0F172A] mt-1">
                    {{ $donation->transaction_number }}
                </h1>
                <p class="text-xs text-[#64748B] mt-0.5">{{ $donation->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <div>
                <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold border {{ $donation->status_badge_class }}">
                    {{ $donation->status_label }}
                </span>
            </div>
        </div>

        <!-- Visual Stepper Progress -->
        <div class="py-3 px-2">
            <div class="relative">
                <!-- Connector Line Behind Circles -->
                <div class="absolute top-4 left-[12.5%] right-[12.5%] -translate-y-1/2 h-0.5 bg-[#E2E8F0]">
                    @php
                        $progressWidth = '0%';
                        if ($donation->status === 'verified') {
                            $progressWidth = '100%';
                        } elseif (in_array($donation->status, ['pending_verification', 'action_needed'])) {
                            $progressWidth = '66.6%';
                        } elseif ($donation->proof_file) {
                            $progressWidth = '33.3%';
                        }
                    @endphp
                    <div class="h-full bg-[#077A97] transition-all duration-500" style="width: {{ $progressWidth }};"></div>
                </div>

                <div class="grid grid-cols-4 gap-2 text-center relative z-10">
                    <div class="space-y-1.5 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-[#077A97] text-white flex items-center justify-center shadow-sm ring-4 ring-white" title="Langkah 1: Selesai">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="font-semibold text-[#0F172A] block text-[11px]">Dibuat</span>
                    </div>

                    <div class="space-y-1.5 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full {{ in_array($donation->status, ['verified', 'pending_verification', 'action_needed']) ? 'bg-[#077A97] text-white ring-white' : 'bg-[#E2E8F0] text-[#64748B] ring-white' }} flex items-center justify-center shadow-sm ring-4" title="Langkah 2: Transfer Bank">
                            @if(in_array($donation->status, ['verified', 'pending_verification', 'action_needed']))
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span class="text-xs font-bold">2</span>
                            @endif
                        </div>
                        <span class="font-semibold {{ in_array($donation->status, ['verified', 'pending_verification', 'action_needed']) ? 'text-[#0F172A]' : 'text-[#94A3B8]' }} block text-[11px]">Transfer Bank</span>
                    </div>

                    <div class="space-y-1.5 flex flex-col items-center">
                        @php
                            $step3Bg = 'bg-[#E2E8F0] text-[#64748B] ring-white';
                            if ($donation->status === 'verified') {
                                $step3Bg = 'bg-[#077A97] text-white ring-white';
                            } elseif ($donation->status === 'action_needed') {
                                $step3Bg = 'bg-[#DC2626] text-white ring-red-100 ring-4';
                            } elseif ($donation->status === 'pending_verification') {
                                $step3Bg = 'bg-[#F59E0B] text-white ring-amber-100 ring-4';
                            }
                        @endphp
                        <div class="w-8 h-8 rounded-full {{ $step3Bg }} flex items-center justify-center shadow-sm ring-4" title="Langkah 3: {{ $donation->status === 'verified' ? 'Selesai' : 'Sedang Berjalan' }}">
                            @if($donation->status === 'verified')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @elseif($donation->status === 'action_needed')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @else
                                <span class="text-xs font-bold">3</span>
                            @endif
                        </div>
                        <span class="font-semibold {{ in_array($donation->status, ['verified', 'action_needed', 'pending_verification']) ? 'text-[#0F172A]' : 'text-[#94A3B8]' }} block text-[11px]">Verifikasi Mutasi</span>
                    </div>

                    <div class="space-y-1.5 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full {{ $donation->status === 'verified' ? 'bg-[#077A97] text-white ring-white' : 'bg-[#E2E8F0] text-[#64748B] ring-white' }} flex items-center justify-center shadow-sm ring-4" title="Langkah 4: {{ $donation->status === 'verified' ? 'Selesai' : 'Belum Selesai' }}">
                            @if($donation->status === 'verified')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span class="text-xs font-bold">4</span>
                            @endif
                        </div>
                        <span class="font-semibold {{ $donation->status === 'verified' ? 'text-[#0F172A]' : 'text-[#94A3B8]' }} block text-[11px]">Sah &amp; Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Details / Action Alerts -->
        @if($donation->status === 'verified')
            <div class="p-4 rounded bg-emerald-50 border border-emerald-200 text-[#047857] text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5 text-sm">
                    <i data-lucide="check-circle" class="w-4 h-4 text-[#059669]"></i>
                    Donasi Telah Terverifikasi Masuk Rekening GSC
                </p>
                <p>Jazakumullah khairan katsiran. Dana Anda telah masuk ke mutasi rekening resmi dan dialokasikan untuk program yang bersangkutan.</p>
                @if($donation->verified_at)
                    <p class="text-[11px] text-[#059669] pt-1">Diverifikasi pada: {{ $donation->verified_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
            </div>
        @elseif($donation->status === 'action_needed')
            <div class="p-4 rounded bg-red-50 border border-red-200 text-[#DC2626] text-xs space-y-1.5">
                <p class="font-bold flex items-center gap-1.5 text-sm">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-[#DC2626]"></i>
                    Perlu Tindak Lanjut dari Donatur
                </p>
                <p class="italic bg-white/80 p-2.5 rounded border border-red-200 text-[#0F172A]">
                    "{{ $donation->verification_notes }}"
                </p>
                <p class="pt-1 text-[#334155]">Mohon hubungi Admin GSC via WhatsApp atau buka rincian transaksi melalui tombol di bawah ini.</p>
            </div>
        @elseif($donation->status === 'pending_verification')
            <div class="p-4 rounded bg-amber-50 border border-amber-200 text-[#B45309] text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5 text-sm">
                    <i data-lucide="clock" class="w-4 h-4 text-[#F59E0B]"></i>
                    Menunggu Verifikasi Mutasi Bendahara
                </p>
                <p>Transaksi donasi Anda telah tercatat. Jika sudah melakukan transfer sesuai nominal, silakan konfirmasi melalui WhatsApp Admin GSC agar bendahara dapat segera memverifikasi mutasi rekening.</p>
            </div>
        @elseif($donation->status === 'pending_payment')
            <div class="p-4 rounded bg-amber-50 border border-amber-200 text-[#B45309] text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5 text-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-[#F59E0B]"></i>
                    Menunggu Pembayaran
                </p>
                <p>Silakan lakukan transfer sebesar nominal di bawah ini ke salah satu rekening resmi GSC sebelum batas waktu 24 jam.</p>
            </div>
        @elseif($donation->status === 'cancelled')
            <div class="p-4 rounded bg-[#F8FAFC] border border-[#CBD5E1] text-[#334155] text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5 text-sm text-[#0F172A]">
                    <i data-lucide="x-circle" class="w-4 h-4 text-[#DC2626]"></i>
                    Transaksi Dibatalkan / Kedaluwarsa
                </p>
                <p>Batas waktu pembayaran (24 jam) untuk transaksi ini telah berakhir. Silakan buat transaksi baru jika masih ingin menyalurkan sedekah.</p>
            </div>
        @endif

        <!-- Rincian Donasi -->
        <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-3 text-xs">
            <div class="flex items-center justify-between pb-2 border-b border-[#E2E8F0]">
                <div>
                    <span class="text-[#64748B] block">Total Nominal:</span>
                    @if($donation->unique_code > 0)
                        <span class="text-[10.5px] text-[#B45309] font-semibold font-mono">Biaya Layanan: +{{ $donation->unique_code }}</span>
                    @endif
                </div>
                <div class="text-right">
                    <span class="text-base font-extrabold text-[#077A97] block">
                        Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                    </span>
                    @if($donation->unique_code > 0)
                        <span class="text-[10px] text-[#64748B]">Pokok: Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">Program:</span>
                <span class="font-bold text-[#0F172A] text-right">
                    {{ $donation->program ? $donation->program->title : 'Donasi Umum GSC' }}
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">Rekening Tujuan:</span>
                <span class="font-medium text-[#0F172A]">
                    {{ $donation->bankAccount->bank_name ?? 'Rekening Resmi' }}
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">Nama Donatur:</span>
                <span class="font-medium text-[#0F172A]">
                    @if($donation->is_anonymous)
                        Hamba Allah (Anonim)
                    @else
                        @php
                            $name = $donation->donor_name;
                            $parts = explode(' ', $name);
                            $masked = array_map(function($p) {
                                return mb_substr($p, 0, 2) . str_repeat('*', max(1, mb_strlen($p) - 2));
                            }, $parts);
                            echo implode(' ', $masked);
                        @endphp
                    @endif
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">Nomor WhatsApp:</span>
                <span class="font-mono text-[#334155]">
                    {{ $donation->masked_phone }}
                </span>
            </div>
        </div>

        <!-- Action CTA -->
        <div class="pt-2">
            @if($donation->status === 'verified')
                <div class="space-y-3">
                    <a href="{{ route('donation.receipt', $donation->transaction_number) }}"
                        target="_blank"
                        class="w-full py-3.5 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak / Unduh Kuitansi Sah Donasi</span>
                    </a>

                    <a href="{{ route('programs.index') }}"
                        class="w-full py-3 px-6 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] border-[1.5px] border-[#077A97] font-bold text-xs uppercase tracking-[0.05em] flex items-center justify-center gap-2 transition-colors">
                        <span>Berdonasi ke Program Lain</span>
                    </a>

                    <div class="text-center pt-1">
                        <a href="{{ route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]) }}"
                            class="text-[11px] text-[#64748B] hover:text-[#077A97] underline transition-colors">
                            Lihat Arsip Rincian Pembayaran &raquo;
                        </a>
                    </div>
                </div>
            @elseif($donation->status === 'action_needed')
                <div class="space-y-3">
                    <a href="{{ route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]) }}"
                        class="w-full py-3.5 px-6 rounded bg-[#DC2626] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span>Lihat Rincian &amp; Hubungi Admin &raquo;</span>
                    </a>
                </div>
            @elseif($donation->status === 'pending_verification')
                <div class="space-y-3">
                    <a href="{{ route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]) }}"
                        class="w-full py-3.5 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span>Buka Halaman Instruksi Pembayaran &raquo;</span>
                    </a>
                </div>
            @elseif($donation->status === 'cancelled')
                <div class="space-y-3">
                    <a href="{{ route('donation.form') }}"
                        class="w-full py-3.5 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span>Buat Transaksi Donasi Baru &raquo;</span>
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    <a href="{{ route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]) }}"
                        class="w-full py-3.5 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span>Buka Halaman Instruksi Pembayaran &raquo;</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
