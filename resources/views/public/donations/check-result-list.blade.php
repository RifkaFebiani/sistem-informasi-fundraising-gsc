@extends('layouts.public')

@section('title', 'Riwayat Donasi - Gerak Sedekah Cilacap')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 space-y-6">
    <!-- Back to Search -->
    <a href="{{ route('donation.check') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#077A97] transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Pencarian</span>
    </a>

    <!-- Header Box (Statement Card Resmi #077A97) -->
    <div class="bg-statement text-white rounded-statement p-6 sm:p-8 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#FCD34D]">Riwayat Kebaikan Donatur</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-white tracking-[-0.02em]">
                Ditemukan {{ $donations->count() }} Transaksi Donasi
            </h1>
            <p class="text-xs text-[#D4EAEF] mt-1">
                Untuk nomor WhatsApp: <strong class="text-white font-mono">{{ substr($cleanPhone, 0, 4) . '****' . substr($cleanPhone, -3) }}</strong>
            </p>
        </div>

        <a href="{{ route('programs.index') }}"
            class="px-4 py-2.5 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] text-xs font-bold uppercase tracking-[0.05em] transition-all flex items-center justify-center gap-2 shadow-sm flex-shrink-0">
            <span>Donasi Baru</span>
        </a>
    </div>

    <!-- Cards List of Donations -->
    <div class="space-y-4">
        @foreach($donations as $d)
            <div class="bg-white rounded border border-[#E2E8F0] hover:border-[#78B7C6] shadow-sm hover:shadow-md transition-all p-5 sm:p-6 space-y-4">
                <!-- Header Card -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono font-bold text-sm text-[#0F172A]">{{ $d->transaction_number }}</span>
                        <span class="text-xs text-[#64748B]">• {{ $d->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>

                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-bold border {{ $d->status_badge_class }}">
                            {{ $d->status_label }}
                        </span>
                    </div>
                </div>

                <!-- Info Body -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <div class="sm:col-span-7">
                        <span class="text-[11px] text-[#64748B] block uppercase font-bold tracking-[0.05em]">Program Donasi</span>
                        <h4 class="text-sm font-bold text-[#0F172A] mt-0.5">
                            {{ $d->program ? $d->program->title : 'Donasi Umum GSC' }}
                        </h4>
                        <p class="text-xs text-[#64748B] mt-0.5">
                            Rekening: {{ $d->bankAccount ? $d->bankAccount->bank_name : 'Rekening GSC' }}
                        </p>
                    </div>

                    <div class="sm:col-span-5 sm:text-right">
                        <span class="text-[11px] text-[#64748B] block uppercase font-bold tracking-[0.05em]">Total Nominal</span>
                        <p class="text-lg font-black text-[#077A97] mt-0.5">
                            Rp {{ number_format($d->total_amount, 0, ',', '.') }}
                        </p>
                        @if($d->unique_code > 0)
                            <span class="text-[10px] text-[#B45309] font-mono font-bold">
                                Termasuk biaya layanan: +{{ $d->unique_code }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Actions Footer -->
                <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <a href="{{ route('donation.check.detail', $d->transaction_number) }}"
                        class="text-[#475569] hover:text-[#077A97] font-semibold flex items-center gap-1 transition-colors">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        <span>Lihat Rincian Status Transaksi</span>
                    </a>

                    <div class="flex items-center gap-2">
                        @if($d->status === \App\Models\Donation::STATUS_VERIFIED)
                            <a href="{{ route('donation.receipt', $d->transaction_number) }}" target="_blank"
                                class="px-3.5 py-2 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] flex items-center gap-1.5 shadow-xs transition-colors">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                <span>Unduh Kuitansi Sah</span>
                            </a>
                        @elseif(in_array($d->status, [\App\Models\Donation::STATUS_PENDING_PAYMENT, \App\Models\Donation::STATUS_PENDING_VERIFICATION, \App\Models\Donation::STATUS_ACTION_NEEDED]))
                            <a href="{{ route('donation.instruction', ['transaction_number' => $d->transaction_number, 'token' => $d->tracking_token]) }}"
                                class="px-3.5 py-2 rounded bg-[#F59E0B] hover:bg-[#B45309] text-white font-bold text-xs uppercase tracking-[0.05em] flex items-center gap-1.5 shadow-xs transition-colors">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                <span>Buka Instruksi Transfer</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

