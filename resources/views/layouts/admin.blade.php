<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F1F6F7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Gerak Sedekah Cilacap</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=gsc2026">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=gsc2026">

    <!-- Google Fonts: Plus Jakarta Sans (300 - 900) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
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
                            yellow: '#F59E0B',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html, body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            letter-spacing: 0.04em;
        }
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
        .rounded-statement { border-radius: 18px; }
        [x-cloak] { display: none !important; }

        /* Nonaktifkan tombol intip password bawaan Microsoft Edge agar tidak terjadi duplikasi icon */
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
        }
    </style>
</head>
<body class="h-full antialiased text-[#334155]">
    <div class="min-h-full flex">
        <!-- Sidebar Desktop (Dominan #077A97 sesuai Design System Resmi) -->
        <aside class="hidden lg:flex lg:flex-col lg:w-72 lg:fixed lg:inset-y-0 bg-[#077A97] border-r border-[#095E70]/40 z-30 shadow-xl">
            <!-- Brand Logo (Logo Resmi GSC) -->
            <div class="flex items-center gap-3 px-6 h-20 bg-[#095E70]/45 border-b border-white/15">
                <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=5" 
                     alt="Logo Gerak Sedekah Cilacap" 
                     class="w-10 h-10 object-contain rounded flex-shrink-0 shadow-sm">
                <div>
                    <h1 class="text-base font-extrabold text-white tracking-wide">
                        GSC Fundraising
                    </h1>
                    <p class="text-xs text-[#D4EAEF] font-medium">Gerak Sedekah Cilacap</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <div class="px-3 pb-2 text-[11px] font-bold tracking-[0.14em] text-[#D4EAEF]/85 uppercase">Menu Utama</div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>

                @php
                    $pendingCount = \App\Models\Donation::where('status', \App\Models\Donation::STATUS_PENDING_VERIFICATION)->count();
                @endphp

                <a href="{{ route('admin.donations.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.donations.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                    <div class="flex items-center gap-3">
                        <i data-lucide="receipt-text" class="w-5 h-5"></i>
                        <span>Transaksi Donasi</span>
                    </div>
                    @if($pendingCount > 0)
                        <span class="px-2 py-0.5 text-xs font-extrabold rounded-full {{ request()->routeIs('admin.donations.*') ? 'bg-[#077A97] text-white' : 'bg-white text-[#077A97]' }} shadow-sm">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.donors.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.donors.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Rekap Donatur</span>
                </a>

                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.programs.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.programs.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                        <i data-lucide="folder-heart" class="w-5 h-5"></i>
                        <span>Program Donasi</span>
                    </a>

                    <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.articles.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                        <i data-lucide="newspaper" class="w-5 h-5"></i>
                        <span>Kabar Penyaluran</span>
                    </a>
                @endif

                <div class="pt-6 px-3 pb-2 text-[11px] font-bold tracking-[0.14em] text-[#D4EAEF]/85 uppercase">Pengaturan</div>

                <a href="{{ route('admin.bank-accounts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.bank-accounts.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                    <i data-lucide="landmark" class="w-5 h-5"></i>
                    <span>Rekening Resmi GSC</span>
                </a>

                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                        <i data-lucide="users-round" class="w-5 h-5"></i>
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif

                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-white text-[#077A97] shadow-md font-bold' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                    <i data-lucide="user-cog" class="w-5 h-5"></i>
                    <span>Profil &amp; Keamanan</span>
                </a>

                <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm font-medium text-[#D4EAEF] hover:bg-white/15 hover:text-white transition-all">
                    <i data-lucide="external-link" class="w-5 h-5"></i>
                    <span>Lihat Web Donatur</span>
                </a>
            </div>

            <!-- User Footer in Sidebar -->
            <div class="p-4 bg-[#095E70]/45 border-t border-white/15">
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.profile.edit') }}" title="Kelola Profil & Kata Sandi" class="flex items-center gap-3 min-w-0 group hover:opacity-95 transition-opacity">
                        <div class="w-10 h-10 rounded-full bg-white/20 border border-white/30 text-white flex items-center justify-center font-bold text-sm group-hover:border-white transition-colors">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate group-hover:text-[#D4EAEF] transition-colors">{{ auth()->user()?->name ?? 'Pengelola GSC' }}</p>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-white/20 text-white border border-white/20">
                                {{ (auth()->user()?->role === 'admin') ? 'Administrator' : 'Bendahara' }}
                            </span>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" title="Keluar dari sistem" class="p-2 text-white/80 hover:text-white hover:bg-white/15 rounded transition-colors">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="lg:pl-72 flex flex-col flex-1 min-w-0">
            <!-- Top Navbar -->
            <header class="sticky top-0 z-20 flex items-center justify-between h-20 px-6 bg-white border-b border-[#E2E8F0] rounded-none">
                <div class="flex items-center gap-4">
                    <!-- Mobile Hamburger -->
                    <button id="mobileMenuBtn" type="button" class="lg:hidden p-2 rounded text-[#475569] hover:bg-[#F1F6F7]">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <div>
                        <h2 class="text-xl font-extrabold text-[#0F172A] tracking-[-0.02em]">@yield('page_title', 'Dashboard')</h2>
                        <p class="text-xs text-[#64748B]">Sistem Fundraising Gerak Sedekah Cilacap</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs text-[#64748B]">{{ now()->translatedFormat('l, d F Y') }}</p>
                        <p class="text-xs font-semibold text-[#334155]">{{ auth()->user()?->email ?? 'admin@gsc.org' }}</p>
                    </div>
                </div>
            </header>

            <!-- Mobile Drawer -->
            <div id="mobileDrawer" class="fixed inset-0 z-40 bg-slate-900/75 backdrop-blur-sm hidden lg:hidden">
                <div class="fixed inset-y-0 left-0 w-72 bg-[#077A97] shadow-2xl flex flex-col">
                    <div class="flex items-center justify-between px-6 h-20 bg-[#095E70]/45 border-b border-white/15">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=5" alt="Logo GSC" class="w-8 h-8 object-contain rounded">
                            <span class="text-sm font-bold text-white">GSC Fundraising</span>
                        </div>
                        <button id="closeMobileMenuBtn" class="text-white/80 hover:text-white p-2">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
                    <div class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i> <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.donations.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.donations.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                            <div class="flex items-center gap-3">
                                <i data-lucide="receipt-text" class="w-5 h-5"></i> <span>Transaksi Donasi</span>
                            </div>
                            @if($pendingCount > 0)
                                <span class="px-2 py-0.5 text-xs font-extrabold rounded-full {{ request()->routeIs('admin.donations.*') ? 'bg-[#077A97] text-white' : 'bg-white text-[#077A97]' }} shadow-sm">
                                    {{ $pendingCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.donors.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.donors.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                            <i data-lucide="users" class="w-5 h-5"></i> <span>Rekap Donatur</span>
                        </a>

                        @if(auth()->user()?->role === 'admin')
                            <a href="{{ route('admin.programs.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.programs.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                                <i data-lucide="folder-heart" class="w-5 h-5"></i> <span>Program Donasi</span>
                            </a>
                            <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.articles.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                                <i data-lucide="newspaper" class="w-5 h-5"></i> <span>Kabar Penyaluran</span>
                            </a>
                        @endif

                        <a href="{{ route('admin.bank-accounts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.bank-accounts.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                            <i data-lucide="landmark" class="w-5 h-5"></i> <span>Rekening Resmi GSC</span>
                        </a>

                        @if(auth()->user()?->role === 'admin')
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                                <i data-lucide="users-round" class="w-5 h-5"></i> <span>Manajemen Pengguna</span>
                            </a>
                        @endif

                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-white text-[#077A97] font-bold shadow-sm' : 'text-white/90 hover:bg-white/15 hover:text-white font-medium' }}">
                            <i data-lucide="user-cog" class="w-5 h-5"></i> <span>Profil &amp; Keamanan</span>
                        </a>

                        <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-sm font-medium text-[#D4EAEF] hover:bg-white/15 hover:text-white transition-all">
                            <i data-lucide="external-link" class="w-5 h-5"></i> <span>Lihat Web Donatur</span>
                        </a>
                    </div>
                    <div class="p-4 bg-[#095E70]/45 border-t border-white/15">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-bold uppercase tracking-[0.05em] text-white bg-[#DC2626] hover:bg-[#B91C1C] rounded transition-colors shadow-sm">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
                <!-- Alerts / Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 flex items-start gap-3 p-4 rounded bg-[#EDF6F8] border border-[#A9D4DF] text-[#095E70] shadow-sm">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                        <div class="flex-1 text-sm font-semibold">{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-6 flex items-start gap-3 p-4 rounded bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-[#F59E0B] mt-0.5 flex-shrink-0"></i>
                        <div class="flex-1 text-sm font-medium">{{ session('warning') }}</div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-6 flex items-start gap-3 p-4 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#0F172A] shadow-sm">
                        <i data-lucide="info" class="w-5 h-5 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                        <div class="flex-1 text-sm font-medium">{{ session('info') }}</div>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="mb-6 p-4 rounded bg-red-50 border border-red-200 text-red-900 shadow-sm">
                        <div class="flex items-center gap-2 mb-2 font-semibold text-sm">
                            <i data-lucide="x-circle" class="w-5 h-5 text-[#DC2626]"></i>
                            <span>Terdapat beberapa kesalahan:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 text-[#DC2626]">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Initialize Lucide Icons & Scripts -->
    <script>
        lucide.createIcons();

        // Mobile drawer handlers
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const closeMobileBtn = document.getElementById('closeMobileMenuBtn');
        const drawer = document.getElementById('mobileDrawer');

        if (mobileBtn && drawer && closeMobileBtn) {
            mobileBtn.addEventListener('click', () => drawer.classList.remove('hidden'));
            closeMobileBtn.addEventListener('click', () => drawer.classList.add('hidden'));
            drawer.addEventListener('click', (e) => {
                if (e.target === drawer) drawer.classList.add('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
