@extends('layouts.public')

@section('title', 'Sedekah - Gerak Sedekah Cilacap')

@section('content')
@php
    $donateUrl = $sedekahProgram
        ? route('donation.form.program', ['slug' => $sedekahProgram->slug])
        : route('donation.form');
    $heroImage = ($sedekahProgram && $sedekahProgram->banner_image)
        ? $sedekahProgram->banner_url
        : asset('images/hero_kegiatan_gsc.jpg');
@endphp

<!-- 1. HERO BANNER FULL-WIDTH SEDEKAH (Persis Struktur Gambar 3) -->
<section class="relative w-full min-h-[380px] sm:min-h-[440px] lg:min-h-[480px] flex flex-col justify-between bg-slate-900 overflow-hidden rounded-none">
    <!-- Background Image Penuh -->
    <img src="{{ $heroImage }}"
         alt="Mari Bersedekah Melalui Gerak Sedekah Cilacap"
         class="absolute inset-0 w-full h-full object-cover object-center">

    <!-- Overlay Gelap 2 Lapis Resmi Design System -->
    <div class="absolute inset-0 pointer-events-none" style="background: rgba(0, 0, 0, 0.25);"></div>
    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(0, 0, 0, 0.82) 0%, rgba(0, 0, 0, 0.35) 55%, rgba(0, 0, 0, 0.20) 100%);"></div>

    <!-- Breadcrumb Kiri Atas -->
    <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12 pt-6">
        <nav class="inline-flex items-center gap-2 text-xs font-semibold text-white/90">
            <a href="{{ route('home') }}" class="hover:text-[#78B7C6] transition-colors inline-flex items-center gap-1" title="Beranda">
                <i data-lucide="home" class="w-3.5 h-3.5"></i>
            </a>
            <span class="text-white/60">&gt;</span>
            <span class="text-[#78B7C6] font-bold">Sedekah</span>
        </nav>
    </div>

    <!-- Headline & Subjudul Kiri Bawah -->
    <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12 pb-10 sm:pb-12 pt-20">
        <div class="max-w-3xl space-y-2.5 text-white">
            <div class="flex items-center gap-3">
                <span class="w-8 h-[2px] bg-[#FBBF24] inline-block shrink-0"></span>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#FCD34D]">
                    Layanan Sedekah Resmi GSC
                </span>
            </div>
            <h1 class="text-[28px] sm:text-[40px] lg:text-[48px] font-black tracking-[-0.03em] leading-[1.15] text-white"
                style="text-shadow: 0 2px 12px rgba(0,0,0,0.45);">
                Mari Bersedekah Melalui Gerak Sedekah Cilacap
            </h1>
            <p class="text-xs sm:text-sm lg:text-base text-white/90 font-medium leading-[1.625] max-w-2xl"
               style="text-shadow: 0 1px 6px rgba(0,0,0,0.45);">
                Sedekah adalah mengeluarkan sebagian harta terbaik di jalan Allah untuk meringankan beban sesama, menyucikan rezeki, dan menghadirkan keberkahan.
            </p>
        </div>
    </div>
</section>

