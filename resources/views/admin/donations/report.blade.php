<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Donasi - Yayasan Gerak Sedekah Cilacap</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=gsc2026">

    <!-- Google Fonts: Plus Jakarta Sans (300 - 900) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
                    },
                    borderRadius: {
                        'none': '0px', 'sm': '5px', 'DEFAULT': '5px', 'md': '5px',
                        'lg': '5px', 'xl': '5px', '2xl': '5px', '3xl': '5px', 'full': '9999px',
                    },
                    colors: {
                        primary: {
                            50: '#EDF6F8', 100: '#D4EAEF', 200: '#A9D4DF', 300: '#78B7C6', 400: '#3D9AB1',
                            500: '#0A8AA9', 600: '#077A97', 700: '#095E70', 800: '#074B5A', 900: '#053A46', 950: '#03252E',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F1F6F7;
            color: #0F172A;
        }
        .font-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            letter-spacing: 0.04em;
        }
        .bg-statement {
            background-image:
                repeating-linear-gradient(
                    -45deg,
                    rgba(255, 255, 255, 0.045) 0px,
                    rgba(255, 255, 255, 0.045) 2px,
                    transparent 2px,
                    transparent 14px
                ),
                linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .report-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
            @page {
                size: A4 landscape;
                margin: 10mm 12mm;
            }
        }
    </style>
