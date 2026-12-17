@extends('layouts.public')

@section('title', 'Kabar Penyaluran & Kisah Kasih - Gerak Sedekah Cilacap')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-8 sm:py-10 space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#64748B]">
        <a href="{{ route('home') }}" class="hover:text-[#077A97] transition-colors">Beranda</a>
        <span class="text-[#94A3B8]">&gt;</span>
        <span class="text-[#0F172A] font-semibold">Kabar Penyaluran</span>
    </nav>

    <!-- Header Judul & Urutkan -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
        <div class="space-y-1.5 max-w-xl">
            <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                Kabar Penyaluran &amp; Kisah Kasih
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] leading-[1.625]">
                Liputan dokumentasi nyata amanah sedekah para donatur yang telah disalurkan langsung oleh relawan Gerak Sedekah Cilacap.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <span>Urutkan:</span>
            <span class="px-3 py-1.5 rounded bg-white border border-[#E2E8F0] text-[#0F172A] font-semibold shadow-2xs">
                Terbaru
            </span>
        </div>
    </div>

    <!-- Grid Kartu Berita -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($articles as $article)
            <div class="group bg-white rounded border border-[#E2E8F0] hover:border-[#78B7C6] shadow-xs hover:shadow-md overflow-hidden flex flex-col justify-between transition-all">
                <a href="{{ route('news.show', $article->slug) }}" class="block overflow-hidden aspect-[16/10] bg-[#F8FAFC]">
                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </a>

                <div class="p-4 space-y-2 flex-1 flex flex-col justify-between">
                    <div class="space-y-1.5">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#077A97]">
                            {{ $article->category }}
                        </span>
                        <h3 class="text-sm sm:text-[15px] font-bold text-[#0F172A] group-hover:text-[#077A97] tracking-[-0.015em] transition-colors line-clamp-2 leading-snug">
                            <a href="{{ route('news.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-[#475569] line-clamp-2 leading-[1.625]">
                            {{ $article->excerpt }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-[#64748B] pt-2 border-t border-[#F1F6F7]">
                        <span>{{ $article->location }}</span>
                        <span>{{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-[#F8FAFC] rounded border border-dashed border-[#CBD5E1]">
                <p class="text-sm font-semibold text-[#334155]">Belum ada artikel berita yang dipublikasikan.</p>
                <p class="text-xs text-[#64748B] mt-1">Nantikan kabar dokumentasi penyaluran donasi berikutnya.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($articles->hasPages())
        <div class="pt-8 border-t border-[#E2E8F0] flex justify-center">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