<!-- 2. STICKY ACTION & TAB BAR (Persis Gambar 3 & 4) -->
<div class="sticky top-20 z-30 bg-white border-b border-[#E2E8F0] shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3 sm:py-0">
            <!-- Kiri: 3 Tab (Detail | Kabar Terbaru | Donatur) -->
            <nav class="flex items-center gap-6 sm:gap-8 text-sm font-semibold overflow-x-auto no-scrollbar" id="sedekahTabs">
                <button type="button" onclick="switchSedekahTab('tab-detail')" id="btn-tab-detail"
                    class="sedekah-tab-btn py-4 border-b-2 border-[#077A97] text-[#077A97] font-bold transition-colors whitespace-nowrap cursor-pointer">
                    Detail
                </button>
                <button type="button" onclick="switchSedekahTab('tab-kabar')" id="btn-tab-kabar"
                    class="sedekah-tab-btn py-4 border-b-2 border-transparent text-[#475569] hover:text-[#077A97] transition-colors inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <span>Kabar Terbaru</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#077A97] text-white">{{ $articles->count() }}</span>
                </button>
                <button type="button" onclick="switchSedekahTab('tab-donatur')" id="btn-tab-donatur"
                    class="sedekah-tab-btn py-4 border-b-2 border-transparent text-[#475569] hover:text-[#077A97] transition-colors inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <span>Donatur</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#077A97] text-white">{{ number_format($totalDonors, 0, ',', '.') }}</span>
                </button>
            </nav>

            <!-- Kanan: Tombol CTA SEDEKAH SEKARANG -->
            <div class="sm:py-2.5 shrink-0">
                <a href="{{ $donateUrl }}"
                   class="w-full sm:w-auto min-w-[240px] lg:min-w-[300px] inline-flex items-center justify-center px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-sm uppercase tracking-[0.05em] shadow-sm transition-all">
                    SEDEKAH SEKARANG
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 3. KONTEN TAB -->
<div class="bg-white py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">

        <!-- TAB 1: DETAIL NARASI SEDEKAH (Persis Gaya Editorial Bersih Gambar 4) -->
        <div id="tab-detail" class="sedekah-tab-content">
            <div class="max-w-4xl space-y-6 text-[#334155] text-sm sm:text-[15.5px] leading-[1.85]">
                <p>
                    Di balik setiap angka kemiskinan dan keterbatasan yang kita lihat di sekitar kita, ada nama, ada senyuman, dan ada harapan yang sedang bertahan. Sedekah Anda hari ini adalah perpanjangan tangan yang memastikan saudara-saudara kita di Kabupaten Cilacap tidak berjuang sendirian.
                </p>

                <p>
                    Seringkali, kita melihat nikmat dalam hidup ini sebagai hal yang biasa: sepiring makanan hangat di meja, malam yang nyenyak tanpa rasa lapar, atau senyum anak-anak yang bisa belajar dengan tenang tanpa cemas biaya sekolah maupun kebutuhan sehari-hari.
                </p>

                <p>
                    Namun, di sudut lain Kabupaten Cilacap, masih ada seorang ibu yang harus membagi satu porsi makanan untuk anak-anaknya, para santri di pelosok yang menantikan pasokan beras harian, serta para lansia dhuafa yang membutuhkan uluran tangan untuk bertahan hidup dengan layak.
                </p>

                <p>
                    Mereka bukan sekadar angka statistik. Mereka adalah saudara kita, yang kebetulan sedang diuji dengan garis takdir yang berbeda.
                </p>

                <div class="pt-2 space-y-3">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-[-0.015em]">
                        Mengapa Sedekah Anda Begitu Berarti?
                    </h2>
                    <p>
                        Sedekah bukan tentang seberapa besar nominal yang Anda keluarkan, melainkan tentang seberapa besar cinta dan kepedulian yang ikut mengalir di dalamnya. Ketika Anda menyisihkan sebagian rezeki melalui Yayasan Gerak Sedekah Cilacap (GSC), Anda sedang mengirimkan pesan kuat kepada mereka: <em>&ldquo;Kamu didengar, kamu dilihat, dan kamu tidak sendirian.&rdquo;</em>
                    </p>
                </div>

                @if($sedekahProgram && $sedekahProgram->description)
                    <div class="pt-2 space-y-3">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-[-0.015em]">
                            Penyaluran Amanah Sedekah GSC
                        </h2>
                        <div class="space-y-4">
                            {!! nl2br(e($sedekahProgram->description)) !!}
                        </div>
                    </div>
                @endif

                <!-- Kutipan Hadits -->
                <div class="p-5 sm:p-6 rounded bg-[#EDF6F8] border-l-4 border-[#077A97] text-[#0F172A] space-y-1.5 my-4">
                    <p class="italic text-sm sm:text-[15px] font-medium leading-relaxed">
                        &ldquo;Sedekah itu tidak akan mengurangi harta. Tidak ada orang yang memberi maaf kepada orang lain, melainkan Allah akan menambah kemuliaannya.&rdquo;
                    </p>
                    <p class="text-xs font-bold text-[#077A97]">
                        (HR. Muslim)
                    </p>
                </div>

                <!-- 4 Bidang Penyaluran Sedekah -->
                <div class="pt-2 space-y-4">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-[-0.015em]">
                        Ke Mana Sedekah Anda Disalurkan?
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Pangan Santri &amp; Dhuafa</h3>
                            <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.65]">
                                Distribusi beras dan paket sembako rutin untuk pondok pesantren tahfidz, yatim, dan keluarga prasejahtera.
                            </p>
                        </div>
                        <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Layanan Ambulans Gratis</h3>
                            <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.65]">
                                Dukungan operasional armada ambulans tanpa tarif untuk antar-jemput pasien dhuafa dan layanan darurat.
                            </p>
                        </div>
                        <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Santunan Yatim &amp; Lansia</h3>
                            <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.65]">
                                Bantuan biaya hidup, pendidikan anak yatim, serta santunan kebutuhan pokok lansia sebatang kara.
                            </p>
                        </div>
                        <div class="p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Bantuan Medis &amp; Tanggap Darurat</h3>
                            <p class="text-xs sm:text-[13px] text-[#475569] leading-[1.65]">
                                Aksi cepat tanggap bencana, bedah rumah layak huni, dan pendampingan biaya pengobatan warga kurang mampu.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rekening Resmi Sedekah GSC -->
                <div class="pt-4">
                    <div class="p-6 sm:p-8 rounded-statement bg-[#F1F6F7] border border-[#D4EAEF] space-y-5">
                        <div class="space-y-1">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#077A97]">Rekening Resmi Sedekah</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-[#0F172A]">Transfer Langsung a.n. Yayasan Gerak Sedekah Cilacap</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($bankAccounts as $bank)
                                <div class="p-4 rounded bg-white border border-[#E2E8F0] hover:border-[#78B7C6] transition-colors flex flex-col justify-between space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-extrabold text-[#0F172A] uppercase">{{ $bank->short_name }}</span>
                                        @if($bank->logo_url)
                                            <img src="{{ $bank->logo_url }}" alt="{{ $bank->short_name }}" class="h-5 w-auto object-contain">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-mono text-base font-black text-[#077A97] select-all">{{ $bank->account_number }}</p>
                                        <p class="text-[11px] text-[#64748B]">a.n. {{ $bank->account_name ?: 'Yayasan Gerak Sedekah Cilacap' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-1">
                            <a href="{{ $donateUrl }}"
                               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-all">
                                <span>Tunaikan Sedekah Sekarang</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: KABAR TERBARU -->
        <div id="tab-kabar" class="sedekah-tab-content hidden">
            <div class="max-w-4xl space-y-6">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A]">Kabar Penyaluran Sedekah Terbaru</h2>
                    <span class="text-xs text-[#64748B] font-medium">Update Resmi Relawan GSC</span>
                </div>

                @if($articles->isEmpty())
                    <div class="p-10 text-center bg-[#F8FAFC] rounded border border-dashed border-[#CBD5E1] space-y-2">
                        <p class="text-sm font-bold text-[#0F172A]">Belum Ada Kabar Penyaluran</p>
                        <p class="text-xs text-[#64748B]">Dokumentasi penyaluran sedekah akan segera dipublikasikan di sini.</p>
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
                                        <span class="inline-flex items-center gap-1 text-[#334155] font-medium">
                                            <i data-lucide="map-pin" class="w-3 h-3 text-[#64748B]"></i>
                                            {{ $article->location }}
                                        </span>
                                    @endif
                                    <span>&bull;</span>
                                    <span>{{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}</span>
                                </div>

                                <h3 class="text-base font-bold text-[#0F172A] group-hover:text-[#077A97] transition-colors">
                                    <a href="{{ route('news.show', $article->slug) }}" class="hover:underline">
                                        {{ $article->title }}
                                    </a>
                                </h3>

                                @if($article->thumbnail)
                                    <div class="my-2.5 max-w-md rounded overflow-hidden border border-[#E2E8F0] shadow-xs">
                                        <a href="{{ route('news.show', $article->slug) }}">
                                            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300">
                                        </a>
                                    </div>
                                @endif

                                <p class="text-xs sm:text-sm text-[#475569] leading-[1.65]">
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

        <!-- TAB 3: DONATUR -->
        <div id="tab-donatur" class="sedekah-tab-content hidden">
            <div class="max-w-2xl">
                @include('public.partials.donor-list', [
                    'donations' => $donations,
                    'totalDonors' => $totalDonors,
                    'listId' => 'sedekah-donor-list',
                    'perPage' => 5,
                    'shareTitle' => 'Mari Bersedekah Melalui Gerak Sedekah Cilacap',
                    'shareUrl' => route('sedekah.index'),
                    'emptySubtitle' => 'Mari jadi donatur pertama yang mengalirkan sedekah hari ini!',
                ])
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function switchSedekahTab(tabId) {
        document.querySelectorAll('.sedekah-tab-content').forEach(el => el.classList.add('hidden'));

        document.querySelectorAll('.sedekah-tab-btn').forEach(btn => {
            btn.classList.remove('border-[#077A97]', 'text-[#077A97]', 'font-bold');
            btn.classList.add('border-transparent', 'text-[#475569]');
        });

        const targetTab = document.getElementById(tabId);
        if (targetTab) {
            targetTab.classList.remove('hidden');
        }

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('border-transparent', 'text-[#475569]');
            activeBtn.classList.add('border-[#077A97]', 'text-[#077A97]', 'font-bold');
        }
    }
</script>
@endpush
@endsection
