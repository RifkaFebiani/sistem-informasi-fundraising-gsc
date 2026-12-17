@extends('layouts.public')

@php
    $programShareUrl = url()->current();
    $programDescription = \Illuminate\Support\Str::limit(
        trim(preg_replace('/\s+/', ' ', strip_tags($program->short_description ?: $program->description))),
        155
    );

    $programShareLines = [
        "Assalamu'alaikum Warahmatullahi Wabarakatuh,",
        "",
        "Mari bersama alirkan kebaikan untuk program:",
        "✨ *" . $program->title . "* ✨",
        "",
        $programDescription ? '"' . $programDescription . '"' : null,
        $programDescription ? "" : null,
        "Salurkan sedekah & infaq terbaik Anda dengan mudah & aman melalui tautan resmi Gerak Sedekah Cilacap berikut:",
        "👉 " . $programShareUrl,
        "",
        '"Sedekah itu tidak akan mengurangi harta..." (HR. Muslim)',
        "Semoga Allah melipatgandakan rezeki dan membalas kebaikan Anda. Aamiin 🤲",
    ];

    $programShareText = rawurlencode(implode("\n", array_filter($programShareLines, fn($line) => $line !== null)));
@endphp

@section('title', $program->title . ' - Gerak Sedekah Cilacap')