</head>
<body class="py-6 sm:py-10 text-[#334155]">

    <!-- Non-Print Top Bar (Dominan #077A97) -->
    <div class="no-print max-w-7xl mx-auto px-4 mb-6">
        <div class="bg-statement text-white rounded p-4 shadow-xl flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.donations.index', request()->all()) }}"
                   class="p-2 rounded bg-white/15 hover:bg-white/25 text-white transition-colors flex items-center gap-1.5 text-xs font-bold">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Panel Admin</span>
                </a>
                <div class="border-l border-white/25 pl-3">
                    <span class="text-[11px] text-[#FCD34D] font-bold uppercase tracking-[0.15em] block">Mode Cetak Dokumen Resmi</span>
                    <h3 class="text-sm font-bold text-white">Laporan Rekapitulasi Donasi LPJ</h3>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.donations.export', request()->all()) }}"
                   class="px-4 py-2 rounded bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold uppercase tracking-[0.05em] transition-colors flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    <span>Unduh Excel (.xlsx)</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="px-4 py-2 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] text-xs font-bold uppercase tracking-[0.05em] transition-all flex items-center gap-1.5 shadow-md cursor-pointer">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Sekarang / Simpan PDF</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Official Report Document Paper -->
    <div class="report-container max-w-7xl mx-auto bg-white rounded shadow-md border border-[#E2E8F0] p-8 sm:p-12">
        
        <!-- KOP SURAT RESMI YAYASAN GERAK SEDEKAH CILACAP -->
        <div class="pb-4 border-b-2 border-[#077A97]">
            <div class="flex items-center justify-between gap-6">
                <!-- Logo & Identitas Lembaga -->
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/receipt/logo_kop_white.png') }}?v=6"
                         alt="Logo Yayasan Gerak Sedekah Cilacap"
                         class="h-20 w-auto object-contain flex-shrink-0">
                    <div>
                        <h1 class="text-xl sm:text-2xl font-black text-[#077A97] tracking-tight uppercase leading-none">
                            YAYASAN GERAK SEDEKAH CILACAP
                        </h1>
                        <p class="text-xs font-bold text-[#095E70] mt-1 tracking-wide uppercase">
                            LEMBAGA PENGELOLA AMAL, INFAK, DAN SEDEKAH TERPERCAYA KABUPATEN CILACAP
                        </p>
                        <p class="text-[11px] text-[#475569] font-medium leading-relaxed mt-0.5">
                            Sekretariat: Perum Puri Tanjung Intan No. B2, Karang Lor, Gunungsimping, Cilacap Tengah 53224
                        </p>
                        <p class="text-[10px] text-[#64748B] font-medium">
                            Layanan Donasi WA: 0857-0122-3333 • Email: geraksedekahcilacap@gmail.com
                        </p>
                    </div>
                </div>

                <!-- Nomor & Metadata Cetak Formal -->
                <div class="text-right flex-shrink-0 text-xs text-[#475569] hidden sm:block">
                    <div class="inline-block bg-[#EDF6F8] rounded px-3.5 py-2 border border-[#D4EAEF] text-left">
                        <p class="text-[10px] uppercase font-bold text-[#077A97]">Kode Dokumen</p>
                        <p class="font-mono font-bold text-[#0F172A]">LPJ-GSC-{{ now()->format('Ym-d') }}</p>
                        <p class="text-[10px] text-[#64748B] mt-1">Dicetak: {{ now()->translatedFormat('d/m/Y H:i') }} WIB</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-b border-[#D4EAEF] mt-0.5 mb-6"></div>

        <!-- Judul Laporan & Parameter Filter -->
        <div class="text-center mb-6 space-y-1">
            <h2 class="text-lg sm:text-xl font-black text-[#0F172A] uppercase tracking-wide">
                @if(($fundType ?? '') === 'zakat')
                    LAPORAN REKAPITULASI DANA ZAKAT (8 ASNAF)
                @elseif(($fundType ?? '') === 'wakaf')
                    LAPORAN REKAPITULASI DANA WAKAF
                @elseif(($fundType ?? '') === 'donasi')
                    LAPORAN REKAPITULASI TRANSAKSI DONASI &amp; SEDEKAH
                @else
                    LAPORAN REKAPITULASI TRANSAKSI DONASI, SEDEKAH, ZAKAT &amp; WAKAF
                @endif
            </h2>
            <p class="text-xs text-[#475569] font-medium">
                @if($startDate && $endDate)
                    Periode: <strong class="text-[#0F172A]">{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</strong> s/d <strong class="text-[#0F172A]">{{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</strong>
                @elseif($startDate)
                    Periode: Mulai <strong class="text-[#0F172A]">{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</strong> s/d Hari Ini
                @elseif($endDate)
                    Periode: Sampai dengan <strong class="text-[#0F172A]">{{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</strong>
                @else
                    Periode: <strong class="text-[#0F172A]">Seluruh Periode Pembukuan</strong>
                @endif

                @if(($fundType ?? '') === 'zakat')
                    • Jenis Dana: <strong class="text-[#059669]">Khusus Zakat (8 Asnaf)</strong>
                @elseif(($fundType ?? '') === 'wakaf')
                    • Jenis Dana: <strong class="text-[#B45309]">Khusus Wakaf</strong>
                @elseif(($fundType ?? '') === 'donasi')
                    • Jenis Dana: <strong class="text-[#077A97]">Donasi &amp; Sedekah</strong>
                @endif
                
                @if($selectedProgram)
                    • Program: <strong class="text-[#077A97]">{{ $selectedProgram->title }}</strong>
                @endif

                @if($status)
                    • Status: <strong class="text-[#0F172A] uppercase">{{ str_replace('_', ' ', $status) }}</strong>
                @endif
            </p>
        </div>

        <!-- Ringkasan Finansial Eksekutif -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <div class="p-3.5 rounded border border-[#E2E8F0] bg-[#F8FAFC]">
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-[0.05em] block">Total Transaksi Masuk</span>
                <span class="text-lg font-black text-[#0F172A]">{{ number_format($donations->count(), 0, ',', '.') }} Transaksi</span>
                <span class="text-[10px] text-[#64748B] block mt-0.5">Sesuai kriteria filter aktif</span>
            </div>

            <div class="p-3.5 rounded border border-[#A9D4DF] bg-[#EDF6F8]">
                <span class="text-[11px] font-bold text-[#077A97] uppercase tracking-[0.05em] block">Total Terverifikasi Sah Masuk</span>
                <span class="text-lg font-black text-[#077A97]">Rp {{ number_format($verifiedAmount, 0, ',', '.') }}</span>
                <span class="text-[10px] text-[#095E70] block mt-0.5">{{ $verifiedCount }} transaksi dana sah masuk mutasi kas GSC</span>
            </div>

            <div class="p-3.5 rounded border border-[#E2E8F0] bg-[#F8FAFC]">
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-[0.05em] block">Akumulasi Seluruh Nominal</span>
                <span class="text-lg font-black text-[#334155]">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                <span class="text-[10px] text-[#64748B] block mt-0.5">Termasuk transaksi belum diverifikasi / proses</span>
            </div>
        </div>

        <!-- Tabel Rekapitulasi Rinci (Header Solid #077A97) -->
        <div class="overflow-x-auto border border-[#CBD5E1] rounded mb-8">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-[#077A97] text-white uppercase font-bold text-[10.5px]">
                    <tr>
                        <th class="py-2.5 px-3 text-center w-10 border-r border-white/20">No</th>
                        <th class="py-2.5 px-3 border-r border-white/20">No. Transaksi</th>
                        <th class="py-2.5 px-3 border-r border-white/20">Waktu</th>
                        <th class="py-2.5 px-3 border-r border-white/20">Donatur</th>
                        <th class="py-2.5 px-3 border-r border-white/20">No. WhatsApp</th>
                        <th class="py-2.5 px-3 border-r border-white/20">Program Penyaluran</th>
                        <th class="py-2.5 px-3 border-r border-white/20">Rekening Tujuan</th>
                        <th class="py-2.5 px-3 text-right border-r border-white/20">Nominal (Rp)</th>
                        <th class="py-2.5 px-3 text-center border-r border-white/20">Status</th>
                        <th class="py-2.5 px-3">Verifikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($donations as $index => $d)
                        <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }}">
                            <td class="py-2 px-3 text-center text-slate-500 border-r border-slate-200 font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-2 px-3 font-mono font-bold text-slate-900 border-r border-slate-200 whitespace-nowrap">
                                {{ $d->transaction_number }}
                            </td>
                            <td class="py-2 px-3 text-slate-600 border-r border-slate-200 whitespace-nowrap">
                                <div>{{ $d->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $d->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-2 px-3 border-r border-slate-200">
                                <span class="font-bold text-slate-900">{{ $d->donor_name }}</span>
                                @if($d->is_anonymous)
                                    <span class="text-[10px] text-slate-500 block italic">(Hamba Allah / Anonim)</span>
                                @endif
                            </td>
                            <td class="py-2 px-3 font-mono text-slate-600 border-r border-slate-200 whitespace-nowrap">
                                {{ $d->donor_phone }}
                            </td>
                            <td class="py-2 px-3 text-slate-800 border-r border-slate-200 font-medium">
                                {{ $d->program ? $d->program->title : 'Sedekah GSC' }}
                            </td>
                            <td class="py-2 px-3 text-slate-600 border-r border-slate-200 whitespace-nowrap">
                                {{ $d->bankAccount ? $d->bankAccount->bank_name : '-' }}
                            </td>
                            <td class="py-2 px-3 text-right font-mono font-bold text-slate-900 border-r border-slate-200 whitespace-nowrap">
                                {{ number_format($d->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-3 text-center border-r border-slate-200 whitespace-nowrap">
                                @if($d->status === \App\Models\Donation::STATUS_VERIFIED)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Sah / Terverifikasi
                                    </span>
                                @elseif($d->status === \App\Models\Donation::STATUS_PENDING_VERIFICATION)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($d->status === \App\Models\Donation::STATUS_ACTION_NEEDED)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        Perlu Tindak Lanjut
                                    </span>
                                @elseif($d->status === \App\Models\Donation::STATUS_PENDING_PAYMENT)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                        Belum Bayar
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-300">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-2 px-3 text-slate-600 text-[11px] whitespace-nowrap">
                                {{ $d->verifier ? $d->verifier->name : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400 italic">
                                Tidak ada data transaksi donasi yang sesuai dengan rentang filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-[#F8FAFC] font-bold border-t-2 border-[#077A97] text-[#0F172A]">
                    <tr>
                        <td colspan="7" class="py-2.5 px-4 text-right uppercase tracking-wider text-[11px]">
                            Total Dana Sah Terverifikasi Masuk Kas:
                        </td>
                        <td class="py-2.5 px-3 text-right font-mono text-xs text-[#077A97] bg-[#EDF6F8] border-x border-[#CBD5E1]">
                            Rp {{ number_format($verifiedAmount, 0, ',', '.') }}
                        </td>
                        <td colspan="2" class="py-2.5 px-3 text-left text-[10px] text-[#64748B] font-normal">
                            Dari {{ $verifiedCount }} transaksi sah
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" class="py-2 px-4 text-right uppercase tracking-wider text-[11px] text-[#475569] font-semibold">
                            Total Akumulasi Keseluruhan Transaksi:
                        </td>
                        <td class="py-2 px-3 text-right font-mono text-xs text-[#0F172A] border-x border-[#CBD5E1]">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </td>
                        <td colspan="2" class="py-2 px-3 text-left text-[10px] text-[#64748B] font-normal">
                            Seluruh status transaksi
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Bagian Pengesahan / Tanda Tangan Formal Laporan -->
        <div class="mt-8 pt-4 border-t border-slate-200">
            <div class="grid grid-cols-2 gap-8 text-center">
                <!-- Kolom Kiri: Mengetahui Ketua Yayasan -->
                <div class="space-y-1">
                    <p class="text-xs text-slate-600">Mengetahui,</p>
                    <p class="text-xs font-bold text-slate-900 uppercase">Ketua Yayasan Gerak Sedekah Cilacap</p>
                    <div class="h-24 flex items-center justify-center">
                        <!-- Ruang tanda tangan basah -->
                    </div>
                    <p class="text-xs font-bold text-slate-900 underline uppercase tracking-wide">
                        ( ............................................................ )
                    </p>
                    <p class="text-[10px] text-slate-500">Ketua Yayasan GSC</p>
                </div>

                <!-- Kolom Kanan: Bendahara Pembuat Laporan -->
                <div class="space-y-1">
                    <p class="text-xs text-slate-600">
                        Cilacap, {{ now()->translatedFormat('d F Y') }}
                    </p>
                    <p class="text-xs font-bold text-slate-900 uppercase">Petugas Bendahara Yayasan GSC</p>
                    <div class="h-24 flex items-center justify-center">
                        <img src="{{ asset('images/receipt/ttd_cap_combined.png') }}?v=1"
                             alt="Tanda Tangan & Cap Bendahara GSC"
                             class="h-20 w-auto object-contain pointer-events-none">
                    </div>
                    <p class="text-xs font-bold text-slate-900 underline uppercase tracking-wide">
                        ( {{ auth()->user()->name ?? 'BENDAHARA GSC' }} )
                    </p>
                    <p class="text-[10px] text-slate-500">Pengurus & Bendahara Kas</p>
                </div>
            </div>
        </div>

        <!-- Footer Catatan Kaki Resmi -->
        <div class="mt-10 pt-3 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400">
            <span>Dokumen ini diterbitkan secara resmi melalui Sistem Informasi Fundraising Yayasan Gerak Sedekah Cilacap.</span>
            <span>Halaman 1 dari 1</span>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

