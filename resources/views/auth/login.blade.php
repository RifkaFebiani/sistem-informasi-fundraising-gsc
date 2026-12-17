<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F1F6F7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun - Gerak Sedekah Cilacap</title>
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
<body class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-[#F1F6F7] font-sans text-[#334155] antialiased">
    <div class="sm:mx-auto sm:w-full sm:max-w-md px-4">
        <!-- Logo & Heading -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-block group">
                <img src="{{ asset('images/logo-gsc-official.webp') }}" alt="Lembaga Amil Zakat Gerak Sedekah Cilacap" class="h-14 sm:h-16 w-auto mx-auto object-contain group-hover:opacity-90 transition-opacity">
            </a>
            <h1 class="mt-5 text-2xl font-extrabold text-[#0F172A] tracking-[-0.025em]">Masuk ke Akun</h1>
            <p class="mt-1.5 text-xs text-[#64748B] max-w-xs mx-auto leading-[1.625]">
                Satu pintu masuk untuk Donatur, Bendahara, maupun Administrator GSC.
            </p>
        </div>

        <!-- Login Card -->
        <div class="mt-7 bg-white py-8 px-6 sm:px-8 rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/50 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#077A97]"></div>

            @if(session('success'))
                <div class="mb-5 p-3.5 rounded bg-emerald-50 border border-emerald-200 text-xs text-[#047857] flex items-start gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#059669] flex-shrink-0 mt-0.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-5 p-3.5 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs text-[#0F172A] flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 text-[#077A97] flex-shrink-0 mt-0.5"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-3.5 rounded bg-amber-50 border border-amber-200 text-xs text-[#B45309] flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-[#F59E0B] flex-shrink-0 mt-0.5"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-5 p-3.5 rounded bg-red-50 border border-red-200 text-xs text-[#DC2626] space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-[#DC2626] flex-shrink-0"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4" autocomplete="off">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Alamat Email <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155]">
                            Kata Sandi <span class="text-[#DC2626]">*</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#077A97] hover:text-[#095E70] hover:underline">
                            Lupa kata sandi?
                        </a>
                    </div>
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

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#475569] select-none">
                        <input type="checkbox" name="remember" class="rounded text-[#077A97] focus:ring-[#077A97]/20 border-[#CBD5E1]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full mt-2 py-3 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all transform active:scale-[0.98]">
                    <span>Masuk ke Akun</span>
                </button>
            </form>

            <!-- Register Link Banner -->
            <div class="mt-6 pt-5 border-t border-[#E2E8F0] text-center">
                <p class="text-xs text-[#64748B]">
                    Belum memiliki akun donatur?
                    <a href="{{ route('register') }}" class="font-bold text-[#077A97] hover:text-[#095E70] hover:underline ml-1">
                        Daftar Donatur Sekarang
                    </a>
                </p>
            </div>

            <!-- Development Credentials Helper -->
            <div class="mt-6 pt-4 border-t border-[#E2E8F0]">
                <details class="text-[11px] text-[#64748B] group cursor-pointer">
                    <summary class="font-semibold text-[#475569] hover:text-[#077A97] flex items-center justify-between list-none py-1">
                        <span class="flex items-center gap-1.5"><i data-lucide="key" class="w-3.5 h-3.5 text-[#077A97]"></i> Akun Uji Coba (Development)</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <div class="mt-2.5 p-3 rounded bg-[#F8FAFC] border border-[#E2E8F0] font-mono text-[10px] space-y-1.5 text-[#475569]">
                        <div class="flex justify-between items-center"><span class="text-[#64748B]">Donatur:</span> <span class="font-bold text-[#0F172A]">donatur@gmail.com</span> / donatur12345</div>
                        <div class="flex justify-between items-center"><span class="text-[#64748B]">Bendahara:</span> <span class="font-bold text-[#0F172A]">bendahara@gsc.org</span> / bendahara12345</div>
                        <div class="flex justify-between items-center"><span class="text-[#64748B]">Admin:</span> <span class="font-bold text-[#0F172A]">admin@gsc.org</span> / admin12345</div>
                    </div>
                </details>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#475569] hover:text-[#077A97] transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Beranda GSC</span>
            </a>
        </div>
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

