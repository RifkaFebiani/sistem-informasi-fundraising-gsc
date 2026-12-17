<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F1F6F7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Gerak Sedekah Cilacap</title>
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
    </style>
</head>
<body class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-[#F1F6F7] font-sans text-[#334155] antialiased">
    <div class="sm:mx-auto sm:w-full sm:max-w-md px-4">
        <!-- Logo & Heading -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-block group">
                <img src="{{ asset('images/logo-gsc-official.webp') }}" alt="Lembaga Amil Zakat Gerak Sedekah Cilacap" class="h-14 sm:h-16 w-auto mx-auto object-contain group-hover:opacity-90 transition-opacity">
            </a>
            <h1 class="mt-5 text-2xl font-extrabold text-[#0F172A] tracking-[-0.025em]">Atur Ulang Kata Sandi</h1>
            <p class="mt-1.5 text-xs text-[#64748B] max-w-sm mx-auto leading-[1.625]">
                Verifikasi kepemilikan akun mandiri secara instan tanpa perlu menunggu verifikasi manual.
            </p>
        </div>

        <!-- Forgot Password Card -->
        <div class="mt-6 bg-white py-8 px-6 sm:px-8 rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/50 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#077A97]"></div>

            <!-- Explainer Box -->
            <div class="mb-5 p-3.5 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs text-[#0F172A] flex items-start gap-2.5">
                <i data-lucide="shield-check" class="w-4 h-4 text-[#077A97] flex-shrink-0 mt-0.5"></i>
                <div class="space-y-0.5 leading-relaxed">
                    <span class="font-bold block">Verifikasi Mandiri Cepat</span>
                    <span class="text-[#475569]">Masukkan kombinasi alamat email dan nomor WhatsApp yang terdaftar pada akun Anda untuk langsung membuat kata sandi baru.</span>
                </div>
            </div>

            @if(session('warning'))
                <div class="mb-5 p-3.5 rounded bg-amber-50 border border-amber-200 text-xs text-[#B45309] flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-[#F59E0B] flex-shrink-0 mt-0.5"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-5 p-3.5 rounded bg-red-50 border border-red-200 text-xs text-[#DC2626] space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-start gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-[#DC2626] flex-shrink-0 mt-0.5"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.verify') }}" class="space-y-4">
                @csrf

                <!-- Email Terdaftar -->
                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Alamat Email Akun Terdaftar <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Nomor WhatsApp Terdaftar -->
                <div>
                    <label for="phone" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Nomor WhatsApp Terdaftar <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                        </div>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                            placeholder="Contoh: 081234567890"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-mono text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full mt-2 py-3 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all transform active:scale-[0.98]">
                    <span>Verifikasi Akun Saya</span>
                </button>
            </form>

            <!-- Back to Login -->
            <div class="mt-6 pt-5 border-t border-[#E2E8F0] text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#077A97] hover:text-[#095E70] hover:underline inline-flex items-center gap-1.5">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>

            <!-- Bantuan WA Alternatif -->
            <div class="mt-4 p-3 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-center">
                <p class="text-[11px] text-[#64748B]">
                    Lupa nomor WhatsApp terdaftar?
                    <a href="https://wa.me/6285701223333?text=Halo%20Admin%20GSC,%20saya%20lupa%20kata%20sandi%20dan%20nomor%20WA%20akun%20saya" target="_blank" class="font-bold text-[#059669] hover:underline">
                        Bantuan Admin via WhatsApp
                    </a>
                </p>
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
    </script>
</body>
</html>

