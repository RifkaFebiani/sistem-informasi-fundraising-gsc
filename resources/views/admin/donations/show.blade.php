@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $donation->transaction_number)
@section('page_title', 'Detail Transaksi')

@section('content')
@php
    $cleanPhone = preg_replace('/[^0-9]/', '', (string) $donation->donor_phone);
    if (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }
    $instructionUrl = route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]);
    $receiptUrl = route('donation.receipt', $donation->transaction_number);
    $nominalTransferLabel = $donation->unique_code > 0
        ? 'sebesar *Rp ' . number_format($donation->total_amount, 0, ',', '.') . '* (Pokok Rp ' . number_format($donation->amount, 0, ',', '.') . ' + Biaya Layanan ' . $donation->unique_code . ')'
        : 'sebesar *Rp ' . number_format($donation->amount, 0, ',', '.') . '*';

    $donorDisplayName = $donation->donor_name ?: 'Donatur';
    $programTitle = $donation->program->title ?? 'Donasi Umum GSC';
    $reason = $donation->verification_notes ? trim($donation->verification_notes) : 'Perlu konfirmasi pencocokan mutasi atau nominal transfer';

    $waMessageAction = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak " . $donorDisplayName . ",\n\nKami dari pengurus *Gerak Sedekah Cilacap (GSC)* ingin mengonfirmasi transaksi donasi Anda:\n\n📋 *Rincian Donasi:*\n• No. Transaksi: `" . $donation->transaction_number . "`\n• Program: *" . $programTitle . "*\n• Total Transfer: *Rp " . number_format($donation->total_amount, 0, ',', '.') . "*\n\nSaat ini transaksi tersebut memerlukan tindak lanjut/konfirmasi dengan catatan bendahara:\n*\"" . $reason . "\"*\n\nMohon berkenan membalas pesan WhatsApp ini (bisa disertai info/bukti transfer jika sudah transfer) agar donasi dapat segera kami verifikasi.\n\n🔗 *Rincian Transaksi:*\n" . $instructionUrl . "\n\nJazakumullah khairan katsiran.";

    $waMessageVerified = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak " . $donorDisplayName . ",\n\nAlhamdulillah, donasi Anda untuk program *" . $programTitle . "* sebesar *Rp " . number_format($donation->amount, 0, ',', '.') . "* (No. Transaksi: " . $donation->transaction_number . ") telah kami verifikasi masuk ke rekening resmi Gerak Sedekah Cilacap (GSC).\n\nKuitansi dan tanda terima sah dapat dilihat melalui tautan berikut:\n" . $receiptUrl . "\n\nJazakumullahu khairan katsiran atas amanah sedekah yang telah diberikan. Ajarakallahu fima a'thaita, wa baraka laka fima abqaita, wa ja'alahu laka thahuran. Semoga Allah membalas dengan pahala berlipat atas apa yang engkau berikan, memberkahi harta yang masih tersisa, menjadikannya penyuci dosa, serta melimpahkan kesehatan dan keberkahan bagi Anda sekeluarga. Aamiin.";

    $waMessagePending = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak " . $donorDisplayName . ",\n\nKami dari pengurus *Gerak Sedekah Cilacap (GSC)* ingin menindaklanjuti transaksi donasi Anda *#" . $donation->transaction_number . "* untuk program *" . $programTitle . "* " . $nominalTransferLabel . ".\n\nApabila Kakak sudah melakukan transfer, mohon berkenan membalas pesan WhatsApp ini agar kami segera melakukan verifikasi pada mutasi rekening. Jika belum sempat transfer, rincian rekening dapat dilihat kembali di tautan berikut:\n" . $instructionUrl . "\n\nJazakumullah khairan katsiran.";

    $waMessageCancelled = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak " . $donorDisplayName . ",\n\nKami dari pengurus *Gerak Sedekah Cilacap (GSC)* menginformasikan bahwa transaksi donasi *#" . $donation->transaction_number . "* (" . $programTitle . ") " . $nominalTransferLabel . " saat ini berstatus *Dibatalkan / Kedaluwarsa* karena telah melewati batas waktu 24 jam.\n\nApabila Kakak sebenarnya sudah telanjur transfer, mohon balas pesan ini agar kami bantu pengecekan. Jika masih ingin berdonasi, Kakak dapat membuat transaksi baru di website GSC.\n\nJazakumullah khairan katsiran.";
