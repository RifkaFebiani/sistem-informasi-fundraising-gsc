@extends('layouts.admin')

@section('page_title', 'Riwayat & Profil Donatur: ' . $donorStats['name'])

@section('content')
<div class="space-y-6">
    <!-- Back & Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.donors.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-[#077A97] transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Rekapitulasi Donatur</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.donations.create', ['phone' => $donorStats['phone']]) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold shadow-sm transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Catat Donasi Manual</span>
            </a>
            <a href="https://wa.me/{{ $donorStats['wa_number'] }}?text={{ urlencode('Assalamu\'alaikum Warahmatullahi Wabarakatuh Kak ' . $donorStats['name'] . ', terima kasih atas kepercayaan dan kedermawanan Kakak yang senantiasa membersamai Gerak Sedekah Cilacap (GSC). Semoga Allah SWT melipatgandakan pahala dan rezeki Kakak sekeluarga. Aamiin.') }}"
                target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                </svg>
                <span>Hubungi via WhatsApp</span>
            </a>
        </div>
    </div>

    <!-- Donor Profile Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 lg:p-8">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 pb-6 border-b border-slate-100">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#095E70] to-[#077A97] text-white flex items-center justify-center font-extrabold text-2xl shadow-md shadow-blue-950/20 flex-shrink-0">
                    {{ strtoupper(substr($donorStats['name'] ?: 'D', 0, 2)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-2xl font-black text-slate-900">{{ $donorStats['name'] }}</h2>
                        @if($donorStats['total_transactions'] > 1)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#D4EAEF] text-[#095E70] border border-[#A9D4DF]">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Donatur Loyal ({{ $donorStats['total_transactions'] }}x Berdonasi)</span>
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-y-1 gap-x-4 mt-2 text-xs text-slate-500">
                        <span class="flex items-center gap-1 font-mono font-semibold text-slate-700">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                            {{ $donorStats['phone'] }}
                        </span>

                        @if($donorStats['address'])
                            <span class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $donorStats['address'] }}
                            </span>
                        @endif

                        <span class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                            Pertama kali donasi: {{ $donorStats['first_donated_at']->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    @if($donorStats['name_variations']->count() > 1)
                        <div class="mt-2.5 flex items-center gap-1.5 text-xs text-slate-500">
                            <span class="text-slate-400">Variasi nama tercatat:</span>
                            @foreach($donorStats['name_variations'] as $vName)
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[11px] font-medium">{{ $vName }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Total Sah Kontribusi Badge -->
            <div class="p-4 rounded-xl bg-[#D4EAEF]/70 border border-[#A9D4DF] text-right min-w-[200px]">
                <p class="text-xs font-semibold text-[#077A97] uppercase tracking-wider">Total Donasi Terverifikasi</p>
                <p class="text-2xl font-black text-[#095E70] mt-1">
                    Rp {{ number_format($donorStats['total_verified_amount'], 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-[#077A97] mt-0.5 font-medium">Dari {{ $donorStats['verified_count'] }} transaksi sukses</p>
            </div>
        </div>

        <!-- 4 Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <p class="text-xs text-slate-400 font-semibold uppercase">Total Frekuensi</p>
                <p class="text-xl font-black text-slate-800 mt-1">{{ $donorStats['total_transactions'] }} Kali</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Seluruh inisiatif donasi</p>
            </div>

            <div class="p-4 rounded-xl bg-[#D4EAEF]/50 border border-[#A9D4DF]">
                <p class="text-xs text-[#077A97] font-semibold uppercase">Terverifikasi</p>
                <p class="text-xl font-black text-[#077A97] mt-1">{{ $donorStats['verified_count'] }} Transaksi</p>
                <p class="text-[11px] text-[#077A97] mt-0.5">Bukti transfer sah</p>
            </div>

            <div class="p-4 rounded-xl bg-amber-50/50 border border-amber-100">
                <p class="text-xs text-amber-600 font-semibold uppercase">Menunggu Verifikasi</p>
                <p class="text-xl font-black text-amber-700 mt-1">{{ $donorStats['pending_count'] }} Transaksi</p>
                <p class="text-[11px] text-amber-600 mt-0.5">Menunggu konfirmasi admin</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <p class="text-xs text-slate-400 font-semibold uppercase">Donasi Terakhir</p>
                <p class="text-sm font-bold text-slate-800 mt-1.5">{{ $donorStats['last_donated_at']->translatedFormat('d F Y') }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ $donorStats['last_donated_at']->diffForHumans() }}</p>
            </div>
        </div>

        <!-- Program-program yang pernah didukung -->
        @if($donorStats['programs_supported']->isNotEmpty())
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider mr-2">Program Yang Didukung:</span>
                @foreach($donorStats['programs_supported'] as $progTitle)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#077A97]"></i>
                        <span>{{ $progTitle }}</span>
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Donations History Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="history" class="w-5 h-5 text-[#077A97]"></i>
                <span>Riwayat Lengkap Transaksi Donatur Ini</span>
            </h3>
            <span class="text-xs text-slate-400">Total {{ $donations->count() }} transaksi tercatat</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5">No. Transaksi</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Program Donasi</th>
                        <th class="px-6 py-3.5">Rekening Bank</th>
                        <th class="px-6 py-3.5 text-right">Nominal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Catatan / Doa</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($donations as $donation)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-xs text-slate-900 whitespace-nowrap">
                                <a href="{{ route('admin.donations.show', $donation) }}" class="text-[#077A97] hover:underline font-bold">
                                    {{ $donation->transaction_number }}
                                </a>
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                <div>{{ $donation->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $donation->created_at->format('H:i') }} WIB</div>
                            </td>

                            <td class="px-6 py-4 text-xs">
                                @if($donation->program)
                                    <div class="font-semibold text-slate-900">{{ $donation->program->title }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $donation->program->category }}</div>
                                @else
                                    <span class="text-purple-700 font-medium">Donasi Umum</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-xs whitespace-nowrap">
                                <span class="font-semibold text-slate-800">{{ $donation->bankAccount->bank_name ?? '-' }}</span>
                                <div class="font-mono text-[11px] text-slate-400">{{ $donation->bankAccount->account_number ?? '' }}</div>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 text-sm">
                                    Rp {{ number_format($donation->amount, 0, ',', '.') }}
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $donation->status_badge_class }}">
                                    {{ $donation->status_label }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-500 max-w-xs truncate">
                                @if($donation->notes)
                                    <span class="italic text-slate-600">"{{ $donation->notes }}"</span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.donations.show', $donation) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                    <span>Detail</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
