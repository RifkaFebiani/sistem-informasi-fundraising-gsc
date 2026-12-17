@extends('layouts.public')

@section('title', 'Instruksi Pembayaran - ' . $donation->transaction_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8 pb-14 space-y-8">
    <!-- Status Editorial Eyebrow & Heading -->
    <div class="text-center space-y-2.5">
        @if($donation->status === 'cancelled')
            <div class="inline-flex items-center justify-center gap-3">
                <span class="w-8 h-[2px] bg-[#DC2626] inline-block shrink-0"></span>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#DC2626]">Transaksi Kedaluwarsa</span>
                <span class="w-8 h-[2px] bg-[#DC2626] inline-block shrink-0"></span>
            </div>
            <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">Transaksi Dibatalkan</h1>
            <p class="text-xs sm:text-sm text-[#475569] max-w-lg mx-auto">
                Batas waktu pembayaran 24 jam untuk transaksi ini telah berakhir.
            </p>
        @else
            <div class="inline-flex items-center justify-center gap-3">
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">Transaksi Berhasil Diterbitkan</span>
                <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            </div>
            <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">Instruksi Transfer Manual</h1>
            <p class="text-xs sm:text-sm text-[#475569] max-w-lg mx-auto leading-[1.625]">
                Selesaikan transfer ke rekening resmi Gerak Sedekah Cilacap sesuai nominal unik di bawah ini.
            </p>
        @endif
    </div>

    <!-- Transaction Summary Card -->
    <div class="bg-white rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/60 overflow-hidden">
        <!-- Top Status Banner: Dominan #077A97 Statement Gradient -->
        <div class="p-6 sm:p-7 bg-statement text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] text-[#D4EAEF] uppercase tracking-[0.05em] font-bold">Nomor Transaksi Unik</p>
                <div class="flex items-center gap-2.5 mt-1">
                    <span class="text-2xl sm:text-3xl font-black font-mono text-white" id="trxNum">{{ $donation->transaction_number }}</span>
                    <button type="button" onclick="copyText('{{ $donation->transaction_number }}', 'No. Transaksi')"
                        class="p-2 rounded bg-white/15 hover:bg-white/25 text-white text-xs transition-all cursor-pointer active:scale-95 shadow-sm" title="Salin No. Transaksi">
                        <i data-lucide="copy" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded text-xs font-extrabold bg-white text-[#077A97] shadow-sm">
                    {{ $donation->status_label }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Nominal Box -->
            <div class="p-6 rounded bg-[#EDF6F8] border-2 border-[#077A97]/30 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div>
                            <span class="text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em]">Nominal yang Harus Ditransfer</span>
                        </div>
                        <div class="text-3xl sm:text-4xl font-black text-[#077A97] tracking-tight mt-1.5">
                            Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <button type="button" onclick="copyText('{{ $donation->total_amount }}', 'Nominal Transfer')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold uppercase tracking-[0.05em] shadow-sm transition-all cursor-pointer active:scale-[0.98]">
                            <i data-lucide="copy" class="w-4 h-4"></i>
                            <span>Salin Nominal</span>
                        </button>
                    </div>
                </div>

                @if($donation->unique_code > 0)
                    <div class="pt-3 border-t border-[#D4EAEF] flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                        <div class="flex items-center flex-wrap gap-2 text-[#475569]">
                            <span>Nominal Pokok: <strong class="text-[#0F172A] font-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></span>
                            <span>•</span>
                            <span class="text-[#077A97] font-bold bg-white px-2.5 py-0.5 rounded border border-[#D4EAEF] font-mono">
                                Biaya Layanan: +{{ $donation->unique_code }}
                            </span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#B45309] bg-amber-50 px-2.5 py-1 rounded border border-amber-200">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-[#F59E0B] flex-shrink-0"></i>
                            <span>Transfer <strong>persis 3 digit terakhir</strong> agar verifikasi otomatis</span>
                        </div>
                    </div>
                @else
                    <p class="text-[11px] text-[#64748B] pt-2 border-t border-[#D4EAEF]">Transfer tepat sejumlah nominal di atas (nominal murni).</p>
                @endif
            </div>

            <!-- Pilihan Rekening Resmi Tujuan Transfer -->
            <div class="space-y-3.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <p class="text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em] flex items-center gap-1.5">
                        <i data-lucide="landmark" class="w-4 h-4 text-[#077A97]"></i>
                        <span>Pilihan Rekening Resmi Tujuan Transfer</span>
                    </p>
                    <span class="text-[11px] text-[#64748B]">Silakan transfer ke salah satu rekening resmi di bawah ini:</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($bankAccounts ?? ($donation->bankAccount ? collect([$donation->bankAccount]) : \App\Models\BankAccount::where('is_active', true)->get()) as $bank)
                        <div class="p-5 rounded bg-white border border-[#E2E8F0] hover:border-[#78B7C6] shadow-sm hover:shadow-md transition-all flex flex-col justify-between group relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-[#077A97] opacity-0 group-hover:opacity-100 transition-opacity"></div>

                            <div>
                                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0] gap-2">
                                    <div class="flex items-center gap-2.5">
                                        @if($bank->logo_url)
                                            <div class="w-14 h-8 rounded bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center p-1 overflow-hidden shrink-0">
                                                <img src="{{ $bank->logo_url }}" alt="Logo {{ $bank->short_name }}" class="max-h-full max-w-full object-contain">
                                            </div>
                                        @else
                                            <div class="w-8 h-8 rounded bg-[#077A97] text-white flex items-center justify-center font-bold text-xs shadow-2xs shrink-0">
                                                <i data-lucide="landmark" class="w-4 h-4"></i>
                                            </div>
                                        @endif
                                        <span class="text-xs font-extrabold text-[#0F172A] uppercase tracking-wider">{{ $bank->bank_name }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-[#059669] uppercase tracking-[0.05em] shrink-0">
                                        Rekening Resmi
                                    </span>
                                </div>

                                <div class="py-3">
                                    <p class="text-[11px] text-[#64748B] font-medium">Nomor Rekening:</p>
                                    <p class="text-2xl font-mono font-extrabold text-[#0F172A] mt-0.5 select-all">{{ $bank->account_number }}</p>
                                    <p class="text-xs text-[#475569] mt-1.5">Atas Nama: <strong class="text-[#0F172A] font-semibold">{{ $bank->account_name }}</strong></p>
                                    @if($bank->branch)
                                        <p class="text-[11px] text-[#64748B] mt-0.5">Cabang: {{ $bank->branch }}</p>
                                    @endif
                                </div>
                            </div>

                            <button type="button" onclick="copyText('{{ $bank->account_number }}', 'Nomor Rekening {{ $bank->bank_name }}')"
                                class="w-full mt-2 py-2.5 px-3 rounded bg-[#EDF6F8] hover:bg-[#077A97] text-[#077A97] hover:text-white border border-[#D4EAEF] hover:border-[#077A97] text-xs font-bold uppercase tracking-[0.05em] transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs active:scale-[0.98]">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>Salin Nomor Rekening</span>
                            </button>
                        </div>
                    @empty
                        <div class="col-span-2 p-4 rounded bg-[#F8FAFC] text-[#475569] text-xs">
                            Hubungi admin untuk info nomor rekening resmi.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rincian Donasi -->
            <div class="p-4 rounded bg-[#F8FAFC] border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="flex items-start gap-3">
                    <div class="p-2 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] shadow-2xs mt-0.5">
                        <i data-lucide="folder-heart" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="text-[#64748B] text-[11px] block">Program Donasi:</span>
                        <span class="font-bold text-[#0F172A] block mt-0.5">
                            {{ $donation->program ? $donation->program->title : 'Donasi Umum GSC' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="p-2 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] shadow-2xs mt-0.5">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="text-[#64748B] text-[11px] block">Nama Donatur:</span>
                        <span class="font-bold text-[#0F172A] block mt-0.5">
                            {{ $donation->donor_name }} {{ $donation->is_anonymous ? '(Hamba Allah)' : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Langkah Selanjutnya -->
            <div class="pt-2 space-y-4">
                @if($donation->status === 'verified')
                    <div class="p-6 rounded bg-emerald-50 border border-emerald-200 text-[#047857] text-xs space-y-3">
                        <div class="space-y-1">
                            <p class="font-bold text-base flex items-center gap-2 text-[#047857]">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-[#059669]"></i>
                                Alhamdulillah, Donasi Telah Terverifikasi Sah!
                            </p>
                            <p class="text-[#334155]">Terima kasih atas kebaikan Anda. Dana telah tercatat pada mutasi kas resmi bendahara Gerak Sedekah Cilacap.</p>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-center gap-2.5">
                            <a href="{{ route('donation.receipt', $donation->transaction_number) }}" target="_blank"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-all">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                                <span>Cetak / Unduh Kuitansi Sah Donasi</span>
                            </a>
                            <a href="{{ route('programs.index') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-3 rounded bg-white hover:bg-[#EDF6F8] text-[#077A97] border-[1.5px] border-[#077A97] font-bold text-xs uppercase tracking-[0.05em] transition-colors">
                                <span>Donasi Program Lain</span>
                            </a>
                        </div>
                    </div>
                @elseif($donation->status === 'action_needed')
                    <div class="p-6 rounded bg-red-50 border border-red-200 text-[#DC2626] text-xs space-y-3">
                        <p class="font-bold text-sm flex items-center gap-1.5">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-[#DC2626]"></i>
                            Perhatian dari Bendahara GSC:
                        </p>
                        <p class="italic bg-white p-3.5 rounded border border-red-200 text-[#0F172A]">"{{ $donation->verification_notes }}"</p>
                        @php
                            $waActionHelp = rawurlencode("Halo Admin GSC, saya ingin konfirmasi terkait catatan transaksi donasi:\n\n• No. Trx: {$donation->transaction_number}\n• Nama: {$donation->donor_name}\n\nMohon bantuannya. Terima kasih.");
                        @endphp
                        <div class="pt-1">
                            <a href="https://wa.me/6285701223333?text={{ $waActionHelp }}" target="_blank"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-[#DC2626] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-colors">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                </svg>
                                <span>Hubungi Admin via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @elseif($donation->status === 'cancelled')
                    <div class="p-6 rounded bg-[#F8FAFC] border border-[#CBD5E1] text-[#334155] text-xs space-y-3">
                        <div class="space-y-1">
                            <p class="font-bold text-sm flex items-center gap-1.5 text-[#0F172A]">
                                <i data-lucide="x-circle" class="w-5 h-5 text-[#DC2626]"></i>
                                Transaksi Ini Telah Dibatalkan / Kedaluwarsa
                            </p>
                            <p class="text-[#475569]">
                                Batas waktu pembayaran (24 jam) untuk transaksi ini telah berakhir. Jika Anda masih ingin menyalurkan sedekah, silakan buat transaksi donasi baru.
                            </p>
                        </div>
                        <div class="pt-1 flex flex-wrap gap-2.5">
                            <a href="{{ route('donation.form') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-[0.05em] shadow-sm transition-colors">
                                <span>Buat Transaksi Donasi Baru</span>
                            </a>
                            <a href="https://wa.me/6285701223333?text=Halo%20Admin%20GSC,%20saya%20ingin%20konfirmasi%20terkait%20transaksi%20kedaluwarsa:%20{{ $donation->transaction_number }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded bg-white hover:bg-[#EDF6F8] border border-[#CBD5E1] text-[#334155] font-semibold text-xs transition-colors">
                                <svg class="w-4 h-4 fill-current text-[#25D366] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                </svg>
                                <span>Bantuan Admin via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @else
                    @php
                        $waConfirmText = rawurlencode("Halo Admin GSC, saya ingin konfirmasi pembayaran donasi saya:\n\n• No. Transaksi: {$donation->transaction_number}\n• Nama: {$donation->donor_name}\n• Nominal Transfer: Rp " . number_format($donation->total_amount, 0, ',', '.') . "\n\nMohon bantuannya untuk pengecekan dan verifikasi (atau jika ada kendala/salah nominal). Terima kasih.");
                        $waConfirmUrl = "https://wa.me/6285701223333?text={$waConfirmText}";
                    @endphp
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-1">
                            <h3 class="text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em] flex items-center gap-2">
                                <i data-lucide="list-ordered" class="w-4 h-4 text-[#077A97]"></i>
                                <span>Langkah Selanjutnya</span>
                            </h3>
                            <span class="text-[11px] font-bold text-[#059669]">
                                Konfirmasi via WhatsApp
                            </span>
                        </div>

                        <div class="p-6 rounded bg-[#F8FAFC] border border-[#E2E8F0] space-y-4">
                            <div class="space-y-3.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-[#077A97] text-white flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5 shadow-2xs">
                                        1
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#334155] leading-[1.625]">
                                        Silakan lakukan transfer tepat sebesar <strong class="text-[#077A97] font-black">Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</strong> sebelum 24 jam.
                                    </p>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-[#077A97] text-white flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5 shadow-2xs">
                                        2
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#334155] leading-[1.625]">
                                        Setelah melakukan transfer, silakan langsung konfirmasi melalui <a href="{{ $waConfirmUrl }}" target="_blank" class="font-bold text-[#059669] hover:text-[#047857] underline underline-offset-2">WhatsApp Admin GSC</a> (atau klik tombol di bawah). Pesan konfirmasi sudah tersedia dalam template otomatis, jadi Anda tinggal kirim saja.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center gap-2.5">
                                <a href="{{ route('donation.check') }}"
                                    class="w-full sm:flex-1 py-3 px-4 rounded bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold uppercase tracking-[0.05em] text-center shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer">
                                    <span>Cek Status Donasi</span>
                                </a>

                                <a href="{{ $waConfirmUrl }}" target="_blank"
                                    class="w-full sm:flex-1 py-3 px-4 rounded bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold uppercase tracking-[0.05em] text-center shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                    </svg>
                                    <span>Konfirmasi ke WhatsApp Admin</span>
                                </a>
                            </div>

                            <p class="text-[11px] text-[#64748B] text-center">
                                *Klik tombol WhatsApp di atas setelah transfer — pesan konfirmasi berisi No. Transaksi, Nama, dan Nominal sudah otomatis terisi.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Petunjuk Tracking Tanpa Akun -->
            <div class="p-4 rounded bg-[#EDF6F8] border border-[#D4EAEF] text-xs text-[#334155] space-y-2">
                <p class="font-bold text-[#0F172A] flex items-center gap-1.5">
                    <i data-lucide="bookmark" class="w-4 h-4 text-[#077A97]"></i>
                    Simpan Informasi Transaksi Ini
                </p>
                <p class="leading-[1.625]">
                    Anda dapat memantau status verifikasi donasi ini kapan saja melalui menu <strong>Status Donasi</strong> cukup dengan memasukkan Nomor WhatsApp Anda: <strong class="text-[#0F172A] font-mono">{{ $donation->donor_phone }}</strong> (atau nomor transaksi).
                </p>
                <div class="pt-1">
                    <a href="{{ route('donation.check') }}" class="text-[#077A97] hover:text-[#095E70] hover:underline font-bold inline-flex items-center gap-1">
                        <span>Halaman Cek Status Donasi &raquo;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Toast Notification for Copy -->
<div id="copyToast" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50 bg-[#0F172A] text-white text-xs font-bold py-2.5 px-4 rounded shadow-xl flex items-center gap-2 opacity-0 pointer-events-none transition-all duration-300">
    <i data-lucide="check-circle" class="w-4 h-4 text-[#78B7C6]"></i>
    <span id="copyToastMsg">Berhasil disalin!</span>
</div>

@push('scripts')
<script>
    let toastTimer = null;
    function copyText(text, label) {
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('copyToast');
            const msg = document.getElementById('copyToastMsg');
            if (toast && msg) {
                msg.textContent = label + ' berhasil disalin!';
                toast.classList.remove('opacity-0', 'pointer-events-none');
                toast.classList.add('opacity-100');
                if (typeof lucide !== 'undefined') lucide.createIcons();
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toast.classList.remove('opacity-100');
                    toast.classList.add('opacity-0', 'pointer-events-none');
                }, 2200);
            } else {
                alert(label + ' berhasil disalin: ' + text);
            }
        }).catch(err => {
            prompt('Salin teks berikut:', text);
        });
    }
</script>
@endpush
@endsection
