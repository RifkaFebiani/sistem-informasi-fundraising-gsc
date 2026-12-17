@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex items-center justify-between w-full">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-100 border border-[#E2E8F0] cursor-not-allowed rounded">
                    &larr; Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-xs font-bold text-[#334155] bg-white border border-[#E2E8F0] rounded hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] transition-colors">
                    &larr; Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-xs font-bold text-[#334155] bg-white border border-[#E2E8F0] rounded hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] transition-colors">
                    Selanjutnya &rarr;
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-xs font-semibold text-slate-400 bg-slate-100 border border-[#E2E8F0] cursor-not-allowed rounded">
                    Selanjutnya &rarr;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs sm:text-sm text-[#475569] leading-5">
                    Menampilkan
                    @if ($paginator->firstItem())
                        <span class="font-bold text-[#0F172A]">{{ $paginator->firstItem() }}</span>
                        sampai
                        <span class="font-bold text-[#0F172A]">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    dari
                    <span class="font-bold text-[#077A97]">{{ $paginator->total() }}</span>
                    data
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1 shadow-2xs rounded bg-[#F8FAFC] p-1 border border-[#E2E8F0]">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="Halaman Sebelumnya">
                            <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium text-slate-300 bg-white border border-[#E2E8F0] cursor-not-allowed rounded" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium text-[#475569] bg-white border border-[#E2E8F0] rounded hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] transition-colors" aria-label="Halaman Sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-bold text-[#94A3B8]">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-black text-white bg-[#077A97] border border-[#077A97] rounded shadow-xs">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center justify-center w-8 h-8 text-xs font-semibold text-[#334155] bg-white border border-[#E2E8F0] rounded hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] transition-colors" aria-label="Ke halaman {{ $page }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium text-[#475569] bg-white border border-[#E2E8F0] rounded hover:bg-[#EDF6F8] hover:text-[#077A97] hover:border-[#78B7C6] transition-colors" aria-label="Halaman Selanjutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="Halaman Selanjutnya">
                            <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium text-slate-300 bg-white border border-[#E2E8F0] cursor-not-allowed rounded" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
