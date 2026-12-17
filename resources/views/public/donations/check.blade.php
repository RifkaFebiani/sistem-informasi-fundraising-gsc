@extends('layouts.public')

@section('title', 'Cek Status Donasi - Gerak Sedekah Cilacap')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-16 space-y-8">
    <div class="text-center space-y-2">
        <div class="inline-flex items-center justify-center gap-3">
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                Pelacakan Cepat &amp; Mudah
            </span>
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
        </div>
        <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">Cek Status Donasi</h1>
        <p class="text-xs sm:text-sm text-[#475569] max-w-md mx-auto leading-[1.625]">
            Pantau status verifikasi dan riwayat kebaikan Anda cukup dengan memasukkan Nomor WhatsApp.
        </p>
    </div>

    <div class="bg-white rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/50 p-6 sm:p-8">
        <form method="POST" action="{{ route('donation.check.process') }}" class="space-y-5">
            @csrf

            <div>
                <label for="search_query" class="block text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em] mb-2">
                    Nomor WhatsApp Donatur <span class="text-[#DC2626]">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#94A3B8]">
                        <i data-lucide="phone" class="w-4 h-4 text-[#077A97]"></i>
                    </div>
                    <input type="text" id="search_query" name="search_query"
                        value="{{ old('search_query', $query ?? '') }}" required autofocus
                        placeholder="Contoh: 081234567890 (atau no. transaksi)"
                        class="w-full pl-11 pr-4 py-3.5 bg-[#F8FAFC] border @error('search_query') border-[#DC2626] ring-1 ring-[#DC2626]/30 @else border-[#CBD5E1] @enderror rounded text-sm font-medium text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                </div>

                @error('search_query')
                    <p class="text-xs text-[#DC2626] mt-2 flex items-center gap-1.5">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5 flex-shrink-0"></i>
                        <span>{{ $message }}</span>
                    </p>
                @else
                    <p class="text-[11.5px] text-[#64748B] mt-2 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-[#94A3B8] flex-shrink-0"></i>
                        <span>Cukup ketik nomor WhatsApp yang digunakan saat berdonasi.</span>
                    </p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-3.5 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all transform active:scale-[0.99] cursor-pointer">
                <span>Lacak Status Donasi Saya</span>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#E2E8F0] flex items-center justify-between text-xs text-[#64748B]">
            <span>Ingin berdonasi lagi?</span>
            <a href="{{ route('programs.index') }}" class="text-[#077A97] hover:text-[#095E70] font-bold flex items-center gap-1 hover:underline">
                <span>Pilih Program Donasi &raquo;</span>
            </a>
        </div>
    </div>
</div>
@endsection
