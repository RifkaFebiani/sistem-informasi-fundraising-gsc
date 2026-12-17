@extends('layouts.admin')

@section('title', 'Daftar Transaksi Donasi')
@section('page_title', 'Transaksi Donasi')

@section('content')
<div class="space-y-6">
    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-slate-200 text-sm">
        <a href="{{ route('admin.donations.index', request()->except('status', 'page')) }}"
            class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors {{ empty($status) ? 'bg-slate-900 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Semua ({{ $counts['all'] }})
        </a>

        <a href="{{ route('admin.donations.index', array_merge(request()->except('page'), ['status' => 'pending_verification'])) }}"
            class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors flex items-center gap-2 {{ $status === 'pending_verification' ? 'bg-amber-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>Menunggu Verifikasi</span>
            @if($counts['pending_verification'] > 0)
                <span class="px-1.5 py-0.5 text-xs rounded-full {{ $status === 'pending_verification' ? 'bg-white text-amber-700' : 'bg-amber-100 text-amber-800' }} font-bold">
                    {{ $counts['pending_verification'] }}
                </span>
            @endif
        </a>

        <a href="{{ route('admin.donations.index', array_merge(request()->except('page'), ['status' => 'action_needed'])) }}"
            class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors flex items-center gap-2 {{ $status === 'action_needed' ? 'bg-rose-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>Perlu Tindak Lanjut</span>
            @if($counts['action_needed'] > 0)
                <span class="px-1.5 py-0.5 text-xs rounded-full {{ $status === 'action_needed' ? 'bg-white text-rose-700' : 'bg-rose-100 text-rose-800' }} font-bold">
                    {{ $counts['action_needed'] }}
                </span>
            @endif
        </a>

        <a href="{{ route('admin.donations.index', array_merge(request()->except('page'), ['status' => 'verified'])) }}"
            class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors {{ $status === 'verified' ? 'bg-[#077A97] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Terverifikasi ({{ $counts['verified'] }})
        </a>

        @if($counts['pending_payment'] > 0)
            <a href="{{ route('admin.donations.index', array_merge(request()->except('page'), ['status' => 'pending_payment'])) }}"
                class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors {{ $status === 'pending_payment' ? 'bg-slate-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                Menunggu Pembayaran ({{ $counts['pending_payment'] }})
            </a>
        @endif

        <a href="{{ route('admin.donations.index', array_merge(request()->except('page'), ['status' => 'cancelled'])) }}"
            class="px-4 py-2.5 rounded-xl font-medium whitespace-nowrap transition-colors {{ $status === 'cancelled' ? 'bg-slate-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Dibatalkan ({{ $counts['cancelled'] }})
        </a>
    </div>

    <!-- Filter & Search Form -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <form method="GET" action="{{ route('admin.donations.index') }}" id="filterForm" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <!-- Pencarian (Nama / No Trx / No WA) -->
            <div class="sm:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" id="searchInput" value="{{ $search }}"
                    placeholder="Cari no. trx, donatur, WA..."
                    autocomplete="off"
                    class="w-full pl-10 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Filter Jenis Dana (Semua / Donasi & Sedekah / Zakat / Wakaf) -->
            <div class="sm:col-span-2">
                <select name="fund_type" id="fundTypeSelect" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <option value="">-- Semua Jenis Dana --</option>
                    <option value="donasi" {{ ($fundType ?? '') === 'donasi' ? 'selected' : '' }}>Donasi &amp; Sedekah</option>
                    <option value="zakat" {{ ($fundType ?? '') === 'zakat' ? 'selected' : '' }}>Khusus Zakat</option>
                    <option value="wakaf" {{ ($fundType ?? '') === 'wakaf' ? 'selected' : '' }}>Khusus Wakaf</option>
                </select>
            </div>

            <!-- Filter Program -->
            <div class="sm:col-span-2">
                <select name="program_id" id="programSelect" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <option value="">-- Semua Program --</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" {{ $programId == $prog->id ? 'selected' : '' }}>
                            {{ $prog->title }} {{ $prog->is_general ? '(Sedekah)' : ($prog->isZakat() ? '(Zakat)' : ($prog->isWakaf() ? '(Wakaf)' : '')) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div class="sm:col-span-2">
                <input type="date" name="start_date" id="startDateInput" value="{{ $startDate }}"
                    title="Tanggal Mulai"
                    placeholder="Mulai"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Filter Tanggal Selesai -->
            <div class="sm:col-span-2">
                <input type="date" name="end_date" id="endDateInput" value="{{ $endDate }}"
                    title="Tanggal Sampai"
                    placeholder="Sampai"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Tombol Reset (Muncul saat filter aktif) -->
            <div class="sm:col-span-1 flex items-center">
                @if($search || ($fundType ?? '') || $programId || $startDate || $endDate)
                    <a href="{{ route('admin.donations.index', !empty($status) ? ['status' => $status] : []) }}"
                        title="Reset Semua Filter"
                        class="w-full py-2 px-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors border border-slate-200 flex items-center justify-center gap-1 text-xs font-medium">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>

        <!-- Baris Aksi Ekspor & Info Rekap -->
        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center flex-wrap gap-2 text-slate-500">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>{{ $donations->total() }} Transaksi</span>
                </span>
                @if($startDate || $endDate)
                    <span class="text-slate-600 font-medium">
                        Periode: <strong>{{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}</strong> s/d <strong>{{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}</strong>
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Catat Donasi Manual (WA / Tunai) -->
                <a href="{{ route('admin.donations.create') }}"
                    class="px-3.5 py-2 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold flex items-center gap-1.5 shadow-sm transition-all"
                    title="Input donasi yang masuk manual lewat WhatsApp atau tunai">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Catat Donasi Manual</span>
                </a>

                <!-- Ekspor CSV / Excel -->
                <a href="{{ route('admin.donations.export', request()->all()) }}"
                    class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold flex items-center gap-1.5 shadow-sm transition-all"
                    title="Unduh seluruh data hasil filter ke file CSV / Excel UTF-8 BOM">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    <span>Ekspor Excel / CSV</span>
                </a>

                <!-- Cetak Laporan Formal / PDF -->
                <a href="{{ route('admin.donations.report', request()->all()) }}" target="_blank"
                    class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold flex items-center gap-1.5 shadow-sm transition-all"
                    title="Buka tampilan rekapitulasi siap cetak / Simpan PDF (Kop Resmi GSC)">
                    <i data-lucide="printer" class="w-4 h-4 text-[#077A97]"></i>
                    <span>Cetak Laporan / PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Donations Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($donations->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="inbox" class="w-6 h-6"></i>
                </div>
                <h4 class="text-sm font-semibold text-slate-700">Tidak Ada Data Transaksi</h4>
                <p class="text-xs text-slate-400 mt-1">Tidak ditemukan transaksi donasi yang sesuai dengan kriteria filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200/80">
                        <tr>
                            <th class="pl-5 pr-3.5 py-3.5 whitespace-nowrap">No. Transaksi</th>
                            <th class="px-3.5 py-3.5 whitespace-nowrap">Waktu</th>
                            <th class="px-3.5 py-3.5">Donatur</th>
                            <th class="px-3.5 py-3.5 min-w-[175px]">Program</th>
                            <th class="px-3.5 py-3.5 whitespace-nowrap">Nominal</th>
                            <th class="px-3.5 py-3.5">Rekening Tujuan</th>
                            <th class="px-3.5 py-3.5 whitespace-nowrap">Status</th>
                            <th class="pl-3.5 pr-5 py-3.5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($donations as $donation)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="pl-5 pr-3.5 py-4 font-mono font-semibold text-slate-900 text-xs whitespace-nowrap">
                                    <a href="{{ route('admin.donations.show', $donation) }}" class="text-[#077A97] hover:underline font-bold">
                                        {{ $donation->transaction_number }}
                                    </a>
                                </td>
                                <td class="px-3.5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    <div>{{ $donation->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $donation->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-3.5 py-4 text-xs min-w-[140px]">
                                    <div class="font-semibold text-slate-900 flex items-center gap-1.5">
                                        <a href="{{ route('admin.donors.show', $donation->donor_phone) }}" class="hover:text-[#077A97] hover:underline flex items-center gap-1 group" title="Lihat rekapitulasi donatur ini">
                                            <span>{{ $donation->donor_name }}</span>
                                            <i data-lucide="external-link" class="w-3 h-3 text-slate-400 group-hover:text-[#077A97]"></i>
                                        </a>
                                        @if($donation->is_anonymous)
                                            <span class="px-1.5 py-0.2 rounded text-[10px] bg-slate-100 text-slate-600 font-normal">Anonim</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('admin.donors.show', $donation->donor_phone) }}" class="text-slate-500 hover:text-[#077A97] font-mono text-[11px] block mt-0.5" title="Lihat rekap donatur">
                                        {{ $donation->donor_phone }}
                                    </a>
                                </td>
                                <td class="px-3.5 py-4 text-xs min-w-[175px] max-w-[230px]">
                                    @if($donation->program)
                                        <span title="{{ $donation->program->title }}"
                                            class="inline-block px-2.5 py-1 rounded text-[11px] font-medium leading-snug {{ $donation->program->isZakat() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($donation->program->isWakaf() ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($donation->program->is_general ? 'bg-[#EDF6F8] text-[#077A97] border border-[#D4EAEF]' : 'bg-slate-100 text-slate-800 border border-slate-200/60')) }}">
                                            {{ Str::limit($donation->program->title, 45) }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded text-[11px] font-medium leading-snug bg-[#EDF6F8] text-[#077A97] border border-[#D4EAEF]">
                                            Sedekah
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-slate-900">
                                        Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                                    </div>
                                    @if($donation->unique_code > 0)
                                        <div class="text-[10px] text-amber-700 font-semibold font-mono" title="Pokok Rp {{ number_format($donation->amount, 0, ',', '.') }} + Biaya Layanan {{ $donation->unique_code }}">
                                            Biaya Layanan: +{{ $donation->unique_code }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-4 text-xs text-slate-600 max-w-[165px] leading-snug">
                                    @if($donation->source === \App\Models\Donation::SOURCE_MANUAL_CASH)
                                        <span class="font-medium text-slate-800">Tunai / Kantor</span>
                                    @else
                                        <div>{{ $donation->bankAccount->bank_name ?? 'Transfer' }}</div>
                                    @endif
                                    @if($donation->isManual())
                                        <div class="text-[10px] font-medium text-[#077A97] mt-0.5">{{ $donation->source_label }}</div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $donation->status_badge_class }}">
                                        {{ $donation->status_label }}
                                    </span>
                                </td>
                                <td class="pl-3.5 pr-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <!-- Lihat Detail / Verifikasi -->
                                        <a href="{{ route('admin.donations.show', $donation) }}"
                                            title="Lihat Rincian & Verifikasi"
                                            class="p-2 rounded-lg text-slate-500 hover:text-[#077A97] hover:bg-[#D4EAEF]/70 border border-slate-200 hover:border-[#A9D4DF] transition-colors">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>

                                        <!-- Hapus Transaksi (Konfirmasi Keamanan Pop-up) -->
                                        <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data donasi #{{ $donation->transaction_number }} dari {{ addslashes($donation->donor_name) }}? Data yang dihapus tidak dapat dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                title="Hapus Transaksi"
                                                class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-colors">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-slate-100">
                {{ $donations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('filterForm');
        const searchInput = document.getElementById('searchInput');
        const fundTypeSelect = document.getElementById('fundTypeSelect');
        const programSelect = document.getElementById('programSelect');
        const startDateInput = document.getElementById('startDateInput');
        const endDateInput = document.getElementById('endDateInput');

        // Kembalikan fokus dan kursor ke posisi akhir jika submit berasal dari kolom pencarian
        if (sessionStorage.getItem('filter_search_focused') === 'true') {
            sessionStorage.removeItem('filter_search_focused');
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
                    sessionStorage.setItem('filter_search_focused', 'true');
                    filterForm.submit();
                }, 500);
            });

            // Tekan tombol Enter langsung eksekusi tanpa menunggu 500ms
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    clearTimeout(debounceTimer);
                    sessionStorage.setItem('filter_search_focused', 'true');
                    filterForm.submit();
                }
            });
        }

        // Dropdown Jenis Dana: langsung filter seketika opsi dipilih
        if (fundTypeSelect && filterForm) {
            fundTypeSelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        // Dropdown Program: langsung filter seketika opsi dipilih
        if (programSelect && filterForm) {
            programSelect.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        // Filter Tanggal Mulai: langsung filter saat tanggal dipilih/diubah
        if (startDateInput && filterForm) {
            startDateInput.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        // Filter Tanggal Selesai: langsung filter saat tanggal dipilih/diubah
        if (endDateInput && filterForm) {
            endDateInput.addEventListener('change', function () {
                filterForm.submit();
            });
        }
    });
</script>
@endpush
