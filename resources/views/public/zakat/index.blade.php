@extends('layouts.public')

@section('title', 'Layanan Zakat - Gerak Sedekah Cilacap')

@section('content')
<!-- Hero Header Zakat (Dominan #077A97 Statement Style) -->
<section class="relative overflow-hidden bg-statement text-white rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-14 sm:py-16 relative z-10">
        <div class="max-w-3xl mx-auto text-center space-y-4">
            <div class="inline-flex items-center justify-center gap-3">
                <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#FCD34D]">
                    Layanan Zakat Resmi GSC
                </span>
                <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
            </div>

            <h1 class="text-[30px] sm:text-[42px] font-black tracking-[-0.03em] leading-[1.15]">
                Tunaikan Zakat, Bersihkan Harta &amp; Jiwa
            </h1>

            <p class="text-xs sm:text-sm lg:text-base text-white/90 leading-[1.625] font-medium max-w-2xl mx-auto">
                Salurkan <strong>Zakat Maal</strong> dan <strong>Zakat Fitrah</strong> Anda melalui Yayasan Gerak Sedekah Cilacap (GSC). Dana zakat dicatat terpisah dari sedekah umum dan disalurkan amanah khusus kepada <strong>8 Asnaf</strong> (golongan penerima zakat).
            </p>

            <!-- Ringkasan Dampak Zakat -->
            <div class="pt-4 flex flex-wrap items-center justify-center gap-3 sm:gap-5">
                <div class="px-5 py-3 rounded bg-white/15 backdrop-blur-sm border border-white/25 text-left min-w-[190px]">
                    <p class="text-[11px] uppercase tracking-[0.05em] text-[#D4EAEF] font-bold">Zakat Terhimpun</p>
                    <p class="text-lg sm:text-xl font-extrabold text-white mt-0.5">
                        Rp {{ number_format($totalZakatCollected, 0, ',', '.') }}
                    </p>
                </div>
                <div class="px-5 py-3 rounded bg-white/15 backdrop-blur-sm border border-white/25 text-left min-w-[160px]">
                    <p class="text-[11px] uppercase tracking-[0.05em] text-[#D4EAEF] font-bold">Transaksi Muzakki</p>
                    <p class="text-lg sm:text-xl font-extrabold text-white mt-0.5">
                        {{ number_format($totalMuzakki, 0, ',', '.') }} Terverifikasi
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pilihan Jenis Zakat -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-12 sm:py-16 space-y-12 rounded-none">
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <div class="inline-flex items-center justify-center gap-3">
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                Pilih Jenis Zakat
            </span>
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
        </div>
        <h2 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">Jenis Layanan Zakat GSC</h2>
        <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
            Sesuai ketentuan syariah dan UU No. 23 Tahun 2011 tentang Pengelolaan Zakat, zakat terbagi menjadi dua jenis utama: Zakat Maal (termasuk zakat penghasilan) dan Zakat Fitrah.
        </p>
    </div>

    @if($zakatPrograms->isEmpty())
        <div class="p-12 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-center space-y-3">
            <div class="w-14 h-14 rounded bg-[#077A97] text-white flex items-center justify-center mx-auto">
                <i data-lucide="heart-handshake" class="w-7 h-7"></i>
            </div>
            <h3 class="text-base font-bold text-[#0F172A]">Layanan Zakat Sedang Disiapkan</h3>
            <p class="text-xs text-[#475569] max-w-md mx-auto leading-[1.625]">
                Saat ini belum ada jenis zakat yang diaktifkan. Silakan hubungi pengurus GSC melalui WhatsApp untuk konsultasi penyaluran zakat.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 {{ $zakatPrograms->count() === 1 ? 'max-w-xl mx-auto' : 'md:grid-cols-2' }} gap-6 lg:gap-8">
            @foreach($zakatPrograms as $zakat)
                @php
                    $isFitrah = str_contains(strtolower($zakat->slug . ' ' . $zakat->title), 'fitrah');
                @endphp
                <div class="bg-white rounded border border-[#E2E8F0] shadow-sm hover:shadow-xl hover:border-[#78B7C6] transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                    <div class="p-7 sm:p-8 space-y-5">
                        <!-- Top Row: Icon & Tag -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-14 h-14 rounded bg-[#077A97] text-white flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i data-lucide="{{ $isFitrah ? 'moon-star' : 'coins' }}" class="w-7 h-7"></i>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.05em] text-[#077A97]">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Dana Zakat (8 Asnaf)</span>
                            </span>
                        </div>

                        <!-- Title & Scope -->
                        <div class="space-y-2">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.02em] transition-colors">
                                {{ $zakat->title }}
                            </h3>

                            @if($isFitrah)
                                <p class="text-xs font-semibold text-[#077A97]">
                                    Zakat Jiwa Menjelang Idul Fitri • Setara 2,5 kg / 3,5 liter beras per jiwa
                                </p>
                            @else
                                <p class="text-xs font-semibold text-[#077A97]">
                                    Meliputi Zakat Penghasilan/Profesi, Tabungan, Emas &amp; Perniagaan
                                </p>
                            @endif

                            <p class="text-sm text-[#475569] leading-[1.625] pt-1">
                                {{ $zakat->short_description ?: \Illuminate\Support\Str::limit(strip_tags($zakat->description), 180) }}
                            </p>
                        </div>

                        <!-- Highlights -->
                        <div class="p-4 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-2 text-xs text-[#334155]">
                            @if($isFitrah)
                                <div class="flex items-start gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                                    <span>Dapat ditunaikan untuk diri sendiri maupun seluruh anggota keluarga tanggungan.</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                                    <span>Disalurkan tepat waktu sebelum Shalat Idul Fitri kepada fakir miskin di Cilacap.</span>
                                </div>
                            @else
                                <div class="flex items-start gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                                    <span>Kadar zakat umumnya <strong>2,5%</strong> dari harta atau penghasilan yang mencapai nisab (setara 85 gram emas).</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#077A97] mt-0.5 flex-shrink-0"></i>
                                    <span>Tersedia <strong>Bukti Setor Zakat</strong> digital resmi setelah dana terverifikasi.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Stats & CTA -->
                    <div class="px-7 sm:px-8 pb-7 sm:pb-8 pt-4 border-t border-[#E2E8F0] space-y-4 bg-[#F8FAFC]">
                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <span class="text-[#64748B] block text-[11px]">Terkumpul</span>
                                <span class="text-base font-extrabold text-[#0F172A]">
                                    Rp {{ number_format($zakat->collected_amount, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-[#64748B] block text-[11px]">Muzakki</span>
                                <span class="text-sm font-bold text-[#077A97]">
                                    {{ number_format($zakat->verified_donations_count, 0, ',', '.') }} Transaksi
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('donation.form.program', $zakat->slug) }}"
                                class="flex-1 py-3.5 px-5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all">
                                <span>Tunaikan {{ $zakat->title }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Panduan Singkat & Konsultasi WA -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Panduan & Niat Zakat -->
        <div class="lg:col-span-7 bg-white rounded border border-[#E2E8F0] shadow-sm p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-[#077A97] text-white flex items-center justify-center">
                    <i data-lucide="book-open-text" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-[#0F172A]">Bacaan Niat Menunaikan Zakat</h3>
                    <p class="text-xs text-[#64748B]">Niat dapat dilafalkan di dalam hati maupun secara lisan saat menunaikan zakat.</p>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Niat Zakat Maal -->
                <div class="p-4 rounded bg-[#EDF6F8] border border-[#D4EAEF] space-y-2">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.05em] text-[#077A97]">
                        Niat Zakat Maal (Harta / Penghasilan)
                    </span>
                    <p class="text-right text-lg sm:text-xl font-semibold text-[#0F172A] leading-loose" dir="rtl">
                        نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلَّهِ تَعَالَى
                    </p>
                    <p class="text-xs italic text-[#077A97] font-semibold">
                        "Nawaitu an ukhrija zakata maali fardhan lillahi ta'ala."
                    </p>
                    <p class="text-xs text-[#475569]">
                        Artinya: <em>"Aku niat mengeluarkan zakat hartaku fardhu karena Allah Ta'ala."</em>
                    </p>
                </div>

                <!-- Niat Zakat Fitrah -->
                <div class="p-4 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155]">
                        Niat Zakat Fitrah (Untuk Diri Sendiri)
                    </span>
                    <p class="text-right text-lg sm:text-xl font-semibold text-[#0F172A] leading-loose" dir="rtl">
                        نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِي فَرْضًا لِلَّهِ تَعَالَى
                    </p>
                    <p class="text-xs italic text-[#334155] font-medium">
                        "Nawaitu an ukhrija zakatal fithri 'an nafsi fardhan lillahi ta'ala."
                    </p>
                    <p class="text-xs text-[#475569]">
                        Artinya: <em>"Aku niat mengeluarkan zakat fitrah untuk diriku sendiri fardhu karena Allah Ta'ala."</em>
                    </p>
                </div>
            </div>
        </div>

        <!-- Konsultasi Zakat & Penyaluran 8 Asnaf -->
        <div class="lg:col-span-5 flex flex-col justify-between gap-6">
            <!-- Box Konsultasi WA (Statement Style Dominan #077A97) -->
            <div class="bg-statement text-white rounded-statement p-6 sm:p-7 shadow-lg space-y-4">
                <div class="w-11 h-11 rounded bg-white/15 border border-white/25 flex items-center justify-center">
                    <i data-lucide="message-circle-question" class="w-6 h-6 text-white"></i>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-lg font-extrabold">Bingung Menghitung Besaran Zakat?</h3>
                    <p class="text-xs text-white/90 leading-[1.625]">
                        Agar perhitungan nisab, haul, atau besaran zakat fitrah sesuai ketentuan syariah, Anda dapat berkonsultasi terlebih dahulu dengan pengurus Gerak Sedekah Cilacap melalui WhatsApp.
                    </p>
                </div>
                <a href="https://wa.me/6285701223333?text={{ rawurlencode("Assalamu'alaikum Warahmatullahi Wabarakatuh Pengurus GSC, saya ingin berkonsultasi mengenai perhitungan dan penyaluran zakat melalui Gerak Sedekah Cilacap.") }}"
                    target="_blank"
                    class="w-full py-3 px-4 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] font-bold text-xs uppercase tracking-[0.05em] flex items-center justify-center gap-2 shadow-sm transition-colors">
                    <svg class="w-4 h-4 fill-current text-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                    </svg>
                    <span>Konsultasi Zakat via WhatsApp</span>
                </a>
            </div>

            <!-- Box 8 Asnaf -->
            <div class="bg-white rounded border border-[#E2E8F0] shadow-sm p-6 space-y-3 flex-1">
                <h3 class="text-sm font-bold text-[#0F172A] flex items-center gap-2">
                    <i data-lucide="users-round" class="w-4 h-4 text-[#077A97]"></i>
                    <span>Penyaluran Khusus 8 Asnaf (QS. At-Taubah: 60)</span>
                </h3>
                <p class="text-xs text-[#475569] leading-[1.625]">
                    Seluruh penerimaan zakat dicatat terpisah dari dana infak/sedekah dan disalurkan hanya kepada golongan yang berhak menerima:
                </p>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach(['Fakir', 'Miskin', 'Amil', 'Mualaf', 'Riqab', 'Gharimin', 'Fisabilillah', 'Ibnu Sabil'] as $asnaf)
                        <span class="px-2.5 py-1 rounded bg-[#F1F6F7] border border-[#E2E8F0] text-[#334155] text-[11px] font-semibold">
                            {{ $asnaf }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