@section('meta')
    <meta name="description" content="{{ $programDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Gerak Sedekah Cilacap">
    <meta property="og:title" content="{{ $program->title }}">
    <meta property="og:description" content="{{ $programDescription }}">
    <meta property="og:url" content="{{ $programShareUrl }}">
    <meta property="og:image" content="{{ $program->banner_url }}">
    <meta property="og:image:alt" content="{{ $program->title }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $program->title }}">
    <meta name="twitter:description" content="{{ $programDescription }}">
    <meta name="twitter:image" content="{{ $program->banner_url }}">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-6 sm:py-8 space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#64748B]">
        <a href="{{ route('home') }}" class="hover:text-[#077A97] transition-colors">Beranda</a>
        <span class="text-[#94A3B8]">&gt;</span>
        <a href="{{ route('programs.index') }}" class="hover:text-[#077A97] transition-colors">Program Donasi</a>
        <span class="text-[#94A3B8]">&gt;</span>
        <span class="text-[#0F172A] font-semibold truncate max-w-xs sm:max-w-md">{{ $program->title }}</span>
    </nav>

    <!-- AREA ATAS: Banner Kiri + Kartu Donasi Kanan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Foto Banner Program (Kiri) -->
        <div class="lg:col-span-7">
            <div class="rounded overflow-hidden border border-[#E2E8F0] bg-white shadow-xs">
                <img src="{{ $program->banner_url }}"
                    alt="{{ $program->title }}"
                    class="w-full h-64 sm:h-80 lg:h-96 object-cover">
            </div>
        </div>

        <!-- Ringkasan Donasi & Tombol Aksi -->
        <div class="lg:col-span-5 bg-white rounded border border-[#E2E8F0] shadow-sm p-6 space-y-4">
            <!-- Badge Kategori (Gaya Outline Bersih + Hover #077A97) -->
            <div>
                <a href="{{ route('programs.index', ['category' => $program->category]) }}"
                   class="inline-block px-3.5 py-1.5 rounded bg-white border border-[#CBD5E1] text-[#475569] hover:bg-[#077A97] hover:border-[#077A97] hover:text-white text-xs font-semibold transition-colors duration-200 cursor-pointer">
                    {{ $program->category ?? 'Sedekah' }}
                </a>
            </div>

            <!-- Judul Program -->
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-[-0.02em] leading-snug">
                {{ $program->title }}
            </h1>

            <!-- Lembaga Pengelola Terverifikasi -->
            <div class="flex items-center gap-2.5 pt-1">
                <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=3" 
                     alt="Logo GSC" 
                     class="w-7 h-7 object-contain rounded flex-shrink-0">
                <div class="flex items-center gap-1.5 text-xs font-bold text-[#0F172A]">
                    <span>Gerak Sedekah Cilacap</span>
                    <svg class="w-4 h-4 text-[#077A97] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

            <!-- Progres Nominal & Donatur -->
            <div class="pt-3 border-t border-[#E2E8F0] space-y-2">
                <div class="flex items-baseline justify-between">
                    <span class="text-2xl font-black text-[#077A97]">
                        Rp {{ number_format($program->collected_amount, 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-[#64748B] font-medium flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>{{ $totalDonors }} Donatur</span>
                    </span>
                </div>

                @if($program->target_amount && $program->target_amount > 0)
                    <div class="w-full h-2 rounded-full bg-[#EDF6F8] overflow-hidden">
                        <div class="h-full bg-[#077A97] rounded-full transition-all duration-500" style="width: {{ $program->progress_percentage }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-[#475569]">
                        <span><strong class="text-[#077A97]">{{ $program->progress_percentage }}%</strong> dari target Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span>
                        <span class="text-[11px] text-[#059669] font-bold">Aktif</span>
                    </div>
                @else
                    <div class="flex items-center justify-between pt-1">
                        <span class="inline-block px-3 py-1 rounded bg-[#EDF6F8] text-[#077A97] text-xs font-bold border border-[#D4EAEF]">
                            Donasi Rutin Berkelanjutan
                        </span>
                        <span class="text-xs text-[#64748B] font-medium">Tanpa Batas Target</span>
                    </div>
                @endif
            </div>

            <!-- Tombol Besar DONASI SEKARANG (#077A97 hover #095E70) -->
            <div class="pt-2">
                <a href="{{ route('donation.form.program', ['slug' => $program->slug]) }}"
                    class="w-full py-4 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-sm text-center uppercase tracking-[0.05em] block transition-all shadow-sm">
                    DONASI SEKARANG
                </a>
            </div>

            <!-- Bagikan Program -->
            <div class="pt-4 border-t border-[#E2E8F0] space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#334155]">
                        <i data-lucide="share-2" class="w-4 h-4 text-[#077A97]"></i>
                        <span>Bagikan Program:</span>
                    </span>
                    <span class="text-[11px] text-[#64748B]">Ajak kerabat berdonasi</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="https://api.whatsapp.com/send?text={{ $programShareText }}"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold shadow-xs transition-colors">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                        </svg>
                        <span>WhatsApp</span>
                    </a>

                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($programShareUrl) }}"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded bg-[#1877F2] hover:bg-[#1465d8] text-white text-xs font-bold shadow-xs transition-colors">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>
                        </svg>
                        <span>Facebook</span>
                    </a>

                    <a href="https://twitter.com/intent/tweet?text={{ rawurlencode('Mari bantu program: ' . $program->title) }}&url={{ rawurlencode($programShareUrl) }}"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke X"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded bg-[#0F172A] hover:bg-black text-white text-xs font-bold shadow-xs transition-colors">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                        <span>X</span>
                    </a>

                    <button type="button" onclick="copyCurrentUrl()" id="btnCopyLink"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded bg-white hover:bg-[#EDF6F8] border border-[#CBD5E1] text-[#334155] hover:text-[#077A97] hover:border-[#78B7C6] text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                        <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                        <span id="btnCopyLabel">Salin Link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- AREA BAWAH: Tab Menu Navigasi -->
    <div class="border-b border-[#E2E8F0] bg-white sticky top-20 z-20 pt-3">
        <nav class="flex items-center gap-8 text-sm font-medium" id="programTabs">
            <button type="button" onclick="switchTab('tab-detail')" id="btn-tab-detail"
                class="tab-btn pb-3 border-b-2 border-[#077A97] text-[#077A97] font-bold transition-colors">
                Detail
            </button>
            <button type="button" onclick="switchTab('tab-kabar')" id="btn-tab-kabar"
                class="tab-btn pb-3 border-b-2 border-transparent text-[#64748B] hover:text-[#0F172A] transition-colors flex items-center gap-1.5">
                <span>Kabar Terbaru</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $articles->count() > 0 ? 'bg-[#EDF6F8] text-[#077A97] font-bold border border-[#D4EAEF]' : 'bg-[#F1F6F7] text-[#64748B] font-semibold' }}">{{ $articles->count() }}</span>
            </button>
            <button type="button" onclick="switchTab('tab-donatur')" id="btn-tab-donatur"
                class="tab-btn pb-3 border-b-2 border-transparent text-[#64748B] hover:text-[#0F172A] transition-colors flex items-center gap-1.5">
                <span>Donatur</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#EDF6F8] text-[#077A97] font-bold border border-[#D4EAEF]">{{ $totalDonors }}</span>
            </button>
        </nav>
    </div>

    <!-- KONTEN TAB: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-6">
            <!-- TAB 1: DETAIL -->
            <div id="tab-detail" class="tab-content space-y-6">
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs space-y-5 text-sm text-[#334155] leading-[1.625]">
                    <p class="font-semibold text-[#0F172A] text-base leading-[1.625]">
                        {{ $program->short_description ?: 'Program kebaikan Gerak Sedekah Cilacap hadir untuk memberikan bantuan nyata dan berkelanjutan bagi masyarakat yang membutuhkan.' }}
                    </p>

                    <!-- Kutipan Hadits -->
                    <div class="p-4 rounded bg-[#EDF6F8] border-l-4 border-[#077A97] text-[#0F172A] space-y-1">
                        <p class="italic text-xs sm:text-sm">
                            "Bentengilah hartamu dengan zakat, obatilah orang-orang sakitmu dengan sedekah, dan tolaklah bala dengan doa."
                        </p>
                        <p class="text-[11px] font-bold text-[#077A97]">
                            (HR. Baihaqi &amp; Thabrani)
                        </p>
                    </div>

                    <div class="space-y-4 pt-1">
                        {!! nl2br(e($program->description)) !!}
                    </div>
                </div>

                <!-- Dokumentasi Foto Lapangan -->
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs space-y-4">
                    <h3 class="text-base sm:text-lg font-bold text-[#0F172A] tracking-[-0.015em]">
                        Dokumentasi Kegiatan di Lapangan
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="rounded overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-[#F8FAFC]">
                            <img src="{{ asset('images/beras_santri.jpg') }}"
                                alt="Penyaluran sedekah beras santri Cilacap"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="rounded overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-[#F8FAFC]">
                            <img src="{{ asset('images/hero_kegiatan_gsc.jpg') }}"
                                alt="Penyaluran sembako dhuafa Cilacap"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="rounded overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-[#F8FAFC]">
                            <img src="{{ asset('images/ambulans_gsc.jpg') }}"
                                alt="Layanan ambulans gratis dhuafa Cilacap"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                    </div>
                    <p class="text-xs text-[#64748B] italic">
                        Foto dokumentasi nyata penyaluran bantuan sosial oleh relawan Gerak Sedekah Cilacap.
                    </p>
                </div>

                <!-- Komitmen Amanah Penyaluran -->
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs space-y-3">
                    <h3 class="text-base sm:text-lg font-bold text-[#0F172A] tracking-[-0.015em]">
                        Komitmen Amanah Penyaluran GSC
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-[#475569]">
                        <div class="p-3.5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                            <span class="font-bold text-[#0F172A] block text-xs">Penerima Tepat Sasaran</span>
                            <p>Data penerima diverifikasi langsung oleh relawan lapangan sebelum bantuan diserahkan.</p>
                        </div>
                        <div class="p-3.5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                            <span class="font-bold text-[#0F172A] block text-xs">Tanpa Biaya Potongan Liar</span>
                            <p>Donasi masuk ke rekening resmi lembaga dan diawasi oleh tim bendahara.</p>
                        </div>
                    </div>
                </div>

                <!-- Kotak Ajak Berbagi Kebaikan -->
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs space-y-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#077A97]">Sebarkan Kebaikan</span>
                        </div>
                        <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">
                            Ajak Sahabat &amp; Keluarga Mendukung Program Ini
                        </h4>
                        <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                            Satu kali Anda membagikan program ini, insyaAllah menjadi pembuka jalan donasi dan mengalirkan pahala kebaikan yang berlipat ganda.
                        </p>
                    </div>

                    <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] mr-1">
                            <i data-lucide="share-2" class="w-4 h-4 text-[#94A3B8]"></i>
                            <span>Bagikan:</span>
                        </span>

                        <a href="https://api.whatsapp.com/send?text={{ $programShareText }}"
                            target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold shadow-xs transition-colors">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($programShareUrl) }}"
                            target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#1877F2] hover:bg-[#1465d8] text-white text-xs font-bold shadow-xs transition-colors">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>

                        <a href="https://twitter.com/intent/tweet?text={{ rawurlencode('Mari bantu program: ' . $program->title) }}&url={{ rawurlencode($programShareUrl) }}"
                            target="_blank" rel="noopener noreferrer" title="Bagikan ke X"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#0F172A] hover:bg-black text-white text-xs font-bold shadow-xs transition-colors">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                            <span>X</span>
                        </a>

                        <button type="button" onclick="copyCurrentUrl()" id="btnCopyLinkBottom"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-white hover:bg-[#EDF6F8] border border-[#CBD5E1] text-[#334155] hover:text-[#077A97] hover:border-[#78B7C6] text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span id="btnCopyLabelBottom">Salin Link</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 2: KABAR TERBARU -->
            <div id="tab-kabar" class="tab-content hidden space-y-4">
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3">
                        <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">Perkembangan Terkini Program</h3>
                        <span class="text-xs text-[#64748B] font-medium">Update Resmi Relawan</span>
                    </div>

                    @if($articles->isEmpty())
                        <div class="p-8 text-center bg-[#F8FAFC] rounded border border-dashed border-[#CBD5E1] space-y-2">
                            <div class="w-12 h-12 rounded-full bg-[#EDF6F8] text-[#077A97] flex items-center justify-center mx-auto mb-2">
                                <i data-lucide="newspaper" class="w-6 h-6"></i>
                            </div>
                            <h4 class="text-sm font-bold text-[#0F172A]">Belum Ada Kabar Penyaluran Khusus</h4>
                            <p class="text-xs text-[#475569] max-w-md mx-auto leading-[1.625]">
                                Penghimpunan donasi untuk program <strong>{{ $program->title }}</strong> saat ini masih berlangsung. Tim relawan Gerak Sedekah Cilacap akan membagikan dokumentasi dan perkembangan penyaluran di sini segera setelah bantuan diserahkan ke penerima manfaat.
                            </p>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($articles as $article)
                                <div class="relative pl-6 border-l-2 border-[#D4EAEF] space-y-2.5 group">
                                    <div class="absolute -left-1.5 top-1.5 w-3 h-3 rounded-full bg-[#077A97] group-hover:scale-125 transition-transform"></div>
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] text-[#64748B]">
                                        <span class="font-bold text-[#077A97] uppercase tracking-wider">{{ $article->category }}</span>
                                        @if($article->location)
                                            <span>&bull;</span>
                                            <span class="flex items-center gap-1 text-[#334155] font-medium">
                                                <i data-lucide="map-pin" class="w-3 h-3 text-[#64748B]"></i>
                                                {{ $article->location }}
                                            </span>
                                        @endif
                                        <span>&bull;</span>
                                        <span>{{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}</span>
                                    </div>

                                    <h4 class="text-sm sm:text-base font-bold text-[#0F172A] group-hover:text-[#077A97] transition-colors">
                                        <a href="{{ route('news.show', $article->slug) }}" class="hover:underline">
                                            {{ $article->title }}
                                        </a>
                                    </h4>

                                    @if($article->thumbnail)
                                        <div class="my-2.5 max-w-md rounded overflow-hidden border border-[#E2E8F0] shadow-xs">
                                            <a href="{{ route('news.show', $article->slug) }}">
                                                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300">
                                            </a>
                                        </div>
                                    @endif

                                    <p class="text-xs text-[#475569] leading-[1.625]">
                                        {{ $article->excerpt ?: Str::limit(strip_tags($article->content), 180) }}
                                    </p>

                                    <div class="pt-1">
                                        <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#077A97] hover:text-[#095E70] hover:underline">
                                            <span>Baca Dokumentasi Lengkap</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- TAB 3: DAFTAR DONATUR & DOA -->
            <div id="tab-donatur" class="tab-content hidden space-y-4">
                <div class="bg-white rounded border border-[#E2E8F0] p-6 sm:p-8 shadow-xs">
                    @include('public.partials.donor-list', [
                        'donations' => $donations,
                        'totalDonors' => $totalDonors,
                        'listId' => 'program-donor-list',
                        'perPage' => 5,
                        'shareTitle' => $program->title,
                        'shareUrl' => $programShareUrl,
                        'emptySubtitle' => 'Mari jadi donatur pertama untuk program kebaikan ini!',
                    ])
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Sidebar Sticky Informasi Program & Rekening Lembaga -->
        <div class="lg:col-span-5 sticky top-36 space-y-5">
            <!-- Box Spesifikasi Informasi Program -->
            <div class="bg-white rounded border border-[#E2E8F0] shadow-xs p-6 space-y-3">
                <h4 class="text-sm font-bold text-[#0F172A] tracking-tight">
                    Informasi Penyaluran Program
                </h4>

                <div class="divide-y divide-[#E2E8F0] text-xs">
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-[#64748B]">Kategori</span>
                        <span class="font-semibold text-[#0F172A]">{{ $program->category ?? 'Sosial' }}</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-[#64748B]">Lokasi Penyaluran</span>
                        <span class="font-semibold text-[#0F172A]">Kabupaten Cilacap</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-[#64748B]">Waktu Penyaluran</span>
                        <span class="font-semibold text-[#0F172A]">Berkala / Menyesuaikan Kebutuhan</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-[#64748B]">Pelaksana</span>
                        <span class="font-bold text-[#077A97]">Gerak Sedekah Cilacap</span>
                    </div>
                </div>
            </div>

            <!-- Rekening Resmi GSC Mini Card -->
            <div class="bg-[#F1F6F7] rounded border border-[#E2E8F0] p-5 space-y-3">
                <h4 class="text-xs font-bold text-[#0F172A] uppercase tracking-[0.05em]">
                    Rekening Resmi GSC
                </h4>
                <div class="space-y-2 text-xs">
                    @foreach($bankAccounts as $acc)
                        <div class="p-3 rounded bg-white border border-[#E2E8F0] shadow-2xs">
                            <span class="font-bold text-[#0F172A] block text-xs">{{ $acc->bank_name }}</span>
                            <span class="font-mono text-[#077A97] font-bold text-sm block">{{ $acc->account_number }}</span>
                            <span class="text-[11px] text-[#64748B] block">a.n. {{ $acc->account_name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-[#077A97]', 'text-[#077A97]', 'font-bold');
            btn.classList.add('border-transparent', 'text-[#64748B]');
        });

        const targetTab = document.getElementById(tabId);
        if (targetTab) {
            targetTab.classList.remove('hidden');
        }

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('border-transparent', 'text-[#64748B]');
            activeBtn.classList.add('border-[#077A97]', 'text-[#077A97]', 'font-bold');
        }
    }

    function copyCurrentUrl() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const labelTop = document.getElementById('btnCopyLabel');
            const labelBottom = document.getElementById('btnCopyLabelBottom');

            if (labelTop) labelTop.innerText = 'Tersalin!';
            if (labelBottom) labelBottom.innerText = 'Tersalin!';

            setTimeout(() => {
                if (labelTop) labelTop.innerText = 'Salin Link';
                if (labelBottom) labelBottom.innerText = 'Salin Link';
            }, 2000);
        });
    }
</script>
@endpush
@endsection
