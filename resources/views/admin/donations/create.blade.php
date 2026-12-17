@extends('layouts.admin')

@section('title', 'Catat Donasi Manual')
@section('page_title', 'Catat Donasi Manual')

@section('content')
@php
    $selectedSource = old('source', \App\Models\Donation::SOURCE_MANUAL_WA);
    $selectedStatus = old('status', \App\Models\Donation::STATUS_VERIFIED);
    $defaultPhone = old('donor_phone', $prefillDonor['donor_phone'] ?? '');
    $defaultName = old('donor_name', $prefillDonor['donor_name'] ?? '');
    $defaultAddress = old('donor_address', $prefillDonor['donor_address'] ?? '');
    $defaultDate = old('donated_at', now()->format('Y-m-d'));
    $defaultBankId = old('bank_account_id', $bankAccounts->first()?->id);
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.donations.index') }}"
            class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-0.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#077A97] transition-colors">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <a href="{{ route('admin.donations.index') }}" class="hover:text-[#077A97] transition-colors">Transaksi Donasi</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-slate-800 font-semibold">Catat Manual</span>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Catat Donasi Manual (WA / Tunai)</h2>
            <p class="text-xs text-slate-500">Catat donasi yang masuk di luar website agar otomatis sinkron dengan Rekap Donatur, Progress Program, dan Laporan Keuangan.</p>
        </div>
    </div>

    <!-- Info Box Sinkronisasi -->
    <div class="p-4 rounded-xl bg-[#D4EAEF]/60 border border-[#A9D4DF] text-[#095E70] flex items-start gap-3">
        <i data-lucide="sparkles" class="w-5 h-5 text-[#077A97] mt-0.5 flex-shrink-0"></i>
        <div class="text-xs leading-relaxed">
            <p class="font-bold">Sinkronisasi Otomatis</p>
            <p class="text-slate-600 mt-0.5">
                Setelah disimpan, transaksi otomatis mendapat <strong>Nomor Transaksi & Kuitansi Digital</strong> resmi, masuk ke <strong>Rekap Donatur</strong> (otomatis tergabung jika nomor WhatsApp sudah pernah berdonasi), serta langsung menghitung dana program tanpa biaya layanan tambahan.
            </p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.donations.store') }}" enctype="multipart/form-data" class="space-y-6" id="manualDonationForm">
            @csrf

            <!-- 1. Kanal Donasi -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5">
                    1. Kanal / Sumber Donasi <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-[#077A97] bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-[#D4EAEF]/40">
                        <input type="radio" name="source" value="{{ \App\Models\Donation::SOURCE_MANUAL_WA }}"
                            {{ $selectedSource === \App\Models\Donation::SOURCE_MANUAL_WA ? 'checked' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97] source-radio">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <i data-lucide="smartphone" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Transfer Manual (via WA)</span>
                            </p>
                            <p class="text-slate-500 mt-0.5">Donatur transfer langsung ke rekening bank GSC lalu konfirmasi lewat WhatsApp.</p>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-[#077A97] bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-[#D4EAEF]/40">
                        <input type="radio" name="source" value="{{ \App\Models\Donation::SOURCE_MANUAL_CASH }}"
                            {{ $selectedSource === \App\Models\Donation::SOURCE_MANUAL_CASH ? 'checked' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97] source-radio">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <i data-lucide="banknote" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Tunai / Langsung di Kantor</span>
                            </p>
                            <p class="text-slate-500 mt-0.5">Sedekah tunai yang diserahkan langsung kepada pengurus atau melalui kantor GSC.</p>
                        </div>
                    </label>
                </div>
                @error('source')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <hr class="border-slate-100">

            <!-- 2. Data Donatur -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                        2. Informasi Donatur
                    </h3>

                    @if($existingDonors->isNotEmpty())
                        <div class="flex items-center gap-2">
                            <label for="quickDonorSelect" class="text-[11px] font-semibold text-slate-500 whitespace-nowrap">Donatur Lama:</label>
                            <select id="quickDonorSelect"
                                class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#077A97] max-w-[240px]">
                                <option value="">-- Pilih untuk isi otomatis --</option>
                                @foreach($existingDonors as $ed)
                                    <option value="{{ $ed->donor_phone }}"
                                        data-name="{{ $ed->donor_name }}"
                                        data-address="{{ $ed->donor_address ?? '' }}"
                                        {{ $defaultPhone === $ed->donor_phone ? 'selected' : '' }}>
                                        {{ $ed->donor_name }} ({{ $ed->donor_phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="donor_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nomor WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="donor_phone" name="donor_phone" value="{{ $defaultPhone }}" required
                            placeholder="Contoh: 081234567890"
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('donor_phone') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm font-mono focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <p id="donorMatchHint" class="text-[11px] text-[#077A97] mt-1 hidden"></p>
                        @error('donor_phone')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="donor_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap Donatur <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="donor_name" name="donor_name" value="{{ $defaultName }}" required
                            placeholder="Contoh: Ibu Siti Aminah"
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('donor_name') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        @error('donor_name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="on_behalf_of" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Atas Nama <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" id="on_behalf_of" name="on_behalf_of" value="{{ old('on_behalf_of') }}"
                            placeholder="Atas Nama (misal: orang tua / keluarga)"
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('on_behalf_of') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        @error('on_behalf_of')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="donor_address" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Domisili / Alamat <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" id="donor_address" name="donor_address" value="{{ $defaultAddress }}"
                            placeholder="Contoh: Cilacap Tengah"
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('donor_address') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        @error('donor_address')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none pt-1">
                    <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-[#077A97] focus:ring-[#077A97]">
                    <span class="text-xs text-slate-700">Sembunyikan nama di halaman publik (tampil sebagai <strong>Hamba Allah</strong>)</span>
                </label>
            </div>

            <hr class="border-slate-100">

            <!-- 3. Detail Donasi -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                    3. Rincian Nominal & Program
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="program_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Program Donasi / Sedekah / Zakat / Wakaf <span class="text-rose-500">*</span>
                        </label>
                        @php
                            $regularPrograms = $programs->filter(fn ($p) => !$p->isZakat() && !$p->isWakaf());
                            $zakatPrograms = $programs->filter(fn ($p) => $p->isZakat());
                            $wakafPrograms = $programs->filter(fn ($p) => $p->isWakaf());
                            $defaultProgramId = old('program_id', $regularPrograms->firstWhere('is_general', true)?->id ?? $programs->first()?->id);
                        @endphp
                        <select id="program_id" name="program_id" required
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('program_id') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                            @if($regularPrograms->isNotEmpty())
                                <optgroup label="Program Donasi &amp; Sedekah">
                                    @foreach($regularPrograms as $program)
                                        <option value="{{ $program->id }}" {{ (string) $defaultProgramId === (string) $program->id ? 'selected' : '' }}>
                                            {{ $program->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($zakatPrograms->isNotEmpty())
                                <optgroup label="Layanan Zakat (8 Asnaf)">
                                    @foreach($zakatPrograms as $program)
                                        <option value="{{ $program->id }}" {{ (string) $defaultProgramId === (string) $program->id ? 'selected' : '' }}>
                                            {{ $program->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($wakafPrograms->isNotEmpty())
                                <optgroup label="Program Wakaf">
                                    @foreach($wakafPrograms as $program)
                                        <option value="{{ $program->id }}" {{ (string) $defaultProgramId === (string) $program->id ? 'selected' : '' }}>
                                            {{ $program->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($programs->isEmpty())
                                <option value="">Sedekah GSC</option>
                            @endif
                        </select>
                        @error('program_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="donated_at" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal Donasi / Transfer <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="donated_at" name="donated_at" value="{{ $defaultDate }}" max="{{ now()->format('Y-m-d') }}" required
                            class="w-full px-4 py-2.5 bg-slate-50 border @error('donated_at') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        @error('donated_at')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Rekening Tujuan (khusus Transfer WA) -->
                <div id="bankAccountWrapper">
                    <label for="bank_account_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Rekening Bank Tujuan <span class="text-rose-500">*</span>
                    </label>
                    <select id="bank_account_id" name="bank_account_id"
                        class="w-full px-4 py-2.5 bg-slate-50 border @error('bank_account_id') border-rose-400 @else border-slate-200 @enderror rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <option value="">-- Pilih Rekening Resmi GSC --</option>
                        @foreach($bankAccounts as $bank)
                            <option value="{{ $bank->id }}" {{ (string) $defaultBankId === (string) $bank->id ? 'selected' : '' }}>
                                {{ $bank->bank_name }} — {{ $bank->account_number }} (a.n. {{ $bank->account_name }})
                            </option>
                        @endforeach
                    </select>
                    @error('bank_account_id')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nominal -->
                <div>
                    <label for="amount" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nominal Donasi (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-500 pointer-events-none">Rp</span>
                        <input type="text" id="amount" name="amount" inputmode="numeric" value="{{ old('amount') ? number_format((int) preg_replace('/[^0-9]/', '', (string) old('amount')), 0, ',', '.') : '' }}" required
                            placeholder="100.000"
                            class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border @error('amount') border-rose-400 @else border-slate-200 @enderror rounded-xl text-base font-bold text-slate-900 focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        @foreach([50000, 100000, 250000, 500000, 1000000] as $preset)
                            <button type="button" onclick="setNominalPreset({{ $preset }})"
                                class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#D4EAEF] text-slate-700 hover:text-[#077A97] text-[11px] font-semibold transition-colors">
                                Rp {{ number_format($preset, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                    @error('amount')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- 4. Status & Lampiran Bukti -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                    4. Status Verifikasi & Arsip Bukti
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-[#077A97] bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-[#077A97] has-[:checked]:bg-[#D4EAEF]/40">
                        <input type="radio" name="status" value="{{ \App\Models\Donation::STATUS_VERIFIED }}"
                            {{ $selectedStatus === \App\Models\Donation::STATUS_VERIFIED ? 'checked' : '' }}
                            class="mt-0.5 text-[#077A97] focus:ring-[#077A97]">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800">Langsung Terverifikasi</p>
                            <p class="text-slate-500 mt-0.5">Dana sudah dipastikan masuk. Langsung menambah dana program & siap kirim kuitansi.</p>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-amber-400 bg-slate-50/50 cursor-pointer transition-colors has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/40">
                        <input type="radio" name="status" value="{{ \App\Models\Donation::STATUS_PENDING_VERIFICATION }}"
                            {{ $selectedStatus === \App\Models\Donation::STATUS_PENDING_VERIFICATION ? 'checked' : '' }}
                            class="mt-0.5 text-amber-600 focus:ring-amber-600">
                        <div class="text-xs">
                            <p class="font-bold text-slate-800">Menunggu Verifikasi Bendahara</p>
                            <p class="text-slate-500 mt-0.5">Catat dulu datanya agar Bendahara mengecek kecocokan pada mutasi rekening.</p>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="proof" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Lampiran Bukti Transfer dari WA <span class="text-slate-400 font-normal">(Opsional — JPG, PNG, atau PDF maks. 2MB)</span>
                    </label>
                    <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full px-3.5 py-2 bg-slate-50 border @error('proof') border-rose-400 @else border-slate-200 @enderror rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D4EAEF] file:text-[#095E70] hover:file:bg-[#A9D4DF] transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">Boleh dikosongkan (misal untuk donasi tunai), atau unggah screenshot struk WA untuk arsip audit.</p>
                    @error('proof')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Doa / Pesan Donatur <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="2"
                            placeholder="Contoh: Semoga berkah untuk adik-adik yatim..."
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('notes') }}</textarea>
                    </div>

                    <div>
                        <label for="verification_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Catatan Internal Petugas <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea id="verification_notes" name="verification_notes" rows="2"
                            placeholder="Contoh: Konfirmasi via WA Mba Naffisa pukul 10.15 WIB"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('verification_notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.donations.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Donasi Manual</span>
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $existingDonorsMap = $existingDonors->keyBy('donor_phone')->map(function ($d) {
        return [
            'name' => $d->donor_name,
            'address' => $d->donor_address ?? '',
            'count' => (int) $d->total_donations,
        ];
    });
@endphp

@push('scripts')
<script>
    const existingDonorsMap = @json($existingDonorsMap);

    function formatRupiahInput(value) {
        const digits = String(value).replace(/[^0-9]/g, '');
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function setNominalPreset(amount) {
        const input = document.getElementById('amount');
        if (input) {
            input.value = formatRupiahInput(amount);
            input.focus();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const amountInput = document.getElementById('amount');
        const sourceRadios = document.querySelectorAll('.source-radio');
        const bankWrapper = document.getElementById('bankAccountWrapper');
        const bankSelect = document.getElementById('bank_account_id');
        const quickDonorSelect = document.getElementById('quickDonorSelect');
        const phoneInput = document.getElementById('donor_phone');
        const nameInput = document.getElementById('donor_name');
        const addressInput = document.getElementById('donor_address');
        const matchHint = document.getElementById('donorMatchHint');

        function toggleBankSection() {
            const selected = document.querySelector('.source-radio:checked');
            const isCash = selected && selected.value === '{{ \App\Models\Donation::SOURCE_MANUAL_CASH }}';
            if (bankWrapper && bankSelect) {
                bankWrapper.classList.toggle('hidden', isCash);
                bankSelect.required = !isCash;
            }
        }

        sourceRadios.forEach(r => r.addEventListener('change', toggleBankSection));
        toggleBankSection();

        if (amountInput) {
            amountInput.addEventListener('input', function () {
                this.value = formatRupiahInput(this.value);
            });
        }

        if (quickDonorSelect) {
            quickDonorSelect.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (!this.value) return;
                phoneInput.value = this.value;
                nameInput.value = opt.dataset.name || '';
                addressInput.value = opt.dataset.address || '';
                checkDonorMatch(this.value, false);
            });
        }

        function checkDonorMatch(rawPhone, autoFillIfEmpty = true) {
            const clean = String(rawPhone || '').replace(/[^0-9]/g, '');
            const matched = existingDonorsMap[clean];
            if (matched) {
                matchHint.textContent = 'Donatur lama ditemukan (' + matched.count + 'x donasi sebelumnya) — akan otomatis digabung di Rekap Donatur.';
                matchHint.classList.remove('hidden');
                if (autoFillIfEmpty) {
                    if (!nameInput.value.trim()) nameInput.value = matched.name;
                    if (!addressInput.value.trim() && matched.address) addressInput.value = matched.address;
                }
            } else {
                matchHint.classList.add('hidden');
            }
        }

        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                checkDonorMatch(this.value, true);
            });
            if (phoneInput.value) {
                checkDonorMatch(phoneInput.value, false);
            }
        }
    });
</script>
@endpush
@endsection
