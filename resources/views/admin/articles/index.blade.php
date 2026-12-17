@extends('layouts.admin')

@section('title', 'Kabar Penyaluran Donasi')
@section('page_title', 'Kabar Penyaluran')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-900 tracking-tight">Kabar Penyaluran Donasi GSC</h3>
            <p class="text-sm text-slate-500 mt-1">
                Kelola dokumentasi penyaluran donasi dan cerita dampak kebaikan. Berita yang diterbitkan akan langsung tampil di beranda dan portal berita publik.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs shadow-md shadow-blue-950/20 transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Tambah Kabar Penyaluran</span>
            </a>
        </div>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 flex-shrink-0"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    @if(($pendingQueueCount ?? 0) > 0)
        <div class="p-4 rounded-2xl bg-[#EDF6F8] border border-[#A9D4DF] text-[#095E70] text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="font-bold">Antrean Global WhatsApp Aktif:</span>
                <span>Saat ini terdapat <strong>{{ number_format($pendingQueueCount, 0, ',', '.') }} pesan</strong> kabar penyaluran menunggu pengiriman berjeda otomatis (15–25 detik/pesan, maks. 150/hari).</span>
            </div>
            <span class="text-[11px] font-mono bg-white px-2.5 py-1 rounded-lg border border-[#A9D4DF] text-slate-600 self-start sm:self-auto">
                queue: wa-broadcast
            </span>
        </div>
    @endif

    <!-- KPI Summary Cards (Rapi di Mobile: 1 Atas + 2 Bawah, 3 Kolom di Desktop) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
        <!-- Total Berita -->
        <div class="col-span-2 sm:col-span-1 p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Total Kabar Penyaluran</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Dokumentasi kebaikan</p>
        </div>

        <!-- Diterbitkan -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Tayang di Publik</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['published'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Dibaca donatur</p>
        </div>

        <!-- Draf / Diarsipkan -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Draf / Diarsipkan</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['draft'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Belum tayang</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.articles.index') }}" id="articleFilterForm" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Search Text (Live Search Otomatis) -->
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" id="articleSearchInput" value="{{ $search }}"
                    placeholder="Cari judul berita, lokasi penyaluran, cerita..."
                    autocomplete="off"
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white text-slate-800 placeholder-slate-400 transition-all">
            </div>

            <!-- Filter Kategori (Auto Submit saat diubah) -->
            <div class="sm:col-span-3">
                <select name="category" id="categorySelect" class="w-full py-2.5 px-3.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status (Auto Submit saat diubah) -->
            <div class="sm:col-span-3">
                <select name="status" id="statusSelect" class="w-full py-2.5 px-3.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <option value="">Semua Status</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Tayang (Publik)</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draf</option>
                </select>
            </div>

            <!-- Tombol Reset (Muncul saat filter / pencarian aktif) -->
            <div class="sm:col-span-1 flex items-center">
                @if($search !== '' || $category || $status)
                    <a href="{{ route('admin.articles.index') }}"
                        title="Reset Semua Filter"
                        class="w-full py-2.5 px-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors border border-slate-200 flex items-center justify-center gap-1 text-xs font-medium">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Articles Grid -->
    @if($articles->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="newspaper" class="w-8 h-8"></i>
            </div>
            <h4 class="text-base font-bold text-slate-800">Tidak Ada Kabar Penyaluran Ditemukan</h4>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                @if($search !== '' || $category || $status)
                    Tidak ada berita penyaluran yang sesuai dengan kriteria filter saat ini. Silakan coba atur ulang filter.
                @else
                    Belum ada kabar penyaluran yang ditambahkan. Silakan klik tombol di bawah untuk membuat dokumentasi pertama.
                @endif
            </p>
            <div class="mt-5">
                @if($search !== '' || $category || $status)
                    <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset Filter</span>
                    </a>
                @else
                    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold shadow-sm transition-all">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Buat Kabar Penyaluran Baru</span>
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col group hover:shadow-md transition-all">
                    <!-- Thumbnail Image -->
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                        <!-- Badge Kategori -->
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-900/80 backdrop-blur text-white shadow-sm">
                                {{ $article->category }}
                            </span>
                            @if($article->program)
                                <span class="px-2 py-1 rounded-full text-[11px] font-semibold bg-[#077A97]/90 backdrop-blur text-white shadow-sm truncate max-w-[140px]" title="Program: {{ $article->program->title }}">
                                    {{ Str::limit($article->program->title, 18) }}
                                </span>
                            @endif
                        </div>

                        <!-- Badge Status -->
                        <div class="absolute top-3 right-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold shadow-md {{ $article->is_published ? 'bg-[#077A97] text-white' : 'bg-amber-500 text-white' }}">
                                {{ $article->is_published ? 'Tayang' : 'Draf' }}
                            </span>
                        </div>
                    </div>

                    <!-- Body Content -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <!-- Meta: Lokasi & Tanggal -->
                            <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium mb-2">
                                <span class="flex items-center gap-1 font-semibold text-[#077A97] uppercase tracking-wider">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-[#077A97]"></i>
                                    {{ $article->location }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    {{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'Draf' }}
                                </span>
                            </div>

                            <!-- Judul Berita -->
                            <h4 class="text-base font-bold text-slate-900 line-clamp-2 leading-snug group-hover:text-[#077A97] transition-colors">
                                {{ $article->title }}
                            </h4>

                            <!-- Excerpt -->
                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                {{ $article->excerpt }}
                            </p>
                        </div>

                        <!-- Info Status Notifikasi WA Otomatis (Tampil Ringkas Bila Sudah Terjadwal/Terkirim) -->
                        @if($article->isWaNotified())
                            @php
                                $isComplete = $article->wa_sent_count >= $article->wa_notified_count && $article->wa_notified_count > 0;
                            @endphp
                            <div class="pt-2.5 border-t border-slate-100">
                                <div class="w-full py-1.5 px-3 rounded-xl {{ $isComplete ? 'bg-slate-100 border-slate-200/90 text-slate-600' : 'bg-[#EDF6F8] border-[#A9D4DF] text-[#095E70]' }} border text-[11px] font-semibold flex items-center justify-between gap-2"
                                    title="Dijadwalkan pada {{ $article->wa_notified_at->format('d/m/Y H:i') }} WIB • {{ $article->wa_notified_period ?? '-' }}">
                                    <span>{{ $isComplete ? 'Notif WA Terkirim' : 'Antrean WA Berjalan' }}</span>
                                    <span class="font-bold">{{ $article->wa_sent_count }}/{{ $article->wa_notified_count }} Donatur</span>
                                </div>
                            </div>
                        @endif

                        <!-- Footer Actions -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <!-- Lihat Web Publik -->
                                <a href="{{ route('news.show', $article->slug) }}" target="_blank"
                                    title="Lihat tampilan di web publik"
                                    class="p-2 rounded-xl text-slate-500 hover:text-[#077A97] hover:bg-[#D4EAEF]/70 border border-slate-200 text-xs font-medium transition-colors">
                                    <i data-lucide="external-link" class="w-4 h-4"></i>
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </a>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <!-- Toggle Status -->
                                <form method="POST" action="{{ route('admin.articles.toggle', $article) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                        title="{{ $article->is_published ? 'Jadikan Draf (Sembunyikan dari Publik)' : 'Terbitkan ke Publik' }}"
                                        class="px-2.5 py-1.5 rounded-xl border {{ $article->is_published ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-[#A9D4DF] text-[#077A97] hover:bg-[#D4EAEF]/70' }} text-[11px] font-semibold transition-colors">
                                        {{ $article->is_published ? 'Arsipkan' : 'Terbitkan' }}
                                    </button>
                                </form>

                                <!-- Delete -->
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kabar penyaluran \'{{ addslashes($article->title) }}\'? Data yang dihapus tidak dapat dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Berita" class="p-2 rounded-xl text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($articles->hasPages())
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
                {{ $articles->links() }}
            </div>
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('articleFilterForm');
        const searchInput = document.getElementById('articleSearchInput');
        const categorySelect = document.getElementById('categorySelect');
        const statusSelect = document.getElementById('statusSelect');

        // Kembalikan fokus dan kursor ke posisi akhir jika submit berasal dari pencarian
        if (sessionStorage.getItem('article_search_focused') === 'true') {
            sessionStorage.removeItem('article_search_focused');
            if (searchInput) {
                searchInput.focus();
                const valLength = searchInput.value.length;
                searchInput.setSelectionRange(valLength, valLength);
            }
        }

        // Live Search Otomatis (Debounce 500ms)
        let debounceTimer;
        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    sessionStorage.setItem('article_search_focused', 'true');
                    filterForm.submit();
                }, 500);
            });

            // Tekan tombol Enter langsung eksekusi tanpa menunggu 500ms
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    clearTimeout(debounceTimer);
                    sessionStorage.setItem('article_search_focused', 'true');
                    filterForm.submit();
                }
            });
        }

        // Filter Kategori: langsung filter seketika opsi dipilih
        if (categorySelect && filterForm) {
            categorySelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        // Filter Status: langsung filter seketika opsi dipilih
        if (statusSelect && filterForm) {
            statusSelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }
    });
</script>
@endpush
