@extends('layouts.public')

@php
    $articleShareUrl = url()->current();
    $articleDescription = \Illuminate\Support\Str::limit(
        trim(preg_replace('/\s+/', ' ', strip_tags($article->excerpt ?: $article->content))),
        155
    );

    $articleShareLines = [
        "Assalamu'alaikum Warahmatullahi Wabarakatuh,",
        "",
        "Kabar Penyaluran Amanah dari Gerak Sedekah Cilacap:",
        "📰 *" . $article->title . "*",
        "",
        $articleDescription ? '"' . $articleDescription . '"' : null,
        $articleDescription ? "" : null,
        "Baca dokumentasi dan kisah selengkapnya di tautan resmi berikut:",
        "👉 " . $articleShareUrl,
        "",
        "Terima kasih kepada seluruh donatur yang telah ikut berpartisipasi. Semoga menjadi amal jariyah yang terus mengalir. Aamiin 🤲",
    ];

    $articleShareText = rawurlencode(implode("\n", array_filter($articleShareLines, fn($l) => $l !== null)));
@endphp

@section('title', $article->title . ' - Gerak Sedekah Cilacap')

@section('meta')
    <meta name="description" content="{{ $articleDescription }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Gerak Sedekah Cilacap">
    <meta property="og:title" content="{{ $article->title }}">
    <meta property="og:description" content="{{ $articleDescription }}">
    <meta property="og:url" content="{{ $articleShareUrl }}">
    <meta property="og:image" content="{{ $article->thumbnail_url }}">
    <meta property="og:image:alt" content="{{ $article->title }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article->title }}">
    <meta name="twitter:description" content="{{ $articleDescription }}">
    <meta name="twitter:image" content="{{ $article->thumbnail_url }}">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-8 sm:py-10 space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#64748B]">
        <a href="{{ route('home') }}" class="hover:text-[#077A97] transition-colors">Beranda</a>
        <span class="text-[#94A3B8]">&gt;</span>
        <a href="{{ route('news.index') }}" class="hover:text-[#077A97] transition-colors">Kabar Penyaluran</a>
        <span class="text-[#94A3B8]">&gt;</span>
        <span class="text-[#0F172A] font-semibold truncate max-w-xs sm:max-w-md">{{ $article->title }}</span>
    </nav>

    <!-- Header Artikel -->
    <header class="space-y-4 max-w-4xl">
        <div class="flex items-center gap-3 text-xs font-bold">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                <span class="text-[#077A97] uppercase tracking-[0.18em]">
                    {{ $article->category }}
                </span>
            </div>
            <span class="text-[#94A3B8]">&bull;</span>
            <span class="text-[#64748B] font-medium">
                {{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}
            </span>
        </div>

        <h1 class="text-2xl sm:text-[32px] lg:text-[36px] font-extrabold text-[#0F172A] leading-[1.2] tracking-[-0.025em]">
            {{ $article->title }}
        </h1>

        <!-- Baris Penulis & Lokasi Penyaluran -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 pb-4 border-y border-[#E2E8F0] text-xs text-[#64748B]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#EDF6F8] border border-[#D4EAEF] flex items-center justify-center text-[#077A97] flex-shrink-0">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="text-[11px] text-[#64748B] block">Penulis</span>
                    <span class="font-bold text-[#0F172A]">{{ $article->author }}</span>
                </div>
            </div>

            @if($article->location)
                <div class="inline-flex items-center gap-1.5 text-[#475569]">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#077A97]"></i>
                    <span>{{ $article->location }}</span>
                </div>
            @endif
        </div>
    </header>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <article class="lg:col-span-8 space-y-6">
            <div class="rounded overflow-hidden border border-[#E2E8F0] bg-white shadow-xs">
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                    class="w-full h-80 sm:h-96 object-cover">
                <div class="p-3 bg-[#F8FAFC] border-t border-[#E2E8F0] text-center">
                    <p class="text-xs text-[#64748B] italic">
                        Dokumentasi penyaluran bantuan sosial Gerak Sedekah Cilacap di {{ $article->location }}.
                    </p>
                </div>
            </div>

            <div class="prose prose-slate max-w-none text-[#334155] text-sm sm:text-[15px] leading-[1.625] space-y-5 pt-2">
                {!! nl2br(e($article->content)) !!}
            </div>

            <div class="my-8 rounded overflow-hidden border border-[#E2E8F0] bg-white shadow-xs">
                <img src="{{ asset('images/beras_santri.jpg') }}"
                    alt="Amanah sedekah para donatur"
                    class="w-full h-72 sm:h-80 object-cover">
                <div class="p-3 bg-[#F8FAFC] border-t border-[#E2E8F0] text-center">
                    <p class="text-xs text-[#64748B] italic">
                        Relawan menyapa dan menyerahkan langsung bantuan kepada mustahik yang membutuhkan di Kabupaten Cilacap.
                    </p>
                </div>
            </div>

            <!-- Bagikan Kabar Penyaluran -->
            <div class="pt-5 border-t border-[#E2E8F0] flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#475569] mr-1">
                    <i data-lucide="share-2" class="w-4 h-4 text-[#077A97]"></i>
                    <span>Bagikan:</span>
                </span>

                <a href="https://api.whatsapp.com/send?text={{ $articleShareText }}"
                    target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold shadow-xs transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                    </svg>
                    <span>WhatsApp</span>
                </a>

                <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($articleShareUrl) }}"
                    target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#1877F2] hover:bg-[#1465d8] text-white text-xs font-bold shadow-xs transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>
                    </svg>
                    <span>Facebook</span>
                </a>

                <a href="https://twitter.com/intent/tweet?text={{ rawurlencode($article->title) }}&url={{ rawurlencode($articleShareUrl) }}"
                    target="_blank" rel="noopener noreferrer" title="Bagikan ke X"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#0F172A] hover:bg-black text-white text-xs font-bold shadow-xs transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                    <span>X</span>
                </a>

                <button type="button" onclick="copyCurrentArticleUrl()" id="btnCopyArticleLink"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-white hover:bg-[#EDF6F8] border border-[#CBD5E1] text-[#334155] hover:text-[#077A97] hover:border-[#78B7C6] text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span id="btnCopyArticleLabel">Salin Link</span>
                </button>
            </div>

            <!-- Ajakan Donasi -->
            <div class="mt-10 p-6 sm:p-8 rounded-statement bg-[#EDF6F8] border border-[#D4EAEF] space-y-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#077A97]">Mari Mengalirkan Kebaikan</span>
                    </div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#0F172A]">
                        Ingin Berpartisipasi dalam Aksi Kebaikan Ini?
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
                        Setiap rupiah sedekah yang Anda titipkan akan disalurkan secara amanah untuk beras santri, operasional ambulans gratis, dan bantuan medis warga dhuafa di Cilacap.
                    </p>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    @if($article->program)
                        <a href="{{ route('donation.form.program', ['slug' => $article->program->slug]) }}"
                            class="px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] text-center shadow-sm transition-colors">
                            Donasi untuk {{ $article->program->title }} &rarr;
                        </a>
                    @else
                        <a href="{{ route('donation.form') }}"
                            class="px-6 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] text-center shadow-sm transition-colors">
                            Donasi Sekarang &rarr;
                        </a>
                    @endif
                    <a href="{{ route('programs.index') }}"
                        class="px-6 py-3 rounded bg-white hover:bg-[#EDF6F8] border-[1.5px] border-[#077A97] text-[#077A97] font-bold text-xs uppercase tracking-[0.05em] text-center transition-colors">
                        Lihat Program Lainnya
                    </a>
                </div>
            </div>
        </article>

        <!-- Kolom Kanan -->
        <aside class="lg:col-span-4 sticky top-24 space-y-6">
            <div class="bg-white rounded border border-[#E2E8F0] shadow-xs p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <h4 class="text-sm font-bold text-[#0F172A] tracking-tight">Kabar Penyaluran Lainnya</h4>
                    <a href="{{ route('news.index') }}" class="text-xs font-bold text-[#077A97] hover:text-[#095E70]">
                        Lihat Semua &raquo;
                    </a>
                </div>

                <div class="space-y-4">
                    @foreach($relatedArticles as $rel)
                        <div class="flex items-start gap-3 group">
                            <a href="{{ route('news.show', $rel->slug) }}" class="w-20 h-16 rounded overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0] flex-shrink-0">
                                <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </a>
                            <div class="space-y-1 flex-1">
                                <h5 class="text-xs font-bold text-[#0F172A] group-hover:text-[#077A97] transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('news.show', $rel->slug) }}">
                                        {{ $rel->title }}
                                    </a>
                                </h5>
                                <span class="text-[10px] text-[#64748B] block">
                                    {{ $rel->published_at ? $rel->published_at->translatedFormat('d M Y') : $rel->created_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Rekening Transfer Resmi Mini Card -->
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
        </aside>
    </div>
</div>

@push('scripts')
<script>
    function copyCurrentArticleUrl() {
        const currentUrl = window.location.href;
        const onCopied = () => {
            const btn = document.getElementById('btnCopyArticleLink');
            const label = document.getElementById('btnCopyArticleLabel');
            if (!btn || !label) return;
            const originalText = label.textContent;
            label.textContent = 'Tersalin!';
            btn.classList.add('bg-[#EDF6F8]', 'border-[#78B7C6]', 'text-[#077A97]');
            setTimeout(() => {
                label.textContent = originalText;
                btn.classList.remove('bg-[#EDF6F8]', 'border-[#78B7C6]', 'text-[#077A97]');
            }, 2000);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(currentUrl).then(onCopied);
            return;
        }

        const input = document.createElement('input');
        input.value = currentUrl;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        onCopied();
    }
</script>
@endpush
@endsection
