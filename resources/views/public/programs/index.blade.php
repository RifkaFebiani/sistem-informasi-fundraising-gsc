@extends('layouts.public')

@php
    $isWakafPage = strcasecmp((string) ($category ?? ''), 'Wakaf') === 0;
@endphp

@section('title', ($isWakafPage ? 'Program Wakaf' : 'Katalog Program Donasi') . ' - Gerak Sedekah Cilacap')

@section('content')
<!-- Baris Filter & Urutkan (Gaya Dompet Dhuafa) -->
<div class="bg-white border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-4">
        <form id="programFilterForm" action="{{ route('programs.index') }}" method="GET"
              class="flex flex-wrap items-center justify-between gap-3">
            @if(!empty($search))
                <input type="hidden" name="q" value="{{ $search }}">
            @endif

            <!-- Kiri: Filter Kategori -->
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                @if($isWakafPage)
                    <input type="hidden" name="category" value="Wakaf">
                    <span class="text-xs font-semibold text-[#475569]">Kategori</span>
                    <span class="inline-flex items-center h-9 px-4 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs font-bold text-[#077A97]">
                        Wakaf
                    </span>
                @else
                    <span class="text-xs font-semibold text-[#475569]">Filter</span>

                    <div class="relative">
                        <select name="category" onchange="document.getElementById('programFilterForm').submit()"
                            aria-label="Filter Kategori"
                            class="appearance-none h-9 pl-4 pr-9 rounded bg-white border border-[#CBD5E1] hover:border-[#077A97] focus:border-[#077A97] text-xs font-semibold text-[#334155] focus:outline-none cursor-pointer transition-colors">
                            <option value="" {{ empty($category) ? 'selected' : '' }}>Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#64748B] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                @endif

                @if(!empty($search))
                    <div class="inline-flex items-center gap-2 px-3 h-9 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs text-[#077A97] font-semibold">
                        <span>Pencarian: "{{ $search }}"</span>
                        <a href="{{ route('programs.index', $category ? ['category' => $category] : []) }}" class="hover:text-[#095E70]" title="Hapus pencarian">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Kanan: Urutkan -->
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-semibold text-[#475569]">Urutkan</span>
                <div class="relative">
                    <select name="sort" onchange="document.getElementById('programFilterForm').submit()"
                        aria-label="Urutkan Campaign"
                        class="appearance-none h-9 pl-4 pr-9 rounded bg-white border border-[#CBD5E1] hover:border-[#077A97] focus:border-[#077A97] text-xs font-semibold text-[#334155] focus:outline-none cursor-pointer transition-colors">
                        <option value="latest" {{ ($sort ?? 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="most_collected" {{ ($sort ?? '') === 'most_collected' ? 'selected' : '' }}>Terkumpul Terbanyak</option>
                        <option value="oldest" {{ ($sort ?? '') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#64748B] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-8 sm:py-10 space-y-8 sm:space-y-10">
    <!-- Judul Kiri + Counter Campaign (Gaya Dompet Dhuafa) -->
    <div class="space-y-1.5">
        <h1 class="text-2xl sm:text-[32px] font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
            Mari Bantu Mereka yang Membutuhkan
        </h1>
        <p class="text-xs sm:text-sm font-normal text-[#64748B]">
            Menampilkan {{ $programs->count() }} campaign dari {{ $totalCampaignsCount ?? $programs->total() }} campaign
            @if(!empty($category))
                • Kategori <span class="text-[#077A97]">{{ $category }}</span>
            @endif
        </p>
    </div>

    <!-- Programs Grid (1x Klik Card -> Rincian Program) -->
    @if($programs->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7 items-stretch">
            @foreach($programs as $program)
                @php
                    $hasTarget = $program->target_amount && $program->target_amount > 0;
                    $barWidth = $hasTarget ? max(4, (int) $program->progress_percentage) : 100;
                    $daysLeft = $program->end_date
                        ? max(0, (int) now()->startOfDay()->diffInDays($program->end_date->copy()->startOfDay(), false))
                        : null;
                @endphp
                <a href="{{ route('programs.detail', $program->slug) }}"
                    class="group bg-white rounded border border-[#E2E8F0] hover:border-[#78B7C6] shadow-[0_2px_12px_rgba(15,23,42,0.05)] hover:shadow-[0_12px_28px_rgba(7,122,151,0.12)] hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col justify-between h-full cursor-pointer">
                    <!-- Foto Banner Program -->
                    <div class="relative w-full aspect-[16/10] shrink-0 overflow-hidden bg-[#F8FAFC]">
                        <img src="{{ $program->banner_url }}" alt="{{ $program->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <!-- Content Body -->
                    <div class="flex-1 min-w-0 p-5 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-base sm:text-[18px] font-bold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.015em] transition-colors line-clamp-2 leading-snug">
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
    @else
        <!-- State Jika Tidak Ada Program -->
        <div class="p-12 text-center bg-white rounded border border-[#E2E8F0] shadow-xs max-w-md mx-auto space-y-3">
            <div class="w-16 h-16 rounded-full bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] flex items-center justify-center mx-auto mb-2">
                <i data-lucide="{{ $isWakafPage ? 'landmark' : 'heart-handshake' }}" class="w-8 h-8"></i>
            </div>
            <h3 class="text-base font-bold text-[#0F172A]">
                {{ $isWakafPage ? 'Belum Ada Program Wakaf' : 'Belum Ada Program' }}
            </h3>
            <p class="text-xs text-[#475569] leading-[1.625]">
                @if($isWakafPage)
                    Saat ini campaign wakaf Gerak Sedekah Cilacap sedang disiapkan. Anda dapat berkonsultasi langsung dengan tim kami atau menunaikan sedekah jariyah terlebih dahulu.
                @else
                    Tidak ada program yang sesuai dengan kata kunci atau kategori yang Anda pilih.
                @endif
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-2.5">
                @if($isWakafPage)
                    <a href="{{ route('sedekah.index') }}"
                       class="px-5 py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] inline-block transition-colors">
                        Sedekah Sekarang
                    </a>
                    <a href="{{ route('programs.index') }}"
                       class="px-5 py-2.5 rounded bg-white hover:bg-[#EDF6F8] border-[1.5px] border-[#077A97] text-[#077A97] font-bold text-xs uppercase tracking-[0.05em] inline-block transition-colors">
                        Lihat Program Donasi
                    </a>
                @else
                    <a href="{{ route('programs.index') }}"
                       class="px-5 py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] inline-block transition-colors">
                        Lihat Semua Program
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- Pagination -->
    @if($programs->hasPages())
        <div class="pt-4 flex justify-center">
            {{ $programs->links() }}
        </div>
    @endif

    <!-- SECTION TAMBAHAN 1: Statement Card (Adaptif Wakaf / Zakat) -->
    <div class="rounded-statement bg-statement text-white p-6 sm:p-10 shadow-lg relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
            @if($isWakafPage)
                <div class="space-y-2.5 max-w-2xl text-center lg:text-left">
                    <div class="inline-flex items-center justify-center lg:justify-start gap-3">
                        <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#FCD34D]">
                            Pahala Jariyah Abadi
                        </span>
                        <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0 lg:hidden"></span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black tracking-[-0.02em] text-white">
                        Alirkan Pahala Tanpa Putus Melalui Wakaf Produktif &amp; Sosial
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-[1.625]">
                        Wakaf Anda dikelola secara amanah menjadi aset umat jangka panjang — mulai dari sumur air bersih, rumah Qur'an, pembangunan masjid, hingga sarana kesehatan bagi masyarakat dhuafa.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                    <a href="https://wa.me/6285701223333?text={{ rawurlencode('Assalamu\'alaikum Admin GSC, saya ingin berkonsultasi mengenai program Wakaf.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="px-6 py-3.5 rounded bg-white text-[#077A97] hover:bg-[#EDF6F8] font-bold text-xs uppercase tracking-[0.05em] shadow-md transition-all flex items-center gap-2">
                        <span>Konsultasi Wakaf</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @else
                <div class="space-y-2.5 max-w-2xl text-center lg:text-left">
                    <div class="inline-flex items-center justify-center lg:justify-start gap-3">
                        <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#FCD34D]">
                            Rukun Islam ke-3
                        </span>
                        <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0 lg:hidden"></span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black tracking-[-0.02em] text-white">
                        Tunaikan Kewajiban Zakat Anda Hari Ini
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-[1.625]">
                        Bersihkan harta dan jiwa melalui layanan Zakat Penghasilan, Zakat Maal, Zakat Fitrah, Pertanian, Perdagangan, hingga Emas &amp; Perak Gerak Sedekah Cilacap. Disalurkan 100% amanah kepada 8 asnaf yang berhak.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                    <a href="{{ route('zakat.index', 'penghasilan') }}"
                        class="px-6 py-3.5 rounded bg-white text-[#077A97] hover:bg-[#EDF6F8] font-bold text-xs uppercase tracking-[0.05em] shadow-md transition-all flex items-center gap-2">
                        <span>Hitung &amp; Bayar Zakat</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- SECTION TAMBAHAN 2: 3 Pilar Kepercayaan GSC -->
    <div class="pt-6 border-t border-[#E2E8F0] space-y-6">
        <div class="text-center max-w-xl mx-auto space-y-1.5">
            <div class="inline-flex items-center justify-center gap-3">
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                <span class="text-[11px] font-bold text-[#077A97] uppercase tracking-[0.2em]">Komitmen &amp; Integritas</span>
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            </div>
            <h3 class="text-2xl sm:text-[32px] font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                {{ $isWakafPage ? 'Mengapa Berwakaf Melalui GSC?' : 'Mengapa Berdonasi Melalui GSC?' }}
            </h3>
            <p class="text-xs sm:text-sm text-[#475569]">
                {{ $isWakafPage ? 'Menjaga pokok harta wakaf tetap utuh dan mengalirkan manfaat abadi bagi umat.' : 'Menebar kebaikan dengan amanah, transparan, dan berdampak nyata bagi masyarakat.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if($isWakafPage)
                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Amanah &amp; Sesuai Syariah</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Setiap dana wakaf dicatat terpisah dan dikelola sesuai ketentuan syariah oleh pengurus yayasan secara transparan.
                    </p>
                </div>

                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Aset Umat Berkelanjutan</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Harta wakaf diwujudkan dalam bentuk fasilitas permanen dan aset produktif yang manfaatnya dirasakan lintas generasi.
                    </p>
                </div>

                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Laporan &amp; Dokumentasi Nyata</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Perkembangan pembangunan dan pemanfaatan aset wakaf dipublikasikan secara berkala melalui menu Kabar Penyaluran.
                    </p>
                </div>
            @else
                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">100% Amanah &amp; Terbuka</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Setiap rupiah donasi diawasi dan tercatat secara transparan oleh tim bendahara yayasan, tanpa biaya potongan liar.
                    </p>
                </div>

                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Penyaluran Tepat Sasaran</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Relawan lapangan GSC terjun langsung memverifikasi kondisi nyata para mustahik, lansia dhuafa, dan santri pelosok Cilacap.
                    </p>
                </div>

                <div class="p-6 sm:p-7 rounded bg-white border border-[#E2E8F0] border-t-2 border-t-[#077A97] shadow-xs space-y-2.5 hover:border-[#78B7C6] hover:border-t-[#077A97] transition-all">
                    <h4 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Dokumentasi &amp; Kabar Nyata</h4>
                    <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                        Kisah dan dokumentasi penyaluran bantuan dipublikasikan secara berkala melalui menu Kabar Penyaluran untuk keterbukaan publik.
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- SECTION TAMBAHAN 3: Kotak Bantuan Layanan Donatur / Wakif (CS GSC) -->
    <div class="p-6 sm:p-8 rounded-statement bg-[#F1F6F7] border border-[#D4EAEF] flex flex-col sm:flex-row items-center justify-between gap-5">
        <div class="space-y-1 text-center sm:text-left">
            <h4 class="text-base font-extrabold text-[#0F172A]">
                {{ $isWakafPage ? 'Ingin Konsultasi Wakaf Tunai, Wakaf Aset, atau Konfirmasi Wakaf?' : 'Punya Pertanyaan atau Ingin Konfirmasi Donasi Manual?' }}
            </h4>
            <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.625]">
                {{ $isWakafPage ? 'Tim admin & pengurus Gerak Sedekah Cilacap siap mendampingi proses ikrar wakaf dan penyaluran amanah Anda.' : 'Tim admin & relawan Gerak Sedekah Cilacap siap membantu menjawab pertanyaan dan melayani Anda dengan senang hati.' }}
            </p>
        </div>
        <a href="https://wa.me/6285701223333?text={{ rawurlencode($isWakafPage ? 'Assalamu\'alaikum Admin GSC, saya ingin bertanya seputar program wakaf.' : 'Assalamu\'alaikum Admin GSC, saya ingin bertanya seputar program donasi.') }}"
            target="_blank" rel="noopener noreferrer"
            class="px-6 py-3.5 rounded bg-[#059669] hover:bg-[#047857] text-white font-bold text-xs uppercase tracking-[0.05em] inline-flex items-center gap-2.5 shadow-sm transition-all shrink-0">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/></svg>
            <span>Hubungi WhatsApp Admin</span>
        </a>
    </div>
</div>
@endsection
