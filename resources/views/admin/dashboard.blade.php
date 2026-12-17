@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-8">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Dana Terverifikasi -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dana Terverifikasi</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                Rp {{ number_format($stats['total_verified_amount'], 0, ',', '.') }}
            </h3>
            <div class="mt-4 flex items-center text-xs text-slate-500">
                <span class="text-[#077A97] font-semibold">
                    {{ $stats['verified_transactions'] }} transaksi
                </span>
                <span class="mx-2">•</span>
                <span>Telah masuk mutasi bank</span>
            </div>
        </div>

        <!-- Menunggu Verifikasi (High Priority) -->
        <a href="{{ route('admin.donations.index', ['status' => 'pending_verification']) }}" class="bg-white rounded-2xl p-6 border {{ $stats['pending_verification'] > 0 ? 'border-amber-300 ring-2 ring-amber-400/20 bg-amber-50/20' : 'border-slate-200/80' }} shadow-sm relative overflow-hidden group hover:shadow-md transition-all block">
            <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">
                Menunggu Verifikasi
            </p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                {{ $stats['pending_verification'] }} <span class="text-sm font-normal text-slate-500">Transaksi</span>
            </h3>
            <div class="mt-4 flex items-center text-xs text-amber-700 font-medium">
                <span>Wajib periksa mutasi bank &raquo;</span>
            </div>
        </a>

        <!-- Perlu Tindak Lanjut -->
        <a href="{{ route('admin.donations.index', ['status' => 'action_needed']) }}" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-all block">
            <p class="text-xs font-semibold text-rose-700 uppercase tracking-wider">Perlu Tindak Lanjut</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                {{ $stats['action_needed'] }} <span class="text-sm font-normal text-slate-500">Transaksi</span>
            </h3>
            <div class="mt-4 flex items-center text-xs text-slate-500">
                <span>Mutasi / nominal perlu konfirmasi</span>
            </div>
        </a>

        <!-- Donatur Unik -->
        <a href="{{ route('admin.donors.index') }}" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-all block">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Donatur Terverifikasi</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                {{ $stats['unique_donors'] }} <span class="text-sm font-normal text-slate-500">Donatur</span>
            </h3>
            <div class="mt-4 flex items-center text-xs text-[#077A97] font-semibold">
                <span>Buka Rekapitulasi Donatur &raquo;</span>
            </div>
        </a>
    </div>

    <!-- Prioritas: Menunggu Verifikasi Bendahara -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
                    <i data-lucide="file-check-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Prioritas Verifikasi Bendahara</h3>
                    <p class="text-xs text-slate-500">Transaksi donasi menunggu konfirmasi dan pencocokan mutasi rekening bank resmi GSC.</p>
                </div>
            </div>

            <a href="{{ route('admin.donations.index', ['status' => 'pending_verification']) }}" class="text-xs font-semibold text-[#077A97] hover:text-[#095E70] flex items-center gap-1">
                <span>Lihat Semua ({{ $stats['pending_verification'] }})</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($pendingVerifications->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-[#D4EAEF] text-[#077A97] flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="check" class="w-6 h-6"></i>
                </div>
                <h4 class="text-sm font-semibold text-slate-800">Alhamdulillah, Tidak Ada Antrean</h4>
                <p class="text-xs text-slate-500 mt-1">Semua transaksi donasi telah selesai diperiksa.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/75 text-xs uppercase font-semibold text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">No. Transaksi</th>
                            <th class="px-6 py-3.5">Donatur</th>
                            <th class="px-6 py-3.5">Program Donasi</th>
                            <th class="px-6 py-3.5">Nominal</th>
                            <th class="px-6 py-3.5">Bank Tujuan</th>
                            <th class="px-6 py-3.5">Waktu Transaksi</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingVerifications as $donation)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    {{ $donation->transaction_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-900">{{ $donation->donor_name }}</div>
                                    <div class="text-xs text-slate-400">{{ $donation->donor_phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($donation->program)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $donation->program->is_general ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-800' }}">
                                            {{ $donation->program->title }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 italic">Donasi Umum</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-[#077A97]">
                                    Rp {{ number_format($donation->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $donation->bankAccount->bank_name ?? 'Transfer Bank' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">
                                    {{ ($donation->proof_uploaded_at ?? $donation->created_at)->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.donations.show', $donation) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#077A97] hover:bg-[#095E70] text-white font-medium text-xs shadow-sm transition-colors">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Periksa & Verifikasi</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Grid: Capaian Program & Transaksi Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Rekap Program Aktif (1 Kolom) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="layers" class="w-5 h-5 text-[#077A97]"></i>
                    <h3 class="text-sm font-bold text-slate-900">Program Donasi Aktif</h3>
                </div>
                <a href="{{ route('admin.programs.index') }}" class="text-xs font-semibold text-[#077A97] hover:text-[#095E70]">Semua</a>
            </div>

            <div class="space-y-4">
                @foreach($programs as $program)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">{{ $program->title }}</h4>
                            @if($program->is_general)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-purple-100 text-purple-700 whitespace-nowrap">Donasi Umum</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <span>Terkumpul: <b class="text-[#077A97]">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</b></span>
                            @if($program->target_amount)
                                <span>Target: Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span>
                            @else
                                <span class="italic text-[11px]">Tanpa Target Batas</span>
                            @endif
                        </div>

                        @if($program->target_amount)
                            <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full bg-[#077A97] rounded-full" style="width: {{ $program->progress_percentage }}%"></div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 8 Transaksi Terbaru Keseluruhan (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-[#077A97]"></i>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Transaksi Terbaru</h3>
                </div>
                <a href="{{ route('admin.donations.index') }}" class="text-xs font-semibold text-[#077A97] hover:text-[#095E70]">Lihat Semua</a>
            </div>

            @if($recentDonations->isEmpty())
                <div class="p-12 text-center my-auto">
                    <p class="text-xs text-slate-400">Belum ada transaksi donasi yang tercatat.</p>
                </div>
            @else
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/75 text-xs uppercase font-semibold text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3">No. Transaksi</th>
                                <th class="px-5 py-3">Donatur</th>
                                <th class="px-5 py-3">Nominal</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentDonations as $d)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-900">
                                        {{ $d->transaction_number }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs">
                                        <div class="font-medium text-slate-900">{{ $d->donor_name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $d->created_at->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-xs text-slate-900">
                                        Rp {{ number_format($d->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $d->status_badge_class }}">
                                            {{ $d->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.donations.show', $d) }}" class="text-xs text-slate-500 hover:text-[#077A97] font-medium">
                                            Rincian &raquo;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Kabar Penyaluran Donasi Section -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#D4EAEF] text-[#077A97] flex items-center justify-center">
                    <i data-lucide="newspaper" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kabar Penyaluran Terbaru</h3>
                    <p class="text-xs text-slate-500">Dokumentasi dampak dan laporan penyaluran donasi yang tampil di web donatur.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-[#077A97] px-3 py-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                    Kelola Semua Kabar &raquo;
                </a>
                <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold shadow-sm transition-all">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>+ Tambah Kabar Penyaluran</span>
                </a>
            </div>
        </div>

        @if($recentArticles->isEmpty())
            <div class="py-8 text-center">
                <p class="text-xs text-slate-400">Belum ada kabar penyaluran yang ditambahkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($recentArticles as $art)
                    <div class="rounded-xl border border-slate-100 bg-slate-50/50 overflow-hidden flex flex-col group hover:shadow-sm transition-shadow">
                        <div class="relative h-28 bg-slate-200 overflow-hidden">
                            <img src="{{ $art->thumbnail_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-900/80 text-white backdrop-blur">
                                {{ $art->category }}
                            </span>
                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold {{ $art->is_published ? 'bg-[#077A97] text-white' : 'bg-amber-500 text-white' }}">
                                {{ $art->is_published ? 'Tayang' : 'Draf' }}
                            </span>
                        </div>
                        <div class="p-3 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-[10px] text-[#077A97] font-bold uppercase">{{ $art->location }} • {{ $art->published_at ? $art->published_at->format('d M Y') : 'Draf' }}</p>
                                <h4 class="text-xs font-bold text-slate-800 line-clamp-2 mt-1 leading-snug">{{ $art->title }}</h4>
                            </div>
                            <div class="mt-3 pt-2 border-t border-slate-200/60 flex items-center justify-between text-[11px]">
                                <a href="{{ route('news.show', $art->slug) }}" target="_blank" class="text-slate-500 hover:text-[#077A97] font-medium flex items-center gap-1">
                                    <span>Lihat</span>
                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                </a>
                                <a href="{{ route('admin.articles.edit', $art) }}" class="text-[#077A97] font-bold hover:underline">
                                    Edit &raquo;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
