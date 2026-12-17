<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gerak Sedekah Cilacap') - Website Fundraising Resmi</title>
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="Yayasan Gerak Sedekah Cilacap (GSC) - Platform resmi penyaluran sedekah, infak, dan program kemanusiaan di Kabupaten Cilacap.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Gerak Sedekah Cilacap">
        <meta property="og:title" content="@yield('title', 'Gerak Sedekah Cilacap') - Website Fundraising Resmi">
        <meta property="og:description" content="Salurkan sedekah dan pantau penyaluran program kebaikan Gerak Sedekah Cilacap secara amanah dan transparan.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/hero_kegiatan_gsc.jpg') }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=gsc2026">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=gsc2026">

    <!-- Google Fonts: Plus Jakarta Sans (300 - 900) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '5px',
                        'DEFAULT': '5px',
                        'md': '5px',
                        'lg': '5px',
                        'xl': '5px',
                        '2xl': '5px',
                        '3xl': '5px',
                        'statement': '18px',
                        'full': '9999px',
                    },
                    colors: {
                        primary: {
                            50: '#EDF6F8',
                            100: '#D4EAEF',
                            200: '#A9D4DF',
                            300: '#78B7C6',
                            400: '#3D9AB1',
                            500: '#0A8AA9',
                            600: '#077A97',
                            700: '#095E70',
                            800: '#074B5A',
                            900: '#053A46',
                            950: '#03252E',
                        },
                        brand: {
                            50: '#EDF6F8',
                            100: '#D4EAEF',
                            200: '#A9D4DF',
                            300: '#78B7C6',
                            400: '#3D9AB1',
                            500: '#0A8AA9',
                            600: '#077A97',
                            700: '#095E70',
                            800: '#074B5A',
                            900: '#053A46',
                            950: '#03252E',
                        },
                        gsc: {
                            blue: '#077A97',
                            navy: '#0F172A',
                            red: '#DC2626',
                            redHover: '#B91C1C',
                            yellow: '#F59E0B',
                            gold: '#FBBF24',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html, body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            letter-spacing: 0.04em;
        }

        /* Statement Card & Banner Highlight (Dominan #077A97 + Diagonal Stripes Halus) */
        .bg-statement {
            background-image:
                repeating-linear-gradient(
                    -45deg,
                    rgba(255, 255, 255, 0.045) 0px,
                    rgba(255, 255, 255, 0.045) 2px,
                    transparent 2px,
                    transparent 14px
                ),
                linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);
        }
        .rounded-statement {
            border-radius: 18px;
        }
        .bg-footer-gsc {
            background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);
        }

        /* Nonaktifkan tombol intip password bawaan Microsoft Edge agar hanya menggunakan ikon mata kustom */
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
        }

        /* Utility Sembunyikan Scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Header Transparan -> Putih Instan (Tanpa Delay Kompilasi Tailwind CDN / Decode Gambar) */
        #publicHeader[data-transparent-hero="true"] {
            background-color: transparent;
            border-bottom: 1px solid transparent;
            transition: background-color 80ms ease, box-shadow 80ms ease, border-color 80ms ease;
        }
        #publicHeader[data-transparent-hero="true"] .header-logo-dark {
            display: none;
        }
        #publicHeader[data-transparent-hero="true"] .header-logo-light {
            display: block;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled {
            background-color: #ffffff;
            border-bottom-color: #E2E8F0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled .header-logo-light {
            display: none;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled .header-logo-dark {
            display: block;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerDesktopNav {
            color: #334155;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled .header-nav-link:hover {
            color: #077A97;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled .header-nav-link[data-active="true"] {
            color: #077A97;
            border-bottom-color: #077A97;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerLoginBtn {
            border-color: #077A97;
            color: #077A97;
            background-color: #FFFFFF;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerLoginBtn:hover {
            background-color: #EDF6F8;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #userDropdownBtn {
            background-color: #F8FAFC;
            color: #0F172A;
            border-color: #E2E8F0;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #mobileNavToggle {
            color: #334155;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerSearchInput {
            background-color: #F8FAFC;
            border-color: #CBD5E1;
            color: #0F172A;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerSearchInput::placeholder {
            color: #64748B;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerSearchInput:focus {
            background-color: #FFFFFF;
            border-color: #077A97;
        }
        #publicHeader[data-transparent-hero="true"].is-scrolled #headerSearchIcon {
            color: #64748B;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800 antialiased">

    @php
        $isHeroTransparent = request()->routeIs('home');
        $activeCategory = strtolower((string) request('category'));
        $isSedekahActive = request()->routeIs('sedekah.*');
        $isWakafActive = request()->routeIs('programs.*') && $activeCategory === 'wakaf';
        $isDonasiActive = request()->routeIs('programs.*') && !$isWakafActive;
    @endphp

    <!-- Header & Navigasi (Gaya Dompet Dhuafa: Logo + Cari Program + 6 Menu + Masuk/Daftar) -->
    <header id="publicHeader"
        data-transparent-hero="{{ $isHeroTransparent ? 'true' : 'false' }}"
        class="{{ $isHeroTransparent ? 'fixed top-0 inset-x-0' : 'sticky top-0 bg-white border-b border-[#E2E8F0] shadow-2xs' }} z-40 rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="flex items-center justify-between gap-4 xl:gap-6 h-20">
                <!-- Kiri: Identitas Resmi GSC + Kolom Pencarian Program -->
                <div class="flex items-center gap-4 xl:gap-6 flex-1 min-w-0">
                    <a href="{{ route('home') }}" class="flex items-center group shrink-0" title="Beranda Gerak Sedekah Cilacap">
                        @if($isHeroTransparent)
                            <img src="{{ asset('images/logo-gsc-official-white.png') }}"
                                 alt="Lembaga Amil Zakat Gerak Sedekah Cilacap"
                                 class="header-logo-light h-10 xl:h-11 w-auto object-contain">
                            <img src="{{ asset('images/logo-gsc-official.webp') }}"
                                 alt="Lembaga Amil Zakat Gerak Sedekah Cilacap"
                                 class="header-logo-dark h-10 xl:h-11 w-auto object-contain">
                        @else
                            <img src="{{ asset('images/logo-gsc-official.webp') }}"
                                 alt="Lembaga Amil Zakat Gerak Sedekah Cilacap"
                                 class="h-10 xl:h-11 w-auto object-contain">
                        @endif
                    </a>

                    <!-- Search Bar Desktop -->
                    <form action="{{ route('programs.index') }}" method="GET" class="hidden lg:block flex-1 max-w-[230px] xl:max-w-[290px]">
                        <div class="relative flex items-center">
                            <button type="submit" aria-label="Cari Program" id="headerSearchIcon"
                                class="absolute left-3.5 flex items-center justify-center transition-colors {{ $isHeroTransparent ? 'text-white/80 hover:text-white' : 'text-[#64748B] hover:text-[#077A97]' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                            <input id="headerSearchInput" type="text" name="q" value="{{ request('q') }}"
                                placeholder="Cari Program"
                                autocomplete="off"
                                class="w-full h-10 pl-10 pr-3.5 rounded text-[13px] border outline-none transition-colors {{ $isHeroTransparent ? 'bg-white/15 border-white/30 text-white placeholder:text-white/75 focus:bg-white/25 focus:border-white/60' : 'bg-[#F8FAFC] border-[#CBD5E1] text-[#0F172A] placeholder:text-[#64748B] focus:bg-white focus:border-[#077A97]' }}">
                        </div>
                    </form>
                </div>

                <!-- Tengah: Navigasi Desktop (Donasi, Zakat, Sedekah, Wakaf, Penyaluran, Status Donasi) -->
                <nav id="headerDesktopNav" class="hidden lg:flex items-center gap-4 xl:gap-5 text-[13px] xl:text-[13.5px] font-semibold whitespace-nowrap shrink-0 {{ $isHeroTransparent ? 'text-white/90' : 'text-[#334155]' }}">
                    <a href="{{ route('programs.index') }}"
                        data-active="{{ $isDonasiActive ? 'true' : 'false' }}"
                        class="header-nav-link py-1.5 transition-colors {{ $isDonasiActive ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                        Donasi
                    </a>

                    <!-- Dropdown Layanan Zakat -->
                    <div class="relative group" id="zakatDropdownContainer">
                        <a href="{{ route('zakat.show', 'penghasilan') }}"
                            data-active="{{ request()->routeIs('zakat.*') ? 'true' : 'false' }}"
                            class="header-nav-link transition-colors inline-flex items-center gap-1 py-1.5 {{ request()->routeIs('zakat.*') ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                            <span>Zakat</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180"></i>
                        </a>
                        
                        <!-- Dropdown Menu (7 Pilihan Layanan Zakat) -->
                        <div class="absolute left-0 top-full pt-1.5 w-64 hidden group-hover:block transition-all duration-150 z-50">
                            <div class="bg-white rounded shadow-xl border border-[#E2E8F0] p-2 space-y-0.5">
                                <a href="{{ route('zakat.show', 'penghasilan') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/penghasilan') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Penghasilan</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Profesi &amp; Gaji Rutin</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'maal') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/maal') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="coins" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Maal</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Harta &amp; Tabungan</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'fitrah') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/fitrah') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="moon-star" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Fitrah</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Zakat Jiwa Ramadhan</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'pertanian') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/pertanian') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="sprout" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Pertanian</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Hasil Panen &amp; Perkebunan</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'emas-perak') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/emas-perak') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="gem" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Emas &amp; Perak</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Logam Mulia Simpanan</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'perdagangan') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/perdagangan') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="store" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Perdagangan</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Usaha &amp; Perniagaan</span>
                                    </div>
                                </a>

                                <a href="{{ route('zakat.show', 'peternakan') }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold text-[#334155] hover:text-[#077A97] hover:bg-[#EDF6F8] transition-colors {{ request()->is('zakat/peternakan') ? 'bg-[#EDF6F8] text-[#077A97] font-bold' : '' }}">
                                    <div class="w-7 h-7 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center shrink-0">
                                        <i data-lucide="paw-print" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <span class="block">Zakat Peternakan</span>
                                        <span class="block text-[10px] text-[#64748B] font-normal">Hewan Ternak (Nisab &amp; Haul)</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('sedekah.index') }}"
                        data-active="{{ $isSedekahActive ? 'true' : 'false' }}"
                        class="header-nav-link py-1.5 transition-colors {{ $isSedekahActive ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                        Sedekah
                    </a>

                    <a href="{{ route('programs.index', ['category' => 'Wakaf']) }}"
                        data-active="{{ $isWakafActive ? 'true' : 'false' }}"
                        class="header-nav-link py-1.5 transition-colors {{ $isWakafActive ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                        Wakaf
                    </a>

                    <a href="{{ route('news.index') }}"
                        data-active="{{ request()->routeIs('news.*') ? 'true' : 'false' }}"
                        class="header-nav-link py-1.5 transition-colors {{ request()->routeIs('news.*') ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                        Penyaluran
                    </a>

                    <a href="{{ route('donation.check') }}"
                        data-active="{{ request()->routeIs('donation.check*') ? 'true' : 'false' }}"
                        class="header-nav-link py-1.5 transition-colors {{ request()->routeIs('donation.check*') ? ($isHeroTransparent ? 'text-white font-bold border-b-2 border-[#78B7C6]' : 'text-[#077A97] font-bold border-b-2 border-[#077A97]') : ($isHeroTransparent ? 'hover:text-white' : 'hover:text-[#077A97]') }}">
                        Status Donasi
                    </a>
                </nav>

                <!-- Kanan: Tombol Masuk & Daftar Header -->
                <div class="hidden lg:flex items-center gap-2 shrink-0">
                    @guest
                        <a href="{{ route('login') }}" id="headerLoginBtn"
                            class="h-10 px-4 xl:px-5 inline-flex items-center justify-center rounded font-bold text-xs uppercase tracking-[0.05em] transition-all text-center {{ $isHeroTransparent ? 'border-[1.5px] border-white/85 text-white hover:bg-white/15' : 'bg-white border-[1.5px] border-[#077A97] text-[#077A97] hover:bg-[#EDF6F8]' }}">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="h-10 px-4 xl:px-5 inline-flex items-center justify-center rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] transition-all shadow-sm text-center">
                            Daftar
                        </a>
                    @else
                        <div class="relative">
                            <button id="userDropdownBtn" type="button"
                                class="h-10 px-3 rounded font-bold text-xs flex items-center gap-2 transition-all cursor-pointer {{ $isHeroTransparent ? 'bg-white/15 hover:bg-white/25 text-white border border-white/25' : 'bg-[#F8FAFC] hover:bg-[#EDF6F8] text-[#0F172A] border border-[#E2E8F0]' }}">
                                <div class="w-6 h-6 rounded-full bg-[#077A97] text-white flex items-center justify-center text-[11px] font-black shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="max-w-[95px] xl:max-w-[115px] truncate">{{ auth()->user()->name }}</span>
                                <i id="userDropdownChevron" data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-80 transition-transform duration-200"></i>
                            </button>
                            <!-- Dropdown Menu (Sistem Klik Bebas Hilang) -->
                            <div id="userDropdownMenu"
                                class="hidden absolute right-0 mt-2 w-52 bg-white border border-[#E2E8F0] rounded shadow-xl py-2 z-50 transition-all">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#334155] hover:bg-[#EDF6F8] hover:text-[#077A97] transition-colors">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#077A97]"></i>
                                        <span>Dashboard Admin</span>
                                    </a>
                                @elseif(auth()->user()->role === 'treasurer')
                                    <a href="{{ route('admin.donations.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#334155] hover:bg-[#EDF6F8] hover:text-[#077A97] transition-colors">
                                        <i data-lucide="wallet" class="w-4 h-4 text-[#077A97]"></i>
                                        <span>Verifikasi Donasi</span>
                                    </a>
                                @else
                                    <a href="{{ route('donor.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#334155] hover:bg-[#EDF6F8] hover:text-[#077A97] transition-colors">
                                        <i data-lucide="history" class="w-4 h-4 text-[#077A97]"></i>
                                        <span>Riwayat Kebaikan</span>
                                    </a>
                                @endif
                                <div class="my-1.5 border-t border-[#E2E8F0]"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#DC2626] hover:bg-red-50 text-left transition-colors cursor-pointer">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <a href="{{ route('donation.form') }}"
                            class="h-10 px-4 inline-flex items-center justify-center rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] transition-all shadow-sm whitespace-nowrap">
                            Donasi
                        </a>
                    @endguest
                </div>

                <!-- Tombol Navigasi Mobile -->
                <button id="mobileNavToggle" type="button" aria-label="Buka Menu"
                    class="lg:hidden p-2 rounded transition-colors shrink-0 {{ $isHeroTransparent ? 'text-white hover:bg-white/15' : 'text-[#334155] hover:bg-[#F1F6F7]' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobileNavContent" class="lg:hidden hidden border-t border-[#E2E8F0] bg-white px-4 py-4 space-y-2.5 shadow-lg">
            <!-- Pencarian Program Mobile -->
            <form action="{{ route('programs.index') }}" method="GET" class="pb-1">
                <div class="relative flex items-center">
                    <button type="submit" aria-label="Cari Program" class="absolute left-3.5 text-[#64748B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Program"
                        class="w-full h-10 pl-10 pr-3.5 rounded bg-[#F8FAFC] border border-[#CBD5E1] text-sm text-[#0F172A] placeholder:text-[#64748B] focus:bg-white focus:border-[#077A97] outline-none">
                </div>
            </form>

            <a href="{{ route('programs.index') }}" class="block py-2 text-sm font-semibold {{ $isDonasiActive ? 'text-[#077A97] font-bold' : 'text-[#334155] hover:text-[#077A97]' }}">
                Donasi
            </a>
            <!-- Zakat Mobile Accordion -->
            <div class="space-y-1">
                <button type="button" onclick="document.getElementById('mobileZakatSubmenu').classList.toggle('hidden'); document.getElementById('mobileZakatChevron').classList.toggle('rotate-180');"
                    class="w-full flex items-center justify-between py-2 text-sm font-semibold text-[#334155] hover:text-[#077A97]">
                    <span class="{{ request()->routeIs('zakat.*') ? 'text-[#077A97] font-bold' : '' }}">Zakat</span>
                    <i id="mobileZakatChevron" data-lucide="chevron-down" class="w-4 h-4 text-[#64748B] transition-transform {{ request()->routeIs('zakat.*') ? 'rotate-180' : '' }}"></i>
                </button>
                <div id="mobileZakatSubmenu" class="{{ request()->routeIs('zakat.*') ? '' : 'hidden' }} pl-3 border-l-2 border-[#78B7C6] space-y-1 my-1">
                    <a href="{{ route('zakat.show', 'penghasilan') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/penghasilan') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Penghasilan
                    </a>
                    <a href="{{ route('zakat.show', 'maal') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/maal') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Maal
                    </a>
                    <a href="{{ route('zakat.show', 'fitrah') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/fitrah') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Fitrah
                    </a>
                    <a href="{{ route('zakat.show', 'pertanian') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/pertanian') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Pertanian
                    </a>
                    <a href="{{ route('zakat.show', 'emas-perak') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/emas-perak') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Emas &amp; Perak
                    </a>
                    <a href="{{ route('zakat.show', 'perdagangan') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/perdagangan') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Perdagangan
                    </a>
                    <a href="{{ route('zakat.show', 'peternakan') }}" class="block py-1.5 text-xs font-medium text-[#475569] hover:text-[#077A97] {{ request()->is('zakat/peternakan') ? 'text-[#077A97] font-bold' : '' }}">
                        • Zakat Peternakan
                    </a>
                </div>
            </div>
            <a href="{{ route('sedekah.index') }}" class="block py-2 text-sm font-semibold {{ $isSedekahActive ? 'text-[#077A97] font-bold' : 'text-[#334155] hover:text-[#077A97]' }}">
                Sedekah
            </a>
            <a href="{{ route('programs.index', ['category' => 'Wakaf']) }}" class="block py-2 text-sm font-semibold {{ $isWakafActive ? 'text-[#077A97] font-bold' : 'text-[#334155] hover:text-[#077A97]' }}">
                Wakaf
            </a>
            <a href="{{ route('news.index') }}" class="block py-2 text-sm font-semibold {{ request()->routeIs('news.*') ? 'text-[#077A97] font-bold' : 'text-[#334155] hover:text-[#077A97]' }}">
                Penyaluran
            </a>
            <a href="{{ route('donation.check') }}" class="block py-2 text-sm font-semibold {{ request()->routeIs('donation.check*') ? 'text-[#077A97] font-bold' : 'text-[#334155] hover:text-[#077A97]' }}">
                Status Donasi
            </a>

            @guest
                <div class="pt-3 border-t border-[#E2E8F0] grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login') }}"
                        class="block text-center py-2.5 rounded bg-white border-[1.5px] border-[#077A97] text-[#077A97] hover:bg-[#EDF6F8] font-bold text-xs uppercase tracking-[0.05em]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="block text-center py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em]">
                        Daftar
                    </a>
                </div>
            @else
                <div class="pt-3 border-t border-[#E2E8F0] space-y-2 text-xs">
                    <div class="text-[#64748B] font-semibold px-1">Masuk sebagai: {{ auth()->user()->name }}</div>
                    <a href="{{ route('donation.form') }}"
                        class="block text-center w-full py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm">
                        Donasi Sekarang
                    </a>
                    @if(auth()->user()->isDonor())
                        <a href="{{ route('donor.dashboard') }}" class="block py-1.5 text-[#077A97] font-bold">
                            Riwayat Donasi Saya
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="block py-1.5 text-[#077A97] font-bold">
                            Dashboard Pengelola
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-1.5 text-[#DC2626] font-semibold">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </header>

    <!-- Notifikasi Sistem (Flash Message) -->
    @if(session('success') || session('warning') || session('info') || (isset($errors) && $errors->any()))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-4 pb-2">
            @if(session('success'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-sm">
                    {{ session('warning') }}
                </div>
            @endif

            @if(session('info'))
                <div class="p-4 rounded-lg bg-blue-50 border border-blue-200 text-blue-900 text-sm">
                    {{ session('info') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Konten Utama Halaman -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Resmi GSC (Dominan #077A97 dengan Gradasi Lembut ke #095E70) -->
    <footer class="bg-footer-gsc text-white/90 pt-14 pb-8 text-sm mt-auto rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                <!-- Kolom 1: Identitas GSC & Sosial Media -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/logo-gsc-official-white.png') }}"
                             alt="Lembaga Amil Zakat Gerak Sedekah Cilacap"
                             class="h-12 sm:h-14 w-auto object-contain">
                    </a>

                    <p class="text-xs sm:text-[13px] text-white/85 leading-relaxed max-w-sm">
                        Lembaga sosial mandiri penghimpun dan penyalur sedekah, infak, serta zakat masyarakat yang berkomitmen membantu kaum dhuafa, yatim, santri, dan layanan kemanusiaan di Cilacap secara profesional dan transparan.
                    </p>

                    <!-- Ikon Sosial Media -->
                    <div class="flex items-center gap-2.5 pt-1">
                        <!-- Instagram -->
                        <a href="https://instagram.com/geraksedekahcilacap" target="_blank" rel="noopener noreferrer"
                           title="Instagram Gerak Sedekah Cilacap"
                           class="w-9 h-9 rounded bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                            </svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://youtube.com" target="_blank" rel="noopener noreferrer"
                           title="YouTube Gerak Sedekah Cilacap"
                           class="w-9 h-9 rounded bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <!-- WhatsApp -->
                        <a href="https://wa.me/6285701223333" target="_blank" rel="noopener noreferrer"
                           title="WhatsApp Admin GSC"
                           class="w-9 h-9 rounded bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Menu Layanan Website -->
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-white">Layanan</h3>
                    <ul class="text-xs space-y-2.5 text-white/85">
                        <li>
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Program Donasi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('zakat.index') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Layanan Zakat</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Kabar Penyaluran</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('donation.check') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Status Donasi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('donation.form') }}" class="inline-flex items-center gap-2 hover:text-white transition-colors">
                                <span class="text-[#78B7C6] font-bold">&rsaquo;</span>
                                <span>Donasi Sekarang</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Hubungi Kami -->
                <div class="lg:col-span-3 space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-white">Hubungi Kami</h3>
                    <ul class="space-y-3.5 text-xs leading-relaxed">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded bg-white/10 border border-white/20 flex items-center justify-center shrink-0 mt-0.5 text-[#78B7C6]">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#78B7C6]">Sekretariat GSC</span>
                                <span class="text-white/90 leading-snug block mt-0.5">Jl. Sulawesi, Perum Puri Tanjung Intan No. B2, Gunungsimping, Cilacap Tengah 53224</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded bg-white/10 border border-white/20 flex items-center justify-center shrink-0 text-[#78B7C6]">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#78B7C6]">WhatsApp Admin</span>
                                <a href="https://wa.me/6285701223333" target="_blank" class="font-bold text-white hover:text-[#78B7C6] transition-colors font-mono block mt-0.5">+62 857-0122-3333</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded bg-white/10 border border-white/20 flex items-center justify-center shrink-0 text-[#78B7C6]">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#78B7C6]">Email Resmi</span>
                                <a href="mailto:geraksedekahcilacap@gmail.com" class="text-white/90 hover:text-white transition-colors break-all block mt-0.5">geraksedekahcilacap@gmail.com</a>
                            </div>
                        </li>
                    </ul>

                    <!-- Jam Layanan Ringkas -->
                    <div class="pt-3 border-t border-[#78B7C6]/30 space-y-1.5 text-[11px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-white/75">Donasi Online</span>
                            <span class="font-bold text-[#FCD34D]">24 Jam Nonstop</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-white/75">Layanan &amp; Verifikasi</span>
                            <span class="font-semibold text-white">08.00 – 16.00 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom 4: Metode Pembayaran -->
                <div class="lg:col-span-3 space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-white">Metode Pembayaran</h3>
                    @php
                        $footerBanks = $footerBankAccounts ?? (\Illuminate\Support\Facades\Schema::hasTable('bank_accounts') ? \App\Models\BankAccount::where('is_active', true)->get() : collect());
                    @endphp
                    <div class="rounded overflow-hidden bg-white/10 backdrop-blur-xs border border-white/20 shadow-lg">
                        <div class="p-3.5 sm:p-4">
                            <div class="grid grid-cols-2 gap-2.5 items-center justify-items-center min-h-[108px]">
                                @forelse($footerBanks as $bank)
                                    <div class="w-full h-11 px-2.5 py-1.5 rounded bg-white/95 hover:bg-white border border-white/30 shadow-2xs flex items-center justify-center transition-all hover:scale-[1.03]"
                                         title="{{ $bank->bank_name }} ({{ $bank->account_number }})">
                                        @if($bank->logo_url)
                                            <img src="{{ $bank->logo_url }}" alt="Logo {{ $bank->short_name }}"
                                                 class="max-h-6 w-auto max-w-[88px] object-contain select-none">
                                        @else
                                            <span class="text-xs font-bold text-[#077A97] tracking-wide">{{ $bank->short_name }}</span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="col-span-2 text-xs text-white/80 text-center py-4">Rekening Resmi GSC</div>
                                @endforelse
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 bg-[#095E70]/60 border-t border-white/15 text-[11px] flex items-center justify-between gap-2">
                            <span class="text-[#FCD34D] font-bold shrink-0">Rekening Resmi</span>
                            <span class="text-white/90 truncate">a.n. Yayasan GSC</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris Bawah: Hak Cipta & Tagline -->
            <div class="pt-6 mt-10 border-t border-[#78B7C6]/30 text-xs text-white/80 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p>&copy; 2026 <strong class="text-white font-bold">Gerak Sedekah Cilacap</strong> — Sistem Fundraising &amp; Donasi Digital. Seluruh hak cipta dilindungi.</p>
                <p class="text-[#78B7C6] font-medium">Bersama berbagi, menebar kebaikan di setiap langkah.</p>
            </div>
        </div>
    </footer>

    <!-- Script Menu Mobile & Scroll Header Transparan -> Putih (Instan 1 Class CSS) -->
    <script>
        const navToggle = document.getElementById('mobileNavToggle');
        const navContent = document.getElementById('mobileNavContent');
        const publicHeader = document.getElementById('publicHeader');

        function applyPublicHeaderState() {
            if (!publicHeader || publicHeader.dataset.transparentHero !== 'true') return;

            const isMobileOpen = navContent && !navContent.classList.contains('hidden');
            const isScrolled = window.scrollY > 10 || isMobileOpen;
            publicHeader.classList.toggle('is-scrolled', isScrolled);
        }

        if (navToggle && navContent) {
            navToggle.addEventListener('click', function () {
                navContent.classList.toggle('hidden');
                applyPublicHeaderState();
            });
        }

        window.addEventListener('scroll', applyPublicHeaderState, { passive: true });
        applyPublicHeaderState();

        // Script Dropdown Profil Akun (Klik Buka & Terkunci Aman)
        const userDropdownBtn = document.getElementById('userDropdownBtn');
        const userDropdownMenu = document.getElementById('userDropdownMenu');
        const userDropdownChevron = document.getElementById('userDropdownChevron');

        if (userDropdownBtn && userDropdownMenu) {
            userDropdownBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = userDropdownMenu.classList.contains('hidden');
                if (isHidden) {
                    userDropdownMenu.classList.remove('hidden');
                    if (userDropdownChevron) userDropdownChevron.style.transform = 'rotate(180deg)';
                } else {
                    userDropdownMenu.classList.add('hidden');
                    if (userDropdownChevron) userDropdownChevron.style.transform = 'rotate(0deg)';
                }
            });

            // Klik di luar area menu untuk menutup
            document.addEventListener('click', function (e) {
                if (!userDropdownMenu.contains(e.target) && !userDropdownBtn.contains(e.target)) {
                    userDropdownMenu.classList.add('hidden');
                    if (userDropdownChevron) userDropdownChevron.style.transform = 'rotate(0deg)';
                }
            });
        }
    </script>
    <!-- Initialize Lucide Icons -->
    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
