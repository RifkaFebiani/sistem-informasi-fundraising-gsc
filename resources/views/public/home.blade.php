@extends('layouts.public')

@section('title', 'Beranda - Gerak Sedekah Cilacap')

@section('content')
<!-- Hero Section Slider (Full-Width ala Dompet Dhuafa) -->
@php
    $yatimProgram = $programs->first(fn($p) => $p->slug === 'sedekah-beras-santri' || str_contains(strtolower($p->title), 'yatim')) 
        ?? $programs->firstWhere('id', 2);
    $lansiaProgram = $programs->first(fn($p) => $p->slug === 'bahagiakan-lansia' || str_contains(strtolower($p->title), 'lansia')) 
        ?? $programs->firstWhere('id', 6);

    $heroSlides = [
        [
            'badge' => 'Program Sahabat Yatim GSC',
            'title' => 'Bahagiakan Sahabat Yatim',
            'headline_small' => 'Hadirkan Senyum dan Harapan Terbaik untuk Mereka',
            'description' => 'Bersama Gerak Sedekah Cilacap, mari raih keberkahan dengan menyisihkan sebagian rezeki untuk memenuhi kebutuhan pangan, perlengkapan ibadah, dan pendidikan anak-anak yatim dhuafa di Cilacap.',
            'image' => asset('images/hero_sahabat_yatim.jpg'),
            'alt' => 'Penyaluran bantuan program Bahagiakan Sahabat Yatim GSC',
            'donate_url' => $yatimProgram ? route('donation.form.program', $yatimProgram->slug) : route('programs.index'),
            'detail_url' => $yatimProgram ? route('programs.detail', $yatimProgram->slug) : route('programs.index'),
            'program_title' => $yatimProgram?->title ?? 'Bahagiakan Sahabat Yatim',
            'target' => $yatimProgram?->target_amount,
            'collected' => $yatimProgram?->collected_amount,
            'progress' => $yatimProgram?->progress_percentage,
        ],
        [
            'badge' => 'Program Kepedulian Lansia Dhuafa',
            'title' => 'Bahagiakan Lansia Dhuafa',
            'headline_small' => 'Temani Hari Tua Mereka dengan Kepedulian Nyata',
            'description' => 'Bantu para lansia dhuafa dan sebatang kara agar dapat menjalani hari tua dengan lebih layak, tenang, dan bahagia melalui bantuan sembako rutin serta santunan kebutuhan hidup.',
            'image' => asset('images/hero_bahagiakan_lansia.jpg'),
            'alt' => 'Penyaluran bantuan program Bahagiakan Lansia GSC',
            'donate_url' => $lansiaProgram ? route('donation.form.program', $lansiaProgram->slug) : route('programs.index'),
            'detail_url' => $lansiaProgram ? route('programs.detail', $lansiaProgram->slug) : route('programs.index'),
            'program_title' => $lansiaProgram?->title ?? 'Bahagiakan Lansia',
            'target' => $lansiaProgram?->target_amount,
            'collected' => $lansiaProgram?->collected_amount,
            'progress' => $lansiaProgram?->progress_percentage,
        ],
    ];
@endphp