@endphp
<div class="space-y-6">
    <!-- Top Bar with Back Button & Status -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.donations.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold font-mono text-slate-900">{{ $donation->transaction_number }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $donation->status_badge_class }}">
                        {{ $donation->status_label }}
                    </span>
                </div>
                <p class="text-xs text-slate-500">Dibuat pada {{ $donation->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-1.5 bg-white border border-slate-200/90 rounded-xl p-1 pr-1.5 shadow-2xs">
                <span class="text-[11px] font-semibold text-slate-500 pl-2">Token Donatur:</span>
                <code class="px-2 py-1 bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg font-mono cursor-pointer hover:bg-slate-100 transition-colors"
                    title="Klik untuk salin token 40 karakter: {{ $donation->tracking_token }}"
                    onclick="copyToClipboard(this, '{{ $donation->tracking_token }}', 'Token Tersalin!')">
                    {{ substr($donation->tracking_token, 0, 16) }}...
                </code>
                <button type="button"
                    onclick="copyToClipboard(this, '{{ route('donation.instruction', ['transaction_number' => $donation->transaction_number, 'token' => $donation->tracking_token]) }}', 'Link Tersalin!')"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#D4EAEF] hover:bg-[#A9D4DF] text-[#095E70] border border-[#A9D4DF] text-xs font-semibold transition-all cursor-pointer"
                    title="Salin tautan halaman instruksi donasi untuk donatur">
                    <i data-lucide="copy" class="w-3.5 h-3.5 text-[#077A97]"></i>
                    <span class="btn-copy-label">Salin Link</span>
                </button>
            </div>

            @if(auth()->user()?->role === 'admin')
            <!-- Hapus Transaksi (Khusus Administrator) -->
            <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" class="inline"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen data donasi #{{ $donation->transaction_number }} dari {{ addslashes($donation->donor_name) }}? Tindakan ini tidak dapat dibatalkan.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    title="Hapus Transaksi (Khusus Administrator)"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 hover:text-rose-700 text-xs font-semibold shadow-sm transition-colors">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Hapus</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Transaction & Donor Details (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Card Rincian Nominal & Program -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="circle-dollar-sign" class="w-4 h-4 text-[#077A97]"></i>
                        <span>Rincian Pembayaran</span>
                    </h3>
                    <div class="text-xs text-slate-500">
                        Sumber: <span class="font-medium text-slate-800">{{ $donation->source_label }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-[#D4EAEF]/70 border border-[#A9D4DF]">
                        <p class="text-xs font-medium text-[#095E70]">
                            {{ $donation->unique_code > 0 ? 'Total Transfer (Cek di Mutasi Bank)' : 'Nominal Donasi' }}
                        </p>
                        <p class="text-2xl font-extrabold text-[#077A97] mt-0.5">
                            Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                        </p>
                        @if($donation->unique_code > 0)
                            <div class="flex items-center gap-2 text-[11px] text-[#077A97] mt-1">
                                <span>Pokok: Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                                <span>•</span>
                                <span class="font-bold text-amber-800 bg-amber-100/80 px-1.5 py-0.2 rounded font-mono">
                                    Biaya Layanan: +{{ $donation->unique_code }}
                                </span>
                            </div>
                        @else
                            <p class="text-[11px] text-[#077A97] mt-1">Nominal murni (tanpa biaya layanan)</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-xs font-medium text-slate-500">
                            {{ $donation->source === \App\Models\Donation::SOURCE_MANUAL_CASH ? 'Metode Penerimaan' : 'Rekening Tujuan Transfer' }}
                        </p>
                        @if($donation->source === \App\Models\Donation::SOURCE_MANUAL_CASH)
                            <p class="text-sm font-bold text-slate-900 mt-1">Tunai / Langsung di Kantor</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Diterima langsung secara tunai oleh pengurus GSC.</p>
                        @else
                            <p class="text-sm font-bold text-slate-900 mt-1">
                                {{ $donation->bankAccount->bank_name ?? 'Pilihan Rekening Resmi GSC' }}
                            </p>
                            @if($donation->bankAccount)
                                <p class="text-xs font-mono text-slate-600">{{ $donation->bankAccount->account_number }}</p>
                                <p class="text-[11px] text-slate-500">a.n. {{ $donation->bankAccount->account_name }}</p>
                            @else
                                <p class="text-[11px] text-slate-500">Donatur dipersilakan transfer ke BSI atau Bank Jateng Syariah.</p>
                            @endif
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-500 mb-1">Alokasi Program:</p>
                    @if($donation->program)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex items-start justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $donation->program->title }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $donation->program->category }}</p>
                            </div>
                            @if($donation->program->is_general)
                                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-purple-100 text-purple-700">Donasi Umum</span>
                            @endif
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl border border-purple-200 bg-purple-50/40 text-xs text-purple-900 font-medium">
                            Donasi Umum (Alokasi fleksibel program prioritas GSC)
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card Data Pribadi Donatur -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="user-check" class="w-4 h-4 text-[#077A97]"></i>
                            <span>Data Donatur</span>
                        </h3>
                        @if($donation->is_anonymous)
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                Anonim (Hamba Allah)
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                Nama Terbuka
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('admin.donors.show', $donation->donor_phone) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#D4EAEF] text-[#095E70] hover:bg-[#077A97] hover:text-white border border-[#A9D4DF] text-xs font-bold transition-all shadow-sm">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span>Lihat Rekap Donatur Ini</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-500">Nama Tercatat di Database:</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $donation->donor_name }}</p>
                        @if($donation->on_behalf_of)
                            <p class="text-xs text-[#077A97] font-medium mt-0.5">Atas Nama: {{ $donation->on_behalf_of }}</p>
                        @endif
                        @if($donation->is_anonymous)
                            <p class="text-[11px] text-slate-400 italic mt-0.5">Tampil di publik: "Hamba Allah"</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nomor WhatsApp:</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="font-bold text-slate-900 font-mono">{{ $donation->donor_phone }}</span>
                            @php
                                $waMessage = match ($donation->status) {
                                    'action_needed' => $waMessageAction,
                                    'verified' => $waMessageVerified,
                                    'cancelled' => $waMessageCancelled,
                                    default => $waMessagePending,
                                };
                            @endphp
                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ rawurlencode($waMessage) }}"
                                target="_blank"
                                title="Kirim Pesan WhatsApp ke Donatur"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 hover:bg-emerald-200 text-xs font-semibold transition-colors">
                                <svg class="w-3.5 h-3.5 fill-current text-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                </svg>
                                <span>Hubungi WA</span>
                            </a>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500">Alamat / Domisili:</p>
                        <p class="font-medium text-slate-800 mt-0.5">{{ $donation->donor_address ?: '-' }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500">Doa & Pesan Kebaikan:</p>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 italic text-xs mt-1">
                            "{{ $donation->notes ?: 'Tidak ada pesan khusus.' }}"
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Catatan & Log Verifikasi -->
            @if($donation->verified_by || $donation->verification_notes)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#077A97]"></i>
                        <span>Riwayat Verifikasi Bendahara</span>
                    </h3>

                    <div class="text-xs text-slate-600 space-y-1.5 pt-1">
                        @if($donation->verifier)
                            <p>Diverifikasi oleh: <strong class="text-slate-900">{{ $donation->verifier->name }}</strong></p>
                        @endif
                        @if($donation->verified_at)
                            <p>Waktu Pemeriksaan: <strong class="text-slate-900">{{ $donation->verified_at->translatedFormat('d F Y, H:i') }} WIB</strong></p>
                        @endif
                        @if($donation->verification_notes)
                            <div class="mt-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800">
                                <span class="font-semibold block text-[11px] text-slate-500 uppercase tracking-wider">Catatan Petugas:</span>
                                <p class="mt-0.5 text-xs">{{ $donation->verification_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Proof Viewer & Action Buttons (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            @if($donation->proof_file)
                <!-- Card Bukti Transfer (Hanya tampil jika donasi memiliki lampiran file) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="file-image" class="w-4 h-4 text-[#077A97]"></i>
                            <span>Lampiran Bukti Transfer</span>
                        </h3>
                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#D4EAEF] text-[#095E70] border border-[#A9D4DF]">
                            Tersedia
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="relative group rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-video flex items-center justify-center">
                            @php
                                $ext = strtolower(pathinfo($donation->proof_file, PATHINFO_EXTENSION));
                            @endphp

                            @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                                <img src="{{ route('admin.donations.proof', $donation) }}" alt="Bukti Transfer {{ $donation->transaction_number }}"
                                    class="w-full h-full object-contain">
                            @else
                                <div class="text-center p-4">
                                    <i data-lucide="file-text" class="w-10 h-10 text-slate-400 mx-auto mb-2"></i>
                                    <p class="text-xs font-semibold text-slate-700">Dokumen PDF (Bukti Transfer)</p>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">
                                Diunggah: {{ $donation->proof_uploaded_at ? $donation->proof_uploaded_at->format('d/m/Y H:i') : '-' }} WIB
                            </span>

                            <a href="{{ route('admin.donations.proof', $donation) }}" target="_blank"
                                class="inline-flex items-center gap-1 font-semibold text-[#077A97] hover:text-[#095E70] hover:underline">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Buka Ukuran Penuh</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Card Status & Tindakan Verifikasi (Bendahara) -->
            @if($donation->status === 'verified')
                <!-- Tampilan Ketika SUDAH Terverifikasi (Status Selesai & Terkunci) -->
                <div class="bg-white rounded-2xl border border-[#A9D4DF] shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-[#D4EAEF]">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#077A97]"></i>
                            <span>Status Verifikasi</span>
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-[#D4EAEF] text-[#095E70] border border-[#A9D4DF]">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#077A97]"></i>
                            <span>Terverifikasi Sah</span>
                        </span>
                    </div>

                    <!-- Banner Sukses & Bukti Mutasi -->
                    <div class="p-4 rounded-xl bg-[#D4EAEF]/60 border border-[#A9D4DF] space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#077A97] text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-[#095E70]">
                                    Dana Donasi Telah Sah Masuk Mutasi
                                </h4>
                                <p class="text-[11px] text-[#077A97] mt-0.5 leading-relaxed">
                                    Donasi ini telah disahkan dan dicatat ke dalam pembukuan resmi GSC. Tanda terima kuitansi donasi digital telah aktif dan dapat diakses oleh donatur.
                                </p>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-[#A9D4DF] text-xs text-slate-700 space-y-1.5 bg-white/80 p-3 rounded-lg border border-[#A9D4DF]">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500 text-[11px]">Diverifikasi Oleh:</span>
                                <span class="font-bold text-slate-900">{{ $donation->verifier->name ?? 'Bendahara / Pengurus' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500 text-[11px]">Waktu Verifikasi:</span>
                                <span class="font-bold text-slate-900">{{ $donation->verified_at ? $donation->verified_at->translatedFormat('d F Y, H:i') : '-' }} WIB</span>
                            </div>
                            @if($donation->verification_notes)
                                <div class="pt-1.5 border-t border-slate-100">
                                    <span class="text-slate-500 text-[11px] block">Catatan Mutasi Bank:</span>
                                    <p class="text-slate-800 font-medium text-xs mt-0.5">{{ $donation->verification_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Aksi Cepat Pasca-Verifikasi -->
                    <div class="space-y-2 pt-1">
                        <a href="{{ route('donation.receipt', $donation->transaction_number) }}" target="_blank"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-[#077A97]/20 flex items-center justify-center transition-all">
                            <span>Lihat / Cetak Kuitansi Resmi</span>
                        </a>

                        @if($donation->donor_phone)
                            @if($donation->isWaReceiptSent())
                                <div class="w-full py-2.5 px-4 rounded-xl bg-slate-100 border border-slate-200/90 text-slate-500 font-semibold text-xs flex items-center justify-center gap-1.5 cursor-not-allowed select-none" title="Pesan kuitansi telah terkirim ke WhatsApp donatur pada {{ $donation->wa_receipt_sent_at->format('d/m/Y H:i') }} WIB">
                                    <span class="text-slate-700 font-bold">Kuitansi Terkirim ke WA</span>
                                    <span class="text-[11px] text-slate-400">({{ $donation->wa_receipt_sent_at->format('H:i') }} WIB)</span>
                                </div>
                            @else
                                <form method="POST" action="{{ route('admin.donations.send_wa_receipt', $donation) }}" class="w-full">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-xs shadow-sm flex items-center justify-center transition-all cursor-pointer">
                                        <span>Kirim Kuitansi ke WA Donatur</span>
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <!-- Tombol & Formulir Koreksi Verifikasi (Collapsible) -->
                    <div class="pt-2 border-t border-slate-100">
                        <button type="button"
                            onclick="const container = document.getElementById('edit-verification-container'); container.classList.toggle('hidden'); if(typeof lucide !== 'undefined') lucide.createIcons();"
                            class="text-[11px] text-slate-500 hover:text-slate-800 flex items-center justify-center gap-1.5 w-full py-1.5 rounded-lg hover:bg-slate-50 transition-colors">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            <span>Ada kesalahan? Buka formulir koreksi verifikasi</span>
                        </button>

                        <div id="edit-verification-container" class="hidden mt-3 pt-3 border-t border-dashed border-slate-200 space-y-4">
                            <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
                                <p class="font-semibold flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-amber-600"></i>
                                    Mode Koreksi Bendahara
                                </p>
                                <p class="mt-0.5 text-amber-800">
                                    Gunakan opsi di bawah ini hanya jika terdapat kekeliruan catatan mutasi atau ingin mencabut status verifikasi.
                                </p>
                            </div>

                            <!-- Form Perbarui Catatan Mutasi -->
                            <form method="POST" action="{{ route('admin.donations.verify', $donation) }}" class="space-y-2.5">
                                @csrf
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                        Perbarui Catatan Mutasi Bank:
                                    </label>
                                    <input type="text" name="verification_notes"
                                        value="{{ old('verification_notes', $donation->verification_notes) }}"
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                                </div>
                                <button type="submit"
                                    class="w-full py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs transition-colors">
                                    Simpan Perubahan Catatan
                                </button>
                            </form>

                            <!-- Form Batalkan Verifikasi / Minta Tindak Lanjut -->
                            <form method="POST" action="{{ route('admin.donations.action-needed', $donation) }}" class="space-y-2.5 pt-2 border-t border-slate-100">
                                @csrf
                                <div>
                                    <label class="block text-[11px] font-semibold text-rose-800 mb-1">
                                        Cabut Verifikasi & Minta Tindak Lanjut:
                                    </label>
                                    <textarea name="verification_notes" rows="2" required
                                        placeholder="Jelaskan alasan pencabutan verifikasi (misal: mutasi tertukar/keliru)."
                                        class="w-full px-3 py-2 bg-rose-50/50 border border-rose-200 rounded-xl text-xs text-rose-900 focus:outline-none focus:border-rose-500 focus:bg-white transition-all"></textarea>
                                </div>
                                <button type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin membatalkan status terverifikasi transaksi ini? Status akan dikembalikan menjadi Perlu Tindak Lanjut.');"
                                    class="w-full py-2 px-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition-colors">
                                    Cabut Verifikasi (Tandai Perlu Tindak Lanjut)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @elseif($donation->status === 'cancelled')
                <!-- Tampilan Ketika Transaksi Dibatalkan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i>
                            <span>Status Transaksi</span>
                        </h3>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                            Dibatalkan
                        </span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-2">
                        <p class="font-bold text-slate-900 flex items-center gap-1.5">
                            <i data-lucide="info" class="w-4 h-4 text-slate-500"></i>
                            Transaksi Ini Telah Dibatalkan
                        </p>
                        <p class="text-[11px] text-slate-500">
                            Dana dari transaksi ini tidak dihitung dalam total perolehan program donasi.
                        </p>
                        @if($donation->verification_notes)
                            <div class="mt-2 p-2.5 rounded-lg bg-white border border-slate-200">
                                <span class="font-semibold text-[11px] text-slate-500 block">Alasan Pembatalan:</span>
                                <p class="text-xs text-slate-800 mt-0.5">{{ $donation->verification_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            @elseif($donation->status === 'action_needed')
                <!-- Tampilan Ketika Status 'Perlu Tindak Lanjut' -->
                <div class="bg-white rounded-2xl border border-rose-200/90 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                            <span>Perlu Tindak Lanjut</span>
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-rose-600"></i>
                            <span>Menunggu Donatur</span>
                        </span>
                    </div>

                    <!-- Banner Informasi Masalah & Catatan -->
                    <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200/70 space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                                <i data-lucide="help-circle" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-rose-950">
                                    Transaksi Perlu Konfirmasi Lanjutan
                                </h4>
                                <p class="text-[11px] text-rose-800 mt-0.5 leading-relaxed">
                                    Donatur kemungkinan belum mengetahui adanya kendala (seperti nominal transfer belum sesuai atau mutasi belum masuk). Silakan hubungi donatur via WhatsApp melalui tombol hijau di bawah untuk konfirmasi langsung.
                                </p>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-rose-200/60 text-xs text-slate-700 space-y-1.5 bg-white/80 p-3 rounded-lg border border-rose-100">
                            <span class="text-slate-500 text-[11px] font-semibold block">Catatan yang Diberikan Bendahara:</span>
                            <p class="text-rose-900 font-medium text-xs italic bg-rose-50 p-2.5 rounded-lg border border-rose-200">
                                "{{ $donation->verification_notes ?: 'Perlu konfirmasi pencocokan mutasi atau nominal transfer.' }}"
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Cepat: Hubungi Donatur via WhatsApp dengan Gateway Fonnte -->
                    @if($donation->donor_phone)
                        <div class="space-y-2 pt-1">
                            @if($donation->isWaActionSent())
                                <div class="w-full py-2.5 px-4 rounded-xl bg-slate-100 border border-slate-200/90 text-slate-500 font-semibold text-xs flex items-center justify-center gap-1.5 cursor-not-allowed select-none" title="Pesan konfirmasi tindak lanjut telah terkirim ke WhatsApp donatur pada {{ $donation->wa_action_sent_at->format('d/m/Y H:i') }} WIB">
                                    <span class="text-slate-700 font-bold">Pesan Tindak Lanjut Terkirim ke WA</span>
                                    <span class="text-[11px] text-slate-400">({{ $donation->wa_action_sent_at->format('H:i') }} WIB)</span>
                                </div>
                            @else
                                <form method="POST" action="{{ route('admin.donations.send_wa_action', $donation) }}" class="w-full">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-xs shadow-sm flex items-center justify-center transition-all cursor-pointer">
                                        <span>Kirim Pesan Tindak Lanjut ke WA Donatur</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <hr class="border-slate-100 my-2">

                    <!-- Tindakan Lanjutan: Jika Donatur Sudah Konfirmasi via WA -->
                    <div class="space-y-3">
                        <p class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                            Penyelesaian Transaksi:
                        </p>

                        <!-- Form Verifikasi Dana (Bila mutasi sudah sesuai) -->
                        <form method="POST" action="{{ route('admin.donations.verify', $donation) }}" class="space-y-2.5">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                    Catatan Mutasi Bank (Bila Siap Diverifikasi):
                                </label>
                                <input type="text" name="verification_notes"
                                    value="{{ old('verification_notes', 'Donasi telah dikonfirmasi donatur dan dana masuk mutasi.') }}"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                            </div>

                            <button type="submit"
                                onclick="return confirm('Apakah Anda sudah memastikan dana donasi sebesar Rp {{ number_format($donation->amount, 0, ',', '.') }} benar-benar masuk pada mutasi rekening bank resmi GSC?');"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-[#077A97]/20 flex items-center justify-center gap-2 transition-all">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                <span>Verifikasi Sekarang (Dana Masuk)</span>
                            </button>
                        </form>

                        <!-- Form Perbarui Alasan Tindak Lanjut -->
                        <form method="POST" action="{{ route('admin.donations.action-needed', $donation) }}" class="space-y-2 pt-2 border-t border-slate-100">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-rose-800 mb-1">
                                    Ubah / Perbarui Catatan untuk Donatur:
                                </label>
                                <textarea name="verification_notes" rows="2" required
                                    class="w-full px-3 py-2 bg-rose-50/50 border border-rose-200 rounded-xl text-xs text-rose-900 focus:outline-none focus:border-rose-500 focus:bg-white transition-all">{{ $donation->verification_notes }}</textarea>
                            </div>
                            <button type="submit"
                                class="w-full py-2 px-3 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 text-[11px] font-semibold transition-colors">
                                Simpan Perubahan Catatan
                            </button>
                        </form>

                        <!-- Tombol Batalkan Transaksi -->
                        <div class="pt-1">
                            <form method="POST" action="{{ route('admin.donations.cancel', $donation) }}">
                                @csrf
                                <input type="hidden" name="cancellation_notes" value="Dibatalkan: Donatur tidak menindaklanjuti konfirmasi transaksi.">
                                <button type="submit"
                                    onclick="return confirm('Yakin ingin membatalkan transaksi ini? Transaksi yang dibatalkan tidak akan dihitung dalam perolehan dana.');"
                                    class="w-full py-2 px-3 rounded-lg border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-slate-50 text-[11px] font-medium transition-colors">
                                    Batalkan Transaksi Ini
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @else
                <!-- Tampilan Ketika Belum Terverifikasi (Form Aksi Verifikasi Terbuka) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="check-square" class="w-4 h-4 text-[#077A97]"></i>
                            <span>Aksi Verifikasi Manual</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Pemeriksaan mutasi rekening bank resmi wajib dilakukan sebelum dana disahkan.
                        </p>
                    </div>

                    <!-- Form Verifikasi Berhasil -->
                    <form method="POST" action="{{ route('admin.donations.verify', $donation) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Rekening Bank Masuknya Dana (Opsional):
                            </label>
                            <select name="bank_account_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                                <option value="">-- Rekening Resmi GSC --</option>
                                @foreach($bankAccounts ?? [] as $bank)
                                    <option value="{{ $bank->id }}" {{ $donation->bank_account_id == $bank->id ? 'selected' : '' }}>
                                        {{ $bank->bank_name }} ({{ $bank->account_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Catatan Referensi Mutasi Bank (Opsional):
                            </label>
                            <input type="text" name="verification_notes"
                                value="{{ old('verification_notes', 'Dana telah terkonfirmasi masuk mutasi rekening GSC.') }}"
                                placeholder="Contoh: Mutasi BSI tgl 20/10 jam 08:30"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        </div>

                        <button type="submit"
                            onclick="return confirm('Apakah Anda sudah memastikan dana donasi sebesar Rp {{ number_format($donation->amount, 0, ',', '.') }} benar-benar masuk pada mutasi rekening bank resmi GSC?');"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-[#077A97]/20 flex items-center justify-center gap-2 transition-all">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Verifikasi Dana Diterima</span>
                        </button>
                    </form>

                    <hr class="border-slate-100 my-2">

                    <!-- Form Perlu Tindak Lanjut -->
                    <form method="POST" action="{{ route('admin.donations.action-needed', $donation) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-rose-800 mb-1">
                                Alasan Perlu Tindak Lanjut (Wajib diisi):
                            </label>
                            <textarea name="verification_notes" rows="2" required
                                placeholder="Contoh: Nominal transfer tidak sesuai kode unik, atau mutasi belum masuk di rekening bank."
                                class="w-full px-3 py-2 bg-rose-50/50 border border-rose-200 rounded-xl text-xs text-rose-900 focus:outline-none focus:border-rose-500 focus:bg-white transition-all"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-md shadow-rose-900/20 flex items-center justify-center gap-2 transition-all">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                            <span>Tandai Perlu Tindak Lanjut</span>
                        </button>
                    </form>

                    <!-- Tombol Batalkan Transaksi -->
                    <div class="pt-2">
                        <form method="POST" action="{{ route('admin.donations.cancel', $donation) }}">
                            @csrf
                            <input type="hidden" name="cancellation_notes" value="Dibatalkan oleh petugas verifikasi.">
                            <button type="submit"
                                onclick="return confirm('Yakin ingin membatalkan transaksi ini? Transaksi yang dibatalkan tidak akan dihitung dalam perolehan dana.');"
                                class="w-full py-2 px-3 rounded-lg border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-slate-50 text-[11px] font-medium transition-colors">
                                Batalkan Transaksi Ini
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyToClipboard(element, text, successMessage) {
        if (!navigator.clipboard) {
            const input = document.createElement('textarea');
            input.value = text;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showCopyFeedback(element, successMessage);
            return;
        }

        navigator.clipboard.writeText(text).then(() => {
            showCopyFeedback(element, successMessage);
        }).catch(() => {
            prompt('Salin teks berikut secara manual:', text);
        });
    }

    function showCopyFeedback(element, successMessage) {
        const label = element.querySelector('.btn-copy-label');
        if (label) {
            const originalText = label.innerText;
            label.innerText = successMessage;
            element.classList.add('bg-[#077A97]', 'text-white', 'border-[#077A97]');
            element.classList.remove('bg-[#D4EAEF]', 'text-[#095E70]', 'border-[#A9D4DF]');

            setTimeout(() => {
                label.innerText = originalText;
                element.classList.remove('bg-[#077A97]', 'text-white', 'border-[#077A97]');
                element.classList.add('bg-[#D4EAEF]', 'text-[#095E70]', 'border-[#A9D4DF]');
            }, 2000);
        } else {
            const originalText = element.innerText;
            element.innerText = successMessage;
            element.classList.add('bg-[#D4EAEF]', 'text-[#095E70]', 'border-[#A9D4DF]');

            setTimeout(() => {
                element.innerText = originalText;
                element.classList.remove('bg-[#D4EAEF]', 'text-[#095E70]', 'border-[#A9D4DF]');
            }, 2000);
        }
    }
</script>
@endpush
