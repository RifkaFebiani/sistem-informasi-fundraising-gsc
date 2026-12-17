@extends('layouts.public')

@php
    $zakatShareUrl = url()->current();
    $zakatShareLines = [
        "Assalamu'alaikum Warahmatullahi Wabarakatuh,",
        "",
        "Mari tunaikan kewajiban zakat untuk membersihkan harta dan membantu sesama melalui:",
        "✨ *" . $currentZakat['title'] . " - Gerak Sedekah Cilacap* ✨",
        "",
        '"Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan mensucikan mereka..." (QS. At-Taubah: 103)',
        "",
        "Salurkan zakat Anda secara amanah & tepat sasaran melalui tautan resmi GSC berikut:",
        "👉 " . $zakatShareUrl,
        "",
        "Jazakumullah Khairan Katsiran. Semoga Allah memberkahi harta dan keluarga Anda. Aamiin 🤲",
    ];
    $zakatShareText = rawurlencode(implode("\n", $zakatShareLines));
@endphp

@section('title', $currentZakat['title'] . ' - Gerak Sedekah Cilacap')

@section('content')
<div class="bg-[#F1F6F7] min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-12">

        <!-- Breadcrumbs -->
        <nav class="flex items-center text-xs sm:text-sm text-[#64748B] font-medium gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#077A97] transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
            <span class="text-[#475569]">Zakat</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
            <span class="text-[#077A97] font-bold">{{ $currentZakat['title'] }}</span>
        </nav>

        <!-- Main Section: 2 Columns Balanced & Equal Height -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 sm:gap-8 items-stretch">
            
            <!-- Kolom Kiri: Poster Visual Campaign -->
            <div class="relative rounded-statement overflow-hidden shadow-sm border border-[#E2E8F0] flex flex-col justify-end p-6 sm:p-9 min-h-[460px] sm:min-h-[500px] h-full group bg-slate-900">
                @php
                    $displayBannerUrl = ($program && $program->banner_image) ? $program->banner_url : asset($currentZakat['image']);
                @endphp
                <img src="{{ $displayBannerUrl }}" 
                     alt="{{ $currentZakat['title'] }}" 
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                
                <!-- Overlay Gelap 2 Lapis Resmi -->
                <div class="absolute inset-0 pointer-events-none" style="background: rgba(0, 0, 0, 0.25);"></div>
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.35), transparent);"></div>

                <!-- Bagian Bawah -->
                <div class="relative z-10 space-y-3">
                    <h2 class="text-2xl sm:text-[32px] font-black text-white tracking-[-0.025em] leading-[1.2]">
                        {{ $currentZakat['headline'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-white/90 leading-[1.625]">
                        Penyaluran zakat amanah, tepat sasaran, dan dicatat terpisah khusus untuk 8 Asnaf mustahik di wilayah Cilacap dan sekitarnya.
                    </p>
                    <div class="pt-3 flex items-center justify-between text-xs text-[#D4EAEF] border-t border-white/20">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#FBBF24]"></i>
                            <span>Penyaluran Amanah:</span>
                        </span>
                        <strong class="text-xs text-white font-bold">
                            Fakir Miskin &amp; Kaum Dhuafa
                        </strong>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Card Detail, Niat Zakat & Tombol Bayar -->
            <div class="bg-white rounded p-6 sm:p-8 border border-[#E2E8F0] shadow-sm flex flex-col justify-between h-full space-y-6">
                
                <!-- Header Card -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="inline-flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                                Layanan Zakat GSC
                            </span>
                        </div>
                        <span class="text-xs text-[#64748B] font-medium flex items-center gap-1">
                            <i data-lucide="users" class="w-3.5 h-3.5 text-[#94A3B8]"></i>
                            <span>Fakir Miskin &amp; Dhuafa</span>
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-[32px] font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                        {{ $currentZakat['title'] }}
                    </h1>
                    <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
                        {{ $currentZakat['subtitle'] }}
                    </p>
                </div>

                <!-- Kotak Niat Zakat -->
                <div class="p-4 sm:p-5 rounded bg-[#EDF6F8] border border-[#D4EAEF] space-y-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-[#077A97]">
                        <i data-lucide="book-open-text" class="w-4 h-4 text-[#077A97]"></i>
                        <span>{{ $currentZakat['niat_title'] }}</span>
                    </div>

                    <div class="py-1 text-right">
                        <p class="text-xl sm:text-2xl font-semibold text-[#0F172A] leading-relaxed tracking-wide font-serif" dir="rtl">
                            {{ $currentZakat['niat_arab'] }}
                        </p>
                    </div>

                    <p class="text-xs text-[#334155] italic font-medium leading-[1.625]">
                        “{{ $currentZakat['niat_latin'] }}”
                    </p>

                    <p class="text-xs text-[#475569] leading-[1.625] pt-2 border-t border-[#D4EAEF]">
                        <strong class="text-[#0F172A]">Artinya:</strong> {{ $currentZakat['niat_arti'] }}
                    </p>
                </div>

                <!-- Tombol Utama -->
                <div class="space-y-3 pt-1">
                    <a href="{{ route('donation.form.program', $currentZakat['slug']) }}"
                       class="w-full py-4 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-sm text-center shadow-sm transition-all flex items-center justify-center gap-2 uppercase tracking-[0.05em]">
                        <span>BAYAR {{ strtoupper($currentZakat['title']) }} SEKARANG</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                    <!-- Trust Indicators -->
                    <div class="grid grid-cols-3 gap-2 pt-1 text-center text-[11px] text-[#475569] font-medium">
                        <div class="flex items-center justify-center gap-1.5">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#077A97]"></i>
                            <span>Tepat Sasaran</span>
                        </div>
                        <div class="flex items-center justify-center gap-1.5">
                            <i data-lucide="file-check" class="w-3.5 h-3.5 text-[#077A97]"></i>
                            <span>Bukti Setor Resmi</span>
                        </div>
                        <div class="flex items-center justify-center gap-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#077A97]"></i>
                            <span>100% Amanah</span>
                        </div>
                    </div>

                    <!-- Bagikan Layanan Zakat -->
                    <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2.5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#334155]">
                            <i data-lucide="share-2" class="w-4 h-4 text-[#077A97]"></i>
                            <span>Bagikan Zakat:</span>
                        </span>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="https://api.whatsapp.com/send?text={{ $zakatShareText }}"
                                target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold shadow-xs transition-colors">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                </svg>
                                <span>WhatsApp</span>
                            </a>

                            <button type="button" onclick="navigator.clipboard.writeText(window.location.href); const l = document.getElementById('btnCopyZakatLabel'); if (l) { l.innerText = 'Tersalin!'; setTimeout(() => l.innerText = 'Salin Link', 2000); }"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-white hover:bg-[#EDF6F8] border border-[#CBD5E1] text-[#334155] hover:text-[#077A97] hover:border-[#78B7C6] text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span id="btnCopyZakatLabel">Salin Link</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Dasar Hukum & Ketentuan Syariat -->
        <div class="bg-white rounded p-6 sm:p-10 border border-[#E2E8F0] shadow-sm space-y-6">
            <div class="max-w-2xl space-y-1.5">
                <div class="inline-flex items-center gap-3">
                    <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                        Pedoman Syariah
                    </span>
                </div>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-[-0.02em]">
                    Dasar Hukum &amp; Ketentuan {{ $currentZakat['title'] }}
                </h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
                    Ketetapan fiqih zakat yang menjadi rujukan amanah dalam penghimpunan dan pendistribusian di Gerak Sedekah Cilacap.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($currentZakat['dasar_hukum'] as $item)
                    <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <h4 class="text-sm font-bold text-[#0F172A]">
                            {{ $item['title'] }}
                        </h4>
                        <p class="text-xs text-[#475569] leading-[1.625]">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Rekening Khusus Zakat Resmi GSC -->
        <div class="rounded-statement p-6 sm:p-8 bg-[#EDF6F8] border border-[#D4EAEF] space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-3">
                        <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                            Rekening Resmi Lembaga
                        </span>
                    </div>
                    <h3 class="text-lg sm:text-xl font-black text-[#0F172A] tracking-[-0.02em]">
                        Transfer Mandiri Melalui Rekening Zakat GSC
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569]">
                        Bisa juga langsung transfer ke rekening bank resmi Yayasan Gerak Sedekah Cilacap berikut:
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                @foreach($bankAccounts as $bank)
                    <div class="bg-white p-5 rounded border border-[#D4EAEF] shadow-2xs space-y-3.5 flex flex-col justify-between hover:shadow-md hover:border-[#78B7C6] transition-all">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-extrabold text-xs text-[#0F172A] uppercase tracking-wider">{{ $bank->bank_name }}</span>
                            @if($bank->logo_url)
                                <img src="{{ $bank->logo_url }}" alt="{{ $bank->bank_name }}" class="h-6 w-auto max-w-[95px] object-contain">
                            @endif
                        </div>
                        <div class="space-y-0.5">
                            <p class="text-xl font-black text-[#077A97] font-mono">
                                {{ $bank->account_number }}
                            </p>
                            <p class="text-xs text-[#64748B] font-medium">
                                a.n. {{ $bank->account_name ?: 'Yayasan Gerak Sedekah Cilacap' }}
                            </p>
                        </div>
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $bank->account_number }}'); alert('Nomor rekening {{ $bank->bank_name }} berhasil disalin!');"
                                class="w-full py-2 text-center text-xs font-bold text-[#077A97] hover:text-white bg-[#EDF6F8] hover:bg-[#077A97] border border-[#D4EAEF] hover:border-[#077A97] rounded transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span>Salin No. Rekening</span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
