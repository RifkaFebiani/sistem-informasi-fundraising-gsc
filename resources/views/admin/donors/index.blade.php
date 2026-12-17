@extends('layouts.admin')

@section('page_title', 'Rekapitulasi Donatur')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="max-w-2xl">
            <h3 class="text-xl font-bold text-slate-900 tracking-tight">Rekapitulasi & Database Donatur</h3>
            <p class="text-sm text-slate-500 mt-1">
                Data terpusat donatur unik berbasis nomor WhatsApp. Memudahkan pelacakan frekuensi donasi dan riwayat kedermawanan tanpa data terpencar.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.donations.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-2xs hover:border-[#A9D4DF] hover:text-[#077A97] transition-all">
                <i data-lucide="receipt-text" class="w-4 h-4 text-[#077A97]"></i>
                <span>Lihat Semua Transaksi</span>
            </a>
            <a href="{{ route('admin.donations.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-transparent bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold shadow-sm shadow-[#077A97]/20 hover:shadow-md transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Catat Donasi Manual</span>
            </a>
        </div>
    </div>

    <!-- KPI Summary Cards (2x2 di Mobile, 4 Kolom di Desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Donatur Unik -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Total Donatur Unik</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['total_donors'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Per nomor WhatsApp</p>
        </div>

        <!-- Donatur Berulang / Loyal -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Donatur Berulang</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['loyal_donors'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Lebih dari 1 kali</p>
        </div>

        <!-- Total Dana Terverifikasi -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Total Terverifikasi</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1 break-words">Rp {{ number_format($kpis['total_verified_amount'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Sah masuk kas GSC</p>
        </div>

        <!-- Rata-rata per Donatur -->
        <div class="p-3.5 sm:p-5 rounded bg-white border border-slate-200/80 shadow-sm">
            <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 leading-tight">Rata-rata Donatur</p>
            <h4 class="text-lg sm:text-2xl font-black text-slate-900 mt-1 break-words">Rp {{ number_format($kpis['avg_donation'], 0, ',', '.') }}</h4>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Kontribusi donasi</p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.donors.index') }}" id="donorFilterForm" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Input Cari (Live Search Otomatis) -->
            <div class="sm:col-span-7 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" id="donorSearchInput" value="{{ $search }}"
                    placeholder="Cari nama donatur, nomor WhatsApp, atau domisili..."
                    autocomplete="off"
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white text-slate-800 placeholder-slate-400 transition-all">
            </div>

            <!-- Pilihan Urutan (Auto Submit saat diubah) -->
            <div class="sm:col-span-4">
                <select name="sort" id="sortSelect" class="w-full py-2.5 px-3.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Urutkan: Donasi Terakhir (Terbaru)</option>
                    <option value="donations_count" {{ $sort === 'donations_count' ? 'selected' : '' }}>Urutkan: Frekuensi Terbanyak (Paling Loyal)</option>
                    <option value="total_amount" {{ $sort === 'total_amount' ? 'selected' : '' }}>Urutkan: Total Nominal Terbesar</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Urutkan: Pertama Kali Donasi (Paling Awal)</option>
                </select>
            </div>

            <!-- Tombol Reset (Muncul saat filter / pencarian aktif) -->
            <div class="sm:col-span-1 flex items-center">
                @if($search !== '' || $sort !== 'latest')
                    <a href="{{ route('admin.donors.index') }}"
                        title="Reset Filter"
                        class="w-full py-2.5 px-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors border border-slate-200 flex items-center justify-center gap-1 text-xs font-medium">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Donors Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($donors->isEmpty())
            <div class="p-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="users" class="w-8 h-8"></i>
                </div>
                <h4 class="text-base font-bold text-slate-800">Tidak Ada Data Donatur Ditemukan</h4>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    @if($search !== '' || $sort !== 'latest')
                        Tidak ada donatur yang sesuai dengan kriteria filter atau kata kunci pencarian "{{ $search }}". Silakan coba kata kunci lain.
                    @else
                        Belum ada transaksi donasi yang tercatat dalam database.
                    @endif
                </p>
                @if($search !== '' || $sort !== 'latest')
                    <div class="mt-4">
                        <a href="{{ route('admin.donors.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span>Reset Pencarian</span>
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200/80">
                        <tr>
                            <th class="px-6 py-4">Donatur</th>
                            <th class="px-6 py-4">Kontak WhatsApp</th>
                            <th class="px-6 py-4 text-center">Frekuensi Donasi</th>
                            <th class="px-6 py-4 text-right">Total Dana Terverifikasi</th>
                            <th class="px-6 py-4">Donasi Terakhir</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($donors as $donor)
                            @php
                                $waClean = preg_replace('/[^0-9]/', '', $donor->donor_phone);
                                if (str_starts_with($waClean, '0')) {
                                    $waClean = '62' . substr($waClean, 1);
                                }
                                $isRecurring = $donor->total_donations > 1;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <!-- Donatur Identity -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-[#D4EAEF] text-[#077A97] border border-[#A9D4DF] flex items-center justify-center font-bold text-sm flex-shrink-0">
                                            {{ strtoupper(substr($donor->donor_name ?: 'D', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <a href="{{ route('admin.donors.show', $donor->donor_phone) }}" class="font-bold text-slate-900 hover:text-[#077A97] transition-colors">
                                                    {{ $donor->donor_name }}
                                                </a>
                                                @if($donor->has_anonymous)
                                                    <span class="text-xs font-medium text-slate-400" title="Pernah memilih opsi donasi anonim (Hamba Allah)">(Anonim)</span>
                                                @endif
                                            </div>
                                            @if($donor->donor_address)
                                                <p class="text-xs text-slate-400 truncate max-w-xs mt-0.5 flex items-center gap-1">
                                                    <i data-lucide="map-pin" class="w-3 h-3 text-slate-400 flex-shrink-0"></i>
                                                    <span class="truncate">{{ $donor->donor_address }}</span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Kontak WhatsApp -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-semibold text-slate-700">{{ $donor->donor_phone }}</span>
                                        <a href="https://wa.me/{{ $waClean }}?text={{ urlencode('Assalamu\'alaikum Warahmatullahi Wabarakatuh Kak ' . $donor->donor_name . ', salam silaturahmi dari Gerak Sedekah Cilacap (GSC). Terima kasih telah membersamai program kebaikan kami.') }}"
                                            target="_blank"
                                            title="Kirim pesan WhatsApp"
                                            class="p-1.5 rounded-lg bg-emerald-50 text-[#25D366] hover:bg-emerald-100 hover:text-emerald-700 transition-colors inline-flex items-center justify-center">
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>

                                <!-- Frekuensi Donasi -->
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $isRecurring ? 'bg-[#D4EAEF] text-[#095E70] border border-[#A9D4DF]' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $donor->total_donations }}x Donasi
                                        </span>
                                        @if($isRecurring)
                                            <span class="text-[10px] text-[#077A97] font-semibold mt-1">Donatur Loyal</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Total Dana Terverifikasi -->
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        Rp {{ number_format($donor->total_verified_amount, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $donor->verified_count }} terverifikasi
                                        @if($donor->pending_verification_count > 0)
                                            <span class="text-blue-600">({{ $donor->pending_verification_count }} verifikasi)</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Donasi Terakhir -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                                    <div class="font-medium text-slate-800">
                                        {{ \Carbon\Carbon::parse($donor->last_donation_at)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-400">
                                        {{ \Carbon\Carbon::parse($donor->last_donation_at)->diffForHumans() }}
                                    </div>
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.donors.show', $donor->donor_phone) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#D4EAEF] text-[#095E70] hover:bg-[#077A97] hover:text-white border border-[#A9D4DF] text-xs font-bold transition-all shadow-sm">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Lihat Rekap</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($donors->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $donors->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('donorFilterForm');
        const searchInput = document.getElementById('donorSearchInput');
        const sortSelect = document.getElementById('sortSelect');

        // Kembalikan fokus dan kursor ke posisi akhir jika submit berasal dari pencarian
        if (sessionStorage.getItem('donor_search_focused') === 'true') {
            sessionStorage.removeItem('donor_search_focused');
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
                    sessionStorage.setItem('donor_search_focused', 'true');
                    filterForm.submit();
                }, 500);
            });

            // Tekan tombol Enter langsung eksekusi tanpa menunggu 500ms
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    clearTimeout(debounceTimer);
                    sessionStorage.setItem('donor_search_focused', 'true');
                    filterForm.submit();
                }
            });
        }

        // Pilihan Urutan: langsung filter seketika opsi dipilih
        if (sortSelect && filterForm) {
            sortSelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }
    });
</script>
@endpush