<section id="hero-slider" class="relative w-full bg-slate-950 overflow-hidden select-none rounded-none">
    <!-- Slide Container (460px mobile / 500px tablet / 580px desktop) -->
    <div class="relative w-full min-h-[460px] sm:min-h-[500px] lg:min-h-[580px] flex items-center">
        @foreach($heroSlides as $index => $slide)
            <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                 data-slide-index="{{ $index }}">
                
                <!-- Background Image Penuh (Full Bleed) -->
                <img src="{{ $slide['image'] }}"
                     alt="{{ $slide['alt'] }}"
                     class="absolute inset-0 w-full h-full object-cover object-center">

                <!-- Overlay Gelap 2 Lapis Resmi Design System -->
                <div class="absolute inset-0 pointer-events-none" style="background: rgba(0, 0, 0, 0.25);"></div>
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.40), transparent);"></div>

                <!-- Konten Teks & Tombol Aksi -->
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 w-full h-full flex flex-col justify-center pt-24 pb-14 sm:pt-28 sm:pb-16">
                    <div class="max-w-2xl space-y-4 sm:space-y-5 text-white">

                        <!-- Editorial Eyebrow Resmi (32px x 2px #FBBF24 + #FCD34D) -->
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#FCD34D]">
                                {{ $slide['badge'] }}
                            </span>
                        </div>

                        <!-- Hero Headline (30px / 48px / 60px | 900 | -0.03em | 1.15) -->
                        <h1 class="text-[30px] sm:text-[48px] lg:text-[60px] font-black tracking-[-0.03em] text-white leading-[1.15]"
                            style="text-shadow: 0 2px 14px rgba(0,0,0,0.4);">
                            {{ $slide['title'] }}
                        </h1>

                        <!-- Hero Subtitle -->
                        <p class="text-xs sm:text-sm lg:text-[17px] text-white/90 leading-[1.625] font-medium max-w-xl"
                           style="text-shadow: 0 1px 6px rgba(0,0,0,0.4);">
                            {{ $slide['description'] }}
                        </p>

                        <!-- Dua Tombol Aksi Berdampingan (Outline Putih + Primary Solid #077A97) -->
                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a href="{{ $slide['donate_url'] }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded border-[1.5px] border-white/85 bg-black/20 hover:bg-white/15 backdrop-blur-xs text-white font-bold text-xs sm:text-[13px] uppercase tracking-[0.05em] transition-all">
                                Donasi Sekarang
                            </a>
                            <a href="{{ $slide['detail_url'] }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-[13px] uppercase tracking-[0.05em] shadow-lg transition-all">
                                Lihat Detail Program
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tombol Panah Navigasi Slider -->
    <div class="absolute right-4 sm:right-8 bottom-6 sm:bottom-8 z-20 flex items-center gap-2">
        <button type="button"
                id="hero-slider-prev"
                aria-label="Slide Sebelumnya"
                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all hover:scale-105 active:scale-95 shadow-md">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>

        <button type="button"
                id="hero-slider-next"
                aria-label="Slide Selanjutnya"
                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all hover:scale-105 active:scale-95 shadow-md">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Indikator Titik (Dots) di Bawah Tengah -->
    <div class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2" id="hero-slider-dots">
        @foreach($heroSlides as $index => $slide)
            <button type="button"
                    class="hero-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-8 bg-[#78B7C6]' : 'w-2.5 bg-white/50 hover:bg-white/80' }}"
                    data-dot-index="{{ $index }}"
                    aria-label="Menuju ke slide {{ $index + 1 }} ({{ $slide['title'] }})">
            </button>
        @endforeach
    </div>
</section>

<!-- Bagian Pilih Kebaikanmu (Latar Putih #FFFFFF) -->
<section class="bg-white pt-12 pb-4 rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-4">
        <div class="space-y-1.5">
            <div class="flex items-center gap-3">
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">Kategori Program</span>
            </div>
            <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                Pilih Kebaikanmu
            </h2>
        </div>

        <div class="flex items-center gap-2.5 sm:gap-3 overflow-x-auto pb-1 text-xs sm:text-sm">
            <button type="button" onclick="filterPrograms('semua')"
                id="btn-cat-semua"
                class="category-filter-btn px-5 sm:px-6 py-2.5 rounded font-bold transition-all bg-[#077A97] text-white shadow-xs whitespace-nowrap">
                Semua
            </button>

            @php
                $officialPillars = ['Sedekah', 'Pendidikan', 'Dakwah', 'Kesehatan', 'Sosial Ekonomi', 'Insidental'];
            @endphp

            @foreach($officialPillars as $p)
                <button type="button" onclick="filterPrograms('{{ Str::slug($p) }}')"
                    id="btn-cat-{{ Str::slug($p) }}"
                    class="category-filter-btn px-5 sm:px-6 py-2.5 rounded font-semibold transition-all bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] whitespace-nowrap">
                    {{ $p }}
                </button>
            @endforeach

            @foreach($categories as $cat)
                @if(!in_array(strtolower($cat), ['sedekah', 'pendidikan', 'dakwah', 'kesehatan', 'sosial ekonomi', 'insidental', 'umum']))
                    <button type="button" onclick="filterPrograms('{{ Str::slug($cat) }}')"
                        id="btn-cat-{{ Str::slug($cat) }}"
                        class="category-filter-btn px-5 sm:px-6 py-2.5 rounded font-semibold transition-all bg-white border border-[#E2E8F0] text-[#475569] hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] whitespace-nowrap">
                        {{ $cat }}
                    </button>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Bagian Program Donasi Pilihan (Latar Putih #FFFFFF) -->
<section id="program-donasi" class="bg-white pt-6 pb-16 rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-6">
        <!-- Header Judul + Lihat Semua -->
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                Program Donasi Pilihan
            </h2>
            <a href="{{ route('programs.index') }}" class="text-xs sm:text-sm font-bold text-[#077A97] hover:text-[#095E70] transition-colors inline-flex items-center gap-1 shrink-0">
                <span>Lihat Semua Program</span>
                <span>&rarr;</span>
            </a>
        </div>

        <!-- 1. TAMPILAN DESKTOP & TABLET (>= 640px) -->
        <div class="hidden sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7" id="desktopProgramsGrid">
            @foreach($programs as $program)
                @php
                    $hasTarget = $program->target_amount && $program->target_amount > 0;
                    $barWidth = $hasTarget ? max(4, (int) $program->progress_percentage) : 100;
                    $daysLeft = $program->end_date
                        ? max(0, (int) now()->startOfDay()->diffInDays($program->end_date->copy()->startOfDay(), false))
                        : null;
                @endphp
                <a href="{{ route('programs.detail', $program->slug) }}"
                    class="program-card desktop-program-card bg-white rounded border border-[#E2E8F0] hover:border-[#78B7C6] shadow-[0_2px_12px_rgba(15,23,42,0.05)] hover:shadow-[0_12px_28px_rgba(7,122,151,0.12)] hover:-translate-y-0.5 overflow-hidden flex flex-col justify-between transition-all duration-200 group cursor-pointer"
                    data-category="{{ Str::slug($program->category ?? 'umum') }}">
                    <!-- Foto Program -->
                    <div class="relative aspect-[16/10] bg-[#F8FAFC] overflow-hidden">
                        <img src="{{ $program->banner_url }}"
                            alt="{{ $program->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <!-- Konten Kartu -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-base sm:text-[18px] font-bold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.015em] leading-snug line-clamp-2 transition-colors">
                                {{ $program->title }}
                            </h3>

                            <p class="text-xs sm:text-[13.5px] text-[#475569] line-clamp-2 leading-[1.625]">
                                {{ $program->short_description ?: Str::limit(strip_tags($program->description), 95) }}
                            </p>
                        </div>

                        <div class="space-y-3 pt-2">
                            <!-- Identitas Lembaga GSC -->
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=3" alt="GSC" class="w-5 h-5 object-contain shrink-0">
                                <span class="text-xs font-semibold text-[#334155] truncate">Gerak Sedekah Cilacap</span>
                                <svg class="w-3.5 h-3.5 text-[#077A97] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                            </div>

                            <!-- Progress Bar -->
                            <div class="w-full h-1.5 rounded-full bg-[#EDF6F8] overflow-hidden">
                                <div class="h-full bg-[#077A97] rounded-full transition-all duration-500" style="width: {{ $barWidth }}%"></div>
                            </div>

                            <!-- Terkumpul & Sisa Hari -->
                            <div class="flex items-end justify-between gap-2">
                                <div>
                                    <span class="block text-[11px] text-[#64748B] font-medium">Terkumpul</span>
                                    <span class="block text-sm font-extrabold text-[#077A97] mt-0.5">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[11px] text-[#64748B] font-medium">{{ $daysLeft !== null ? 'Sisa Hari' : 'Kategori' }}</span>
                                    <span class="block text-sm font-bold text-[#0F172A] mt-0.5">
                                        @if($daysLeft !== null)
                                            {{ $daysLeft > 0 ? $daysLeft : 'Selesai' }}
                                        @else
                                            Rutin
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- 2. TAMPILAN MOBILE (< 640px) -->
        <div class="sm:hidden relative">
            <button type="button" id="mobileProgPrev"
                class="absolute -left-2 top-[175px] -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white shadow-md border border-[#E2E8F0] flex items-center justify-center text-[#334155] hover:text-[#077A97] active:scale-90 transition-all cursor-pointer"
                aria-label="Program Sebelumnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button type="button" id="mobileProgNext"
                class="absolute -right-2 top-[175px] -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white shadow-md border border-[#E2E8F0] flex items-center justify-center text-[#334155] hover:text-[#077A97] active:scale-90 transition-all cursor-pointer"
                aria-label="Program Berikutnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div class="overflow-hidden" id="mobileProgViewport">
                <div class="flex transition-transform duration-300 ease-out" id="mobileProgramsTrack">
                    @foreach($programs as $program)
                        @php
                            $hasTarget = $program->target_amount && $program->target_amount > 0;
                            $barWidth = $hasTarget ? max(4, (int) $program->progress_percentage) : 100;
                            $daysLeft = $program->end_date
                                ? max(0, (int) now()->startOfDay()->diffInDays($program->end_date->copy()->startOfDay(), false))
                                : null;
                        @endphp
                        <a href="{{ route('programs.detail', $program->slug) }}"
                            class="program-card mobile-program-card w-full shrink-0 bg-white rounded border border-[#E2E8F0] shadow-[0_2px_12px_rgba(15,23,42,0.05)] overflow-hidden flex flex-col justify-between transition-all group cursor-pointer"
                            data-category="{{ Str::slug($program->category ?? 'umum') }}">
                            <div class="relative aspect-[16/10] bg-[#F8FAFC] overflow-hidden">
                                <img src="{{ $program->banner_url }}"
                                    alt="{{ $program->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <h3 class="text-base font-bold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.015em] leading-snug line-clamp-2 transition-colors">
                                        {{ $program->title }}
                                    </h3>

                                    <p class="text-xs text-[#475569] line-clamp-2 leading-[1.625]">
                                        {{ $program->short_description ?: Str::limit(strip_tags($program->description), 95) }}
                                    </p>
                                </div>

                                <div class="space-y-3 pt-2">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=3" alt="GSC" class="w-5 h-5 object-contain shrink-0">
                                        <span class="text-xs font-semibold text-[#334155] truncate">Gerak Sedekah Cilacap</span>
                                        <svg class="w-3.5 h-3.5 text-[#077A97] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>

                                    <div class="w-full h-1.5 rounded-full bg-[#EDF6F8] overflow-hidden">
                                        <div class="h-full bg-[#077A97] rounded-full transition-all duration-500" style="width: {{ $barWidth }}%"></div>
                                    </div>

                                    <div class="flex items-end justify-between gap-2">
                                        <div>
                                            <span class="block text-[11px] text-[#64748B] font-medium">Terkumpul</span>
                                            <span class="block text-sm font-extrabold text-[#077A97] mt-0.5">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-[11px] text-[#64748B] font-medium">{{ $daysLeft !== null ? 'Sisa Hari' : 'Kategori' }}</span>
                                            <span class="block text-sm font-bold text-[#0F172A] mt-0.5">
                                                @if($daysLeft !== null)
                                                    {{ $daysLeft > 0 ? $daysLeft : 'Selesai' }}
                                                @else
                                                    Rutin
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-center gap-1.5 pt-4" id="mobileProgDots"></div>

            <div class="text-center pt-3">
                <a href="{{ route('programs.index') }}"
                    class="inline-flex items-center justify-center gap-2 w-full py-3 px-5 rounded bg-white border-[1.5px] border-[#077A97] text-[#077A97] hover:bg-[#EDF6F8] font-bold text-xs uppercase tracking-[0.05em] transition-colors shadow-xs">
                    <span>Lihat Semua Program Donasi</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Statistik Capaian (Statement Banner: Dominan #077A97 + Diagonal Stripes Halus) -->
<section id="statistik-capaian" class="relative bg-statement text-white py-12 sm:py-16 rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-3 divide-x divide-white/20 text-center">
            <!-- Kolom 1: Total Campaign -->
            <div class="px-2 sm:px-6 flex flex-col items-center justify-center space-y-2 sm:space-y-3">
                <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full bg-white/15 border border-white/20 flex items-center justify-center">
                    <i data-lucide="heart-handshake" class="w-5 h-5 sm:w-7 sm:h-7 text-white"></i>
                </div>
                <div class="text-lg sm:text-3xl lg:text-4xl font-black tracking-[-0.025em] text-white leading-none">
                    {{ number_format($totalCampaigns, 0, ',', '.') }}
                </div>
                <div class="text-[10px] sm:text-xs font-bold text-[#D4EAEF] tracking-[0.14em] uppercase">
                    Campaign
                </div>
            </div>

            <!-- Kolom 2: Total Donasi Terkumpul -->
            <div class="px-2 sm:px-6 flex flex-col items-center justify-center space-y-2 sm:space-y-3">
                <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full bg-white/15 border border-white/20 flex items-center justify-center">
                    <i data-lucide="banknote" class="w-5 h-5 sm:w-7 sm:h-7 text-white"></i>
                </div>
                <div class="text-sm sm:text-2xl lg:text-4xl font-black tracking-[-0.025em] text-white leading-none">
                    <span class="text-[10px] sm:text-sm lg:text-lg font-bold text-[#78B7C6] mr-0.5 sm:mr-1">Rp</span>{{ number_format($totalCollected, 0, ',', '.') }}
                </div>
                <div class="text-[10px] sm:text-xs font-bold text-[#D4EAEF] tracking-[0.14em] uppercase">
                    Donasi Terkumpul
                </div>
            </div>

            <!-- Kolom 3: Transaksi Campaign -->
            <div class="px-2 sm:px-6 flex flex-col items-center justify-center space-y-2 sm:space-y-3">
                <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full bg-white/15 border border-white/20 flex items-center justify-center">
                    <i data-lucide="receipt" class="w-5 h-5 sm:w-7 sm:h-7 text-white"></i>
                </div>
                <div class="text-lg sm:text-3xl lg:text-4xl font-black tracking-[-0.025em] text-white leading-none">
                    {{ number_format($totalDonationsCount, 0, ',', '.') }}
                </div>
                <div class="text-[10px] sm:text-xs font-bold text-[#D4EAEF] tracking-[0.14em] uppercase">
                    Transaksi Campaign
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Highlight Kabar Penyaluran (Latar Selang-Seling #F1F6F7) -->
<section id="kabar-penyaluran" class="py-16 bg-[#F1F6F7] border-t border-[#E2E8F0] rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8">
        <!-- Header Judul & Link Lihat Semua -->
        <div class="flex items-end justify-between gap-4 pb-3 border-b border-[#E2E8F0]">
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">Transparansi Penyaluran</span>
                </div>
                <h2 class="text-2xl sm:text-[32px] font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                    Kabar <span class="text-[#077A97]">Penyaluran</span>
                </h2>
            </div>
            <a href="{{ route('news.index') }}" class="text-xs sm:text-sm font-bold text-[#077A97] hover:text-[#095E70] transition-colors inline-flex items-center gap-1 shrink-0">
                <span>Lihat Semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        <!-- Grid 4 Kartu Berita / Kisah Penyaluran -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($articles as $article)
                <div class="group bg-white rounded border border-[#E2E8F0] hover:border-[#78B7C6] shadow-xs hover:shadow-md overflow-hidden flex flex-col justify-between transition-all">
                    <a href="{{ route('news.show', $article->slug) }}" class="block overflow-hidden aspect-[16/10] bg-[#F8FAFC]">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </a>

                    <div class="p-4 space-y-2 flex-1 flex flex-col justify-between">
                        <div class="space-y-1.5">
                            <h3 class="text-sm sm:text-[15px] font-bold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.015em] transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('news.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-[#475569] line-clamp-2 leading-[1.625]">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                        <span class="text-[11px] text-[#64748B] font-medium block pt-2 border-t border-[#F1F6F7]">
                            {{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Bagian Rekening Transfer Resmi GSC (Latar Putih #FFFFFF + Statement Container 18px) -->
<section class="py-16 bg-white rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="bg-[#F1F6F7] rounded-statement border border-[#E2E8F0] shadow-sm p-6 sm:p-10 lg:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                
                <!-- Sisi Kiri: Edukasi, Keamanan, & CTA WhatsApp (5 Kolom) -->
                <div class="lg:col-span-5 space-y-5 text-left">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                            Keamanan Donasi Resmi
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                            Rekening Transfer Resmi Yayasan GSC
                        </h2>
                        <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
                            Untuk menjaga keaslian dan amanah sedekah Anda, penyaluran manual hanya ditransfer ke rekening resmi atas nama <strong class="text-[#0F172A]">Yayasan Gerak Sedekah Cilacap</strong>.
                        </p>
                    </div>

                    <!-- Poin Keamanan -->
                    <div class="space-y-2.5 text-xs sm:text-[13px] text-[#334155] pt-1">
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-[#EDF6F8] border border-[#D4EAEF] text-[#059669] flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </div>
                            <span>Rekening berbadan hukum sah dan terdaftar resmi perbankan syariah &amp; nasional.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-[#EDF6F8] border border-[#D4EAEF] text-[#059669] flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </div>
                            <span>Waspada penipuan yang mengatasnamakan perorangan/rekening pribadi selain nama yayasan.</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama -->
                    <div class="pt-2 space-y-3">
                        <a href="{{ route('donation.form') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-[13px] uppercase tracking-[0.05em] shadow-sm transition-all w-full sm:w-auto">
                            <span>Donasi Sekarang Lewat Website</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>

                        <p class="text-xs text-[#64748B]">
                            Butuh bantuan atau ingin konfirmasi manual? 
                            <a href="https://wa.me/6285701223333?text={{ rawurlencode("Assalamu'alaikum Warahmatullahi Wabarakatuh Admin GSC, saya ingin bertanya seputar rekening dan penyaluran donasi melalui Gerak Sedekah Cilacap.") }}"
                                target="_blank"
                                class="text-[#077A97] hover:text-[#095E70] font-semibold hover:underline inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 fill-current text-[#25D366] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                </svg>
                                <span>Hubungi Layanan WhatsApp GSC</span>
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Sisi Kanan: Kartu 4 Rekening Kompak & Rapi (7 Kolom) -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded border border-[#E2E8F0] shadow-md overflow-hidden max-w-xl mx-auto lg:max-w-none">
                        
                        <!-- List 4 Rekening Bank -->
                        <div class="p-6 sm:p-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($bankAccounts as $bank)
                                <div class="p-4 rounded bg-[#F8FAFC] border border-[#E2E8F0] hover:border-[#78B7C6] hover:bg-white transition-all group flex flex-col justify-between space-y-3">
                                    <!-- Baris Atas: Logo Bank & Nama -->
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="h-9 w-20 flex items-center justify-start overflow-hidden">
                                            @if($bank->logo_url)
                                                <img src="{{ $bank->logo_url }}" alt="Logo {{ $bank->short_name }}" class="max-h-full max-w-full object-contain">
                                            @else
                                                <i data-lucide="building-2" class="w-6 h-6 text-[#077A97]"></i>
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">
                                            {{ $bank->short_name }}
                                        </span>
                                    </div>

                                    <!-- Baris Bawah: Nomor Rekening & Tombol Salin Kompak -->
                                    <div class="pt-2 border-t border-[#E2E8F0] flex items-center justify-between gap-2">
                                        <span class="font-mono font-bold text-[#0F172A] text-sm select-all truncate" title="{{ $bank->account_number }}">
                                            {{ $bank->account_number }}
                                        </span>
                                        <button type="button"
                                            onclick="copyAccountNumber(this, '{{ preg_replace('/[^0-9]/', '', $bank->account_number) }}')"
                                            title="Salin Nomor Rekening"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#EDF6F8] hover:bg-[#D4EAEF] border border-[#D4EAEF] text-[#077A97] text-[11px] font-bold transition-colors cursor-pointer shrink-0">
                                            <i data-lucide="copy" class="w-3 h-3 text-[#077A97]"></i>
                                            <span class="copy-btn-text">Salin</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pita Bawah Solid #077A97: a.n. Yayasan Gerak Sedekah Cilacap -->
                        <div class="bg-[#077A97] text-white py-3.5 px-6 text-center">
                            <p class="text-xs sm:text-sm font-bold tracking-wide">
                                a.n. Yayasan Gerak Sedekah Cilacap
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Script Filter Kategori Beranda & Hero Slider -->
@push('scripts')
<script>
    // Controller Carousel Mobile Program Donasi (Khusus Layar HP < 640px Sesuai Gambar 1)
    let mobileProgIndex = 0;

    function getVisibleMobileCards() {
        const cards = document.querySelectorAll('.mobile-program-card');
        return Array.from(cards).filter(c => c.style.display !== 'none');
    }

    function renderMobileProgDots() {
        if (window.innerWidth >= 640) return;

        const dotsContainer = document.getElementById('mobileProgDots');
        const prevBtn = document.getElementById('mobileProgPrev');
        const nextBtn = document.getElementById('mobileProgNext');
        if (!dotsContainer) return;

        const visibleCards = getVisibleMobileCards();
        dotsContainer.innerHTML = '';

        if (visibleCards.length <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
            dotsContainer.style.display = 'none';
            return;
        } else {
            if (prevBtn) prevBtn.style.display = '';
            if (nextBtn) nextBtn.style.display = '';
            dotsContainer.style.display = 'flex';
        }

        visibleCards.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Program ke-' + (idx + 1));
            dot.className = (idx === mobileProgIndex)
                ? 'w-7 h-2 rounded-full bg-[#077A97] transition-all duration-300'
                : 'w-2 h-2 rounded-full bg-slate-300 hover:bg-slate-400 transition-all duration-300 cursor-pointer';
            dot.addEventListener('click', () => {
                goToMobileSlide(idx);
            });
            dotsContainer.appendChild(dot);
        });
    }

    function updateMobileSlider() {
        if (window.innerWidth >= 640) return;

        const track = document.getElementById('mobileProgramsTrack');
        if (!track) return;

        const visibleCards = getVisibleMobileCards();
        if (visibleCards.length === 0) return;

        if (mobileProgIndex >= visibleCards.length) {
            mobileProgIndex = visibleCards.length - 1;
        }
        if (mobileProgIndex < 0) {
            mobileProgIndex = 0;
        }

        track.style.transform = `translateX(-${mobileProgIndex * 100}%)`;

        const dotsContainer = document.getElementById('mobileProgDots');
        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('button');
            dots.forEach((dot, idx) => {
                if (idx === mobileProgIndex) {
                    dot.className = 'w-7 h-2 rounded-full bg-[#077A97] transition-all duration-300';
                } else {
                    dot.className = 'w-2 h-2 rounded-full bg-slate-300 hover:bg-slate-400 transition-all duration-300 cursor-pointer';
                }
            });
        }
    }

    function goToMobileSlide(idx) {
        mobileProgIndex = idx;
        updateMobileSlider();
    }

    function nextMobileSlide() {
        const visibleCards = getVisibleMobileCards();
        if (visibleCards.length <= 1) return;
        mobileProgIndex = (mobileProgIndex + 1) % visibleCards.length;
        updateMobileSlider();
    }

    function prevMobileSlide() {
        const visibleCards = getVisibleMobileCards();
        if (visibleCards.length <= 1) return;
        mobileProgIndex = (mobileProgIndex - 1 + visibleCards.length) % visibleCards.length;
        updateMobileSlider();
    }

    function filterPrograms(category) {
        const desktopCards = document.querySelectorAll('.desktop-program-card');
        const mobileCards = document.querySelectorAll('.mobile-program-card');
        const buttons = document.querySelectorAll('.category-filter-btn');

        buttons.forEach(btn => {
            btn.classList.remove('bg-[#077A97]', 'text-white', 'shadow-xs');
            btn.classList.add('bg-white', 'border', 'border-[#E2E8F0]', 'text-[#475569]');
        });

        const activeBtn = document.getElementById('btn-cat-' + category);
        if (activeBtn) {
            activeBtn.classList.remove('bg-white', 'border', 'border-[#E2E8F0]', 'text-[#475569]');
            activeBtn.classList.add('bg-[#077A97]', 'text-white', 'shadow-xs');
        }

        const filterFn = (card) => {
            const cardCat = (card.getAttribute('data-category') || '').toLowerCase();
            if (category === 'semua' || cardCat.includes(category) || category.includes(cardCat)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        };

        desktopCards.forEach(filterFn);
        mobileCards.forEach(filterFn);

        mobileProgIndex = 0;
        renderMobileProgDots();
        updateMobileSlider();
    }

    // Hero Slider ala Dompet Dhuafa
    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.getElementById('hero-slider');
        if (!slider) return;

        const slides = slider.querySelectorAll('.hero-slide');
        const dots = slider.querySelectorAll('.hero-dot');
        const prevBtn = document.getElementById('hero-slider-prev');
        const nextBtn = document.getElementById('hero-slider-next');

        if (slides.length <= 1) return;

        let currentIndex = 0;
        let slideInterval = null;
        const totalSlides = slides.length;

        function showSlide(index) {
            currentIndex = (index + totalSlides) % totalSlides;

            slides.forEach((slide, i) => {
                if (i === currentIndex) {
                    slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                    slide.classList.add('opacity-100', 'z-10');
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                }
            });

            dots.forEach((dot, i) => {
                if (i === currentIndex) {
                    dot.classList.remove('w-2.5', 'bg-white/50');
                    dot.classList.add('w-8', 'bg-[#78B7C6]');
                } else {
                    dot.classList.remove('w-8', 'bg-[#78B7C6]');
                    dot.classList.add('w-2.5', 'bg-white/50');
                }
            });
        }

        function nextSlide() {
            showSlide(currentIndex + 1);
        }

        function prevSlide() {
            showSlide(currentIndex - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            slideInterval = setInterval(nextSlide, 6500);
        }

        function stopAutoplay() {
            if (slideInterval) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                startAutoplay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                startAutoplay();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                const targetIdx = parseInt(this.getAttribute('data-dot-index'), 10);
                showSlide(targetIdx);
                startAutoplay();
            });
        });

        // Pause autoplay saat mouse diarahkan ke slider
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);

        // Touch swipe support untuk perangkat layar sentuh / smartphone
        let touchStartX = 0;
        let touchEndX = 0;

        slider.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        slider.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
                startAutoplay();
            }
        }, { passive: true });

        startAutoplay();
    });

    // Inisialisasi Carousel Mobile Program Donasi (Sesuai Referensi Gambar 1)
    document.addEventListener('DOMContentLoaded', function () {
        renderMobileProgDots();
        updateMobileSlider();

        const progPrevBtn = document.getElementById('mobileProgPrev');
        const progNextBtn = document.getElementById('mobileProgNext');

        if (progPrevBtn) progPrevBtn.addEventListener('click', prevMobileSlide);
        if (progNextBtn) progNextBtn.addEventListener('click', nextMobileSlide);

        const progViewport = document.getElementById('mobileProgViewport');
        if (progViewport) {
            let pTouchStartX = 0;
            let pTouchEndX = 0;

            progViewport.addEventListener('touchstart', function (e) {
                pTouchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            progViewport.addEventListener('touchend', function (e) {
                pTouchEndX = e.changedTouches[0].screenX;
                const diff = pTouchStartX - pTouchEndX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) {
                        nextMobileSlide();
                    } else {
                        prevMobileSlide();
                    }
                }
            }, { passive: true });
        }

        window.addEventListener('resize', function () {
            updateMobileSlider();
        });
    });

    // Salin nomor rekening ke clipboard
    function copyAccountNumber(button, text) {
        if (!navigator.clipboard) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        } else {
            navigator.clipboard.writeText(text);
        }

        const label = button.querySelector('.copy-btn-text');
        if (label) {
            const originalText = label.textContent;
            label.textContent = 'Tersalin!';
            button.classList.add('bg-emerald-100', 'text-emerald-800');
            setTimeout(() => {
                label.textContent = originalText;
                button.classList.remove('bg-emerald-100', 'text-emerald-800');
            }, 2000);
        }
    }
</script>
@endpush
@endsection
