@extends('layouts.public')

@php
    $isZakatReceipt = $donation->isZakat();
    $receiptHeading = $isZakatReceipt ? 'BUKTI SETOR ZAKAT' : 'BUKTI SETOR DONASI';
    $receiptTitle = $isZakatReceipt ? 'Bukti Setor Zakat' : 'Bukti Setor Donasi';
@endphp

@section('title', $receiptTitle . ' - ' . $donation->transaction_number)

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-6 py-8 space-y-6">
    <!-- Non-Print Navigation & Actions Header (Dominan #077A97) -->
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 sm:p-5 rounded bg-statement text-white shadow-lg">
        <div class="flex items-center gap-3">
            <a href="{{ route('donation.check') }}" class="p-2 rounded bg-white/15 hover:bg-white/25 text-white transition-colors" title="Kembali ke Cek Donasi">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <p class="text-[11px] text-[#FCD34D] font-bold uppercase tracking-[0.15em]">Tanda Terima Sah Elektronik</p>
                <h3 class="text-sm font-bold text-white">{{ $receiptTitle }} {{ $donation->transaction_number }}</h3>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('programs.index') }}" class="px-3.5 py-2 rounded bg-white/15 hover:bg-white/25 text-white text-xs font-bold uppercase tracking-[0.05em] transition-colors flex items-center gap-1.5">
                <span>Donasi Lagi</span>
            </a>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] text-xs font-bold uppercase tracking-[0.05em] shadow-sm transition-all flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak / Unduh Kwitansi (PDF)</span>
            </button>
        </div>
    </div>

    <!-- Official Bukti Setor Donasi Sheet -->
    <div class="receipt-sheet bg-white border-2 border-[#077A97] rounded shadow-xl p-6 sm:p-9 relative overflow-hidden text-[#0F172A] font-sans">
        
        <!-- HEADER KOP -->
        <div class="pb-3 border-b border-[#E2E8F0]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <!-- Sisi Kiri -->
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=4" 
                         alt="Logo Gerak Sedekah Cilacap" 
                         class="h-16 w-auto object-contain flex-shrink-0">
                    <div class="space-y-0.5">
                        <h2 class="text-base sm:text-lg font-extrabold text-[#077A97] tracking-tight leading-tight">
                            Yayasan Gerak Sedekah Cilacap (GSC)
                        </h2>
                        <p class="text-[11px] text-[#475569] font-medium leading-snug">
                            Jalan Sulawesi, Perum Puri Tanjung Intan No.B2, Karang Lor, Gunungsimping,
                            <span class="block">Cilacap Tengah 53224</span>
                        </p>
                        <p class="text-[10px] text-[#64748B] font-medium">
                            Telp/WA: 0857-0122-3333 | Email: geraksedekahcilacap@gmail.com
                        </p>
                    </div>
                </div>

                <!-- Sisi Kanan -->
                <div class="text-left sm:text-right flex-shrink-0 space-y-1">
                    <h1 class="text-lg sm:text-xl font-black text-[#077A97] tracking-tight uppercase font-sans">
                        {{ $receiptHeading }}
                    </h1>
                    <p class="text-xs font-bold font-mono text-[#0F172A]">
                        {{ $donation->transaction_number }}
                    </p>
                    <div>
                        @if($donation->status === 'verified')
                            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-[#047857] border border-emerald-300">
                                TERVERIFIKASI
                            </span>
                        @else
                            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-[#B45309] border border-amber-300">
                                MENUNGGU VERIFIKASI
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- ISI DATA FORMAL KUITANSI -->
        <div class="py-3.5 space-y-2 text-xs sm:text-[13px]">
            
            <div class="flex flex-col sm:flex-row sm:items-baseline">
                <div class="w-44 font-semibold text-[#475569]">Telah Diterima Dari</div>
                <div class="hidden sm:inline-block px-2 font-semibold text-[#64748B]">:</div>
                <div class="flex-1 font-bold text-[#0F172A] uppercase">
                    {{ $donation->public_donor_name }}
                </div>
            </div>

            @if($donation->on_behalf_of)
            <div class="flex flex-col sm:flex-row sm:items-baseline">
                <div class="w-44 font-semibold text-[#475569]">Atas Nama</div>
                <div class="hidden sm:inline-block px-2 font-semibold text-[#64748B]">:</div>
                <div class="flex-1 font-semibold text-[#0F172A]">
                    {{ $donation->on_behalf_of }}
                </div>
            </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-baseline">
                <div class="w-44 font-semibold text-[#475569]">Alamat / Kontak</div>
                <div class="hidden sm:inline-block px-2 font-semibold text-[#64748B]">:</div>
                <div class="flex-1 text-[#0F172A]">
                    <span class="font-medium">{{ $donation->donor_address ?: 'Cilacap' }}</span>
                    <span class="text-[#94A3B8] mx-1">|</span>
                    <span class="font-mono text-[#334155]">{{ $donation->donor_phone ?: $donation->masked_phone }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-baseline">
                <div class="w-44 font-semibold text-[#475569]">Jenis Dana / Program</div>
                <div class="hidden sm:inline-block px-2 font-semibold text-[#64748B]">:</div>
                <div class="flex-1 text-[#0F172A]">
                    @if($donation->program)
                        <span class="font-bold text-[#0F172A]">
                            {{ $isZakatReceipt ? 'Dana Zakat (8 Asnaf)' : 'Infak / Sedekah Terikat (Program)' }}
                        </span>
                        <span class="text-[#64748B]">-</span>
                        <span class="font-medium text-[#334155]">
                            {{ $donation->program->title }}
                        </span>
                        @if($donation->program->category && !$isZakatReceipt)
                            <span class="text-xs text-[#64748B]">({{ $donation->program->category }})</span>
                        @endif
                    @else
                        <span class="font-bold text-[#0F172A]">
                            Infak / Sedekah Umum
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-baseline">
                <div class="w-44 font-semibold text-[#475569]">Metode Pembayaran</div>
                <div class="hidden sm:inline-block px-2 font-semibold text-[#64748B]">:</div>
                <div class="flex-1 text-[#0F172A]">
                    <span class="font-semibold text-[#0F172A]">
                        {{ $donation->bankAccount ? $donation->bankAccount->bank_name : 'Transfer Bank Rekening Resmi GSC' }}
                    </span>
                    <span class="text-[#94A3B8] mx-1.5">|</span>
                    <span class="text-[#475569]">
                        Waktu Transaksi: <span class="font-medium text-[#0F172A]">{{ $donation->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </span>
                </div>
            </div>

        </div>

        <!-- KOTAK HIGHLIGHT: JUMLAH DONASI & TERBILANG -->
        <div class="border border-dashed border-[#077A97] rounded p-3 sm:p-4 my-2.5 bg-[#EDF6F8]/50">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-6 items-center">
                
                <div class="sm:col-span-5 sm:border-r sm:border-dashed sm:border-[#077A97]/50 sm:pr-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#077A97]">
                        JUMLAH DONASI:
                    </p>
                    <p class="text-xl sm:text-2xl font-black text-[#077A97] tracking-tight mt-0.5">
                        Rp {{ number_format($donation->amount, 0, ',', '.') }},-
                    </p>
                </div>

                <div class="sm:col-span-7">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#077A97]">
                        TERBILANG:
                    </p>
                    <p class="text-xs sm:text-sm font-bold italic text-[#0F172A] mt-0.5 leading-relaxed">
                        {{ $terbilang }}
                    </p>
                </div>

            </div>
        </div>

        <!-- BAGIAN BAWAH -->
        <div class="pt-3 mt-1">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                
                <div class="sm:col-span-5 flex items-center gap-3">
                    <div class="flex-shrink-0 text-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=95x95&data={{ urlencode(route('donation.check', ['invoice' => $donation->transaction_number])) }}" 
                             alt="QR Validasi" 
                             class="w-16 h-16 sm:w-18 sm:h-18 object-contain rounded border border-[#CBD5E1] bg-white p-0.5">
                        <p class="text-[8.5px] text-[#64748B] mt-0.5">Scan Validasi Keaslian</p>
                    </div>
                    
                    <div class="border-l-2 border-[#077A97] pl-2.5 py-0.5 text-[10.5px] leading-snug">
                        <p class="font-bold text-[#0F172A] text-[11px]">Doa untuk Donatur:</p>
                        <p class="italic text-[#475569] mt-0.5">
                            "Semoga Allah memberikan pahala atas apa yang engkau berikan, dan menjadikannya pembersih bagimu, serta memberkahi harta yang masih ada padamu."
                        </p>
                    </div>
                </div>

                <div class="sm:col-span-3 text-center flex flex-col items-center">
                    <p class="text-[11px] font-bold text-[#0F172A] mb-1">
                        Yang Menyerahkan (Donatur),
                    </p>
                    <div class="h-20 sm:h-22 flex items-center justify-center">
                        <span class="text-[#94A3B8] text-[10px] italic select-none">[ Tanda Tangan ]</span>
                    </div>
                    <p class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wide">
                        {{ $donation->public_donor_name }}
                    </p>
                    <div class="w-36 border-b border-dashed border-[#94A3B8] my-0.5"></div>
                    <p class="text-[9.5px] text-[#64748B]">Donatur</p>
                </div>

                <div class="sm:col-span-4 text-center flex flex-col items-center">
                    <p class="text-[11px] text-[#475569] font-medium mb-0.5">
                        Cilacap, {{ $donation->verified_at ? $donation->verified_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                    </p>
                    <p class="text-[11px] font-bold text-[#0F172A]">Petugas Penerima / Bendahara,</p>

                    <div class="h-20 sm:h-22 flex items-center justify-center my-0.5">
                        <img src="{{ asset('images/receipt/ttd_cap_combined.png') }}?v=8" 
                             alt="Tanda Tangan & Cap Bendahara GSC" 
                             class="h-18 sm:h-20 w-auto object-contain pointer-events-none">
                    </div>

                    <p class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wide">
                        {{ $donation->verifier->name ?? 'BENDAHARA GSC' }}
                    </p>

                    <div class="w-44 border-b border-[#0F172A] my-0.5"></div>

                    <p class="text-[9.5px] text-[#64748B]">Pengurus &amp; Bendahara GSC</p>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Print Styles -->
<style>
    @media print {
        header, footer, nav, .no-print, #navbar, .sidebar {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            font-size: 11pt;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .max-w-4xl {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .receipt-sheet {
            box-shadow: none !important;
            border: 2px solid #077A97 !important;
            border-radius: 5px !important;
            padding: 10mm 12mm !important;
            margin: 0 !important;
            width: 100% !important;
            page-break-inside: avoid !important;
        }
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
    }
</style>
@endsection
