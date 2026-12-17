<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F1F6F7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola - Gerak Sedekah Cilacap</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=gsc2026">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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
                        'none': '0px', 'sm': '5px', 'DEFAULT': '5px', 'md': '5px',
                        'lg': '5px', 'xl': '5px', '2xl': '5px', '3xl': '5px', 'full': '9999px',
                    },
                    colors: {
                        primary: {
                            50: '#EDF6F8', 100: '#D4EAEF', 200: '#A9D4DF', 300: '#78B7C6', 400: '#3D9AB1',
                            500: '#0A8AA9', 600: '#077A97', 700: '#095E70', 800: '#074B5A', 900: '#053A46', 950: '#03252E',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        html, body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; letter-spacing: 0.04em; }
        input::-ms-reveal, input::-ms-clear { display: none !important; }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 bg-[#F1F6F7] text-[#334155] font-sans antialiased">
    <div class="w-full max-w-md">
        <!-- Logo and Title -->
        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-block group mb-4">
                <img src="{{ asset('images/logo-gsc-official.webp') }}" alt="Lembaga Amil Zakat Gerak Sedekah Cilacap" class="h-14 sm:h-16 w-auto mx-auto object-contain group-hover:opacity-90 transition-opacity">
            </a>
            <div class="flex items-center justify-center gap-3 mb-2">
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#077A97]">Portal Internal Pengelola</span>
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#0F172A] tracking-[-0.025em]">Dashboard Admin &amp; Bendahara</h1>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-[#E2E8F0] rounded p-7 sm:p-8 shadow-xl shadow-slate-200/50 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#077A97]"></div>

            <h2 class="text-lg font-extrabold text-[#0F172A] mb-1">Masuk ke Sistem</h2>
            <p class="text-xs text-[#64748B] mb-6 leading-[1.625]">Verifikasi manual mutasi dan kelola program fundraising GSC.</p>

            @if(session('info'))
                <div class="mb-5 p-3.5 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs text-[#0F172A] flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-[#077A97] flex-shrink-0"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-5 p-3.5 rounded bg-red-50 border border-red-200 text-xs text-[#DC2626] space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4" autocomplete="off">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                            placeholder="bendahara@gsc.org"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-11 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                        <button type="button" onclick="togglePasswordVisibility('password', this)"
                            class="absolute inset-y-0 right-0 px-3.5 text-[#64748B] hover:text-[#0F172A] flex items-center transition-colors"
                            title="Sandi disembunyikan (klik untuk melihat)">
                            <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-[#475569] hover:text-[#0F172A]">
                        <input type="checkbox" name="remember" class="rounded bg-[#F8FAFC] border-[#CBD5E1] text-[#077A97] focus:ring-[#077A97]/20">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full mt-2 py-3 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all transform active:scale-[0.98]">
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>

            <!-- Development Notice -->
            <div class="mt-6 pt-5 border-t border-[#E2E8F0]">
                <p class="text-[11px] text-[#475569] font-semibold mb-1.5 flex items-center gap-1.5">
                    <i data-lucide="key" class="w-3.5 h-3.5 text-[#077A97]"></i> Akun Pengelola Awal:
                </p>
                <div class="bg-[#F8FAFC] p-2.5 rounded text-[11px] font-mono text-[#475569] space-y-1 border border-[#E2E8F0]">
                    <div>Bendahara: <span class="text-[#077A97] font-bold">bendahara@gsc.org</span> / <span class="text-[#0F172A]">bendahara12345</span></div>
                    <div>Admin: <span class="text-[#077A97] font-bold">admin@gsc.org</span> / <span class="text-[#0F172A]">admin12345</span></div>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-[#64748B] mt-6">
            &copy; {{ date('Y') }} Gerak Sedekah Cilacap. Seluruh hak cipta dilindungi.
        </p>
    </div>

    <script>
        lucide.createIcons();

        // Bersihkan email & password otomatis saat halaman pertama kali dimuat agar input kosong
        function clearLoginInputs() {
            @if(!$errors->any() && !old('email'))
            const emailInput = document.getElementById('email');
            if (emailInput) emailInput.value = '';
            @endif
            @if(!$errors->any())
            const passwordInput = document.getElementById('password');
            if (passwordInput) passwordInput.value = '';
            @endif
        }

        document.addEventListener('DOMContentLoaded', clearLoginInputs);
        window.addEventListener('load', function() {
            clearLoginInputs();
            setTimeout(clearLoginInputs, 50);
            setTimeout(clearLoginInputs, 200);
        });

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
                lucide.createIcons();
            }
        }
    </script>
</body>
</html>
