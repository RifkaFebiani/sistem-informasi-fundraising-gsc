@extends('layouts.public')

@php
    $isInitialZakat = isset($selectedProgram) && $selectedProgram && $selectedProgram->isZakat();
    $isInitialFitrah = $isInitialZakat && (str_contains(strtolower($selectedProgram->slug), 'fitrah') || str_contains(strtolower($selectedProgram->title), 'fitrah'));
    $isInitialZakatMaal = $isInitialZakat && !$isInitialFitrah;
    $regularPrograms = $programs->filter(fn ($p) => !$p->isZakat());
    $zakatPrograms = $programs->filter(fn ($p) => $p->isZakat());
@endphp

@section('title', ($isInitialZakat ? 'Formulir Zakat' : 'Formulir Donasi') . ' - Gerak Sedekah Cilacap')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header -->
    <div class="text-center space-y-2">
        <div class="inline-flex items-center justify-center gap-3">
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
            <span id="formBadgeLabel" class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">
                {{ $isInitialZakat ? 'Formulir Zakat GSC' : 'Formulir Donasi GSC' }}
            </span>
            <span class="w-8 h-[2px] bg-[#077A97] inline-block shrink-0"></span>
        </div>
        <h1 id="formHeadingTitle" class="text-2xl sm:text-[32px] font-extrabold text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
            {{ $isInitialZakat ? 'Tunaikan Zakat Anda' : 'Salurkan Sedekah Anda' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#475569] max-w-lg mx-auto leading-[1.625]">
            Proses mudah tanpa perlu mendaftar atau membuat akun. Isi data di bawah ini untuk menerbitkan instruksi pembayaran resmi GSC.
        </p>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded border border-[#E2E8F0] shadow-xl shadow-slate-200/50 p-6 sm:p-10">
        <form method="POST" action="{{ route('donation.store') }}" class="space-y-8" id="donationForm">
            @csrf

            <!-- 1. Header Campaign Terpilih -->
            @if($selectedProgram)
                <div class="p-4 sm:p-5 rounded bg-[#F8FAFC] border border-[#E2E8F0] flex flex-col sm:flex-row items-center sm:items-start gap-4 transition-all">
                    <div class="w-full sm:w-36 aspect-[16/10] sm:h-24 rounded bg-[#E2E8F0] overflow-hidden shrink-0 shadow-2xs">
                        <img src="{{ $selectedProgram->banner_url }}" alt="{{ $selectedProgram->title }}" class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 space-y-2 text-center sm:text-left w-full flex flex-col justify-center">
                        <p class="text-xs text-[#64748B] font-medium">
                            {{ $isInitialZakat ? 'Kamu akan menunaikan zakat untuk program:' : 'Kamu akan berdonasi untuk campaign:' }}
                        </p>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#0F172A] leading-snug">
                            {{ $selectedProgram->title }}
                        </h2>
                        
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5 pt-0.5">
                            <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#EDF6F8] text-[#077A97] border border-[#D4EAEF]">
                                {{ $selectedProgram->category ?? 'Sedekah' }}
                            </span>
                            @if($isInitialZakat || strtolower($selectedProgram->category) === 'zakat')
                                <span class="text-xs text-[#475569] font-medium flex items-center gap-1">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                    <span>Disalurkan untuk Fakir Miskin &amp; Dhuafa</span>
                                </span>
                            @else
                                <span class="text-xs text-[#475569] font-medium flex items-center gap-1">
                                    <span>Terkumpul:</span>
                                    <strong class="text-[#077A97] font-extrabold">Rp {{ number_format($selectedProgram->collected_amount, 0, ',', '.') }}</strong>
                                </span>
                                @if($selectedProgram->target_amount && $selectedProgram->target_amount > 0)
                                    <span class="text-[11px] text-[#64748B] font-medium">
                                        • Target Rp {{ number_format($selectedProgram->target_amount, 0, ',', '.') }}
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <input type="hidden" name="program_id" id="program_id" value="{{ $selectedProgram->id }}">
                </div>

                @if($isInitialZakat)
                    @php
                        $isFitrah = str_contains(strtolower($selectedProgram->slug), 'fitrah') || str_contains(strtolower($selectedProgram->title), 'fitrah');
                    @endphp
                    <div id="zakatNiatBox" class="p-4 sm:p-5 rounded bg-[#EDF6F8] border border-[#D4EAEF] space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#077A97]">
                                <i data-lucide="book-open-text" class="w-4 h-4 text-[#077A97]"></i>
                                <span id="zakatNiatTitle">{{ $isFitrah ? 'Niat Menunaikan Zakat Fitrah' : 'Niat Menunaikan Zakat Maal' }}</span>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#077A97]">
                                Dana Zakat 8 Asnaf
                            </span>
                        </div>
                        <p id="zakatNiatArabic" class="text-right text-lg sm:text-xl font-semibold text-[#0F172A] leading-loose" dir="rtl">
                            {{ $isFitrah ? 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِي فَرْضًا لِلَّهِ تَعَالَى' : 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلَّهِ تَعَالَى' }}
                        </p>
                        <p id="zakatNiatLatin" class="text-xs italic text-[#077A97] font-semibold">
                            {{ $isFitrah ? '"Nawaitu an ukhrija zakatal fithri \'an nafsi fardhan lillahi ta\'ala."' : '"Nawaitu an ukhrija zakata maali fardhan lillahi ta\'ala."' }}
                        </p>
                        <p id="zakatNiatMeaning" class="text-[11px] text-[#475569]">
                            {{ $isFitrah ? 'Artinya: "Aku niat mengeluarkan zakat fitrah untuk diriku sendiri fardhu karena Allah Ta\'ala."' : 'Artinya: "Aku niat mengeluarkan zakat hartaku fardhu karena Allah Ta\'ala."' }}
                        </p>
                    </div>
                @endif

            @else
                <div class="space-y-3">
                    <label for="program_id" class="block text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em] flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-[#077A97] text-white flex items-center justify-center text-[11px] font-black">1</span>
                        <span><span id="step1LabelText">{{ $isInitialZakat ? 'Pilih Jenis Zakat' : 'Pilih Program Donasi' }}</span> <span class="text-[#DC2626]">*</span></span>
                    </label>

                    <select id="program_id" name="program_id" required
                        class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-medium text-[#0F172A] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                        @if($regularPrograms->isNotEmpty())
                            <optgroup label="Program Donasi & Sedekah">
                                @foreach($regularPrograms as $prog)
                                    <option value="{{ $prog->id }}"
                                        data-is-zakat="0"
                                        data-slug="{{ $prog->slug }}"
                                        {{ (old('program_id') == $prog->id) ? 'selected' : '' }}>
                                        {{ $prog->title }} {{ $prog->is_general ? '★ [Pilihan Utama - Donasi Umum]' : '' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif

                        @if($zakatPrograms->isNotEmpty())
                            <optgroup label="Layanan Zakat (Khusus 8 Asnaf)">
                                @foreach($zakatPrograms as $prog)
                                    <option value="{{ $prog->id }}"
                                        data-is-zakat="1"
                                        data-slug="{{ $prog->slug }}"
                                        {{ (old('program_id') == $prog->id) ? 'selected' : '' }}>
                                        {{ $prog->title }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    <p id="programHelperText" class="text-[11px] text-[#64748B]">
                        Pilih "Donasi Umum" jika ingin alokasi dana disesuaikan fleksibel dengan kebutuhan mendesak GSC.
                    </p>

                    <div id="zakatNiatBox" class="hidden p-4 sm:p-5 rounded bg-[#EDF6F8] border border-[#D4EAEF] space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#077A97]">
                                <i data-lucide="book-open-text" class="w-4 h-4 text-[#077A97]"></i>
                                <span id="zakatNiatTitle">Niat Menunaikan Zakat Maal</span>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#077A97]">
                                Dana Zakat 8 Asnaf
                            </span>
                        </div>
                        <p id="zakatNiatArabic" class="text-right text-lg sm:text-xl font-semibold text-[#0F172A] leading-loose" dir="rtl">
                            نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلَّهِ تَعَالَى
                        </p>
                        <p id="zakatNiatLatin" class="text-xs italic text-[#077A97] font-semibold">
                            "Nawaitu an ukhrija zakata maali fardhan lillahi ta'ala."
                        </p>
                        <p id="zakatNiatMeaning" class="text-[11px] text-[#475569]">
                            Artinya: "Aku niat mengeluarkan zakat hartaku fardhu karena Allah Ta'ala."
                        </p>
                    </div>
                </div>
            @endif

            <!-- 2. Bagian Nominal Donasi / Zakat -->
            <div class="space-y-4 pt-4 border-t border-[#E2E8F0]">
                <div class="space-y-1">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-[-0.02em]" id="nominalHeadingText">
                        @if($isInitialFitrah)
                            Nominal Zakat Fitrah
                        @elseif($isInitialZakatMaal)
                            Nominal Zakat Anda
                        @else
                            Mulai Berdonasi
                        @endif
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569]" id="nominalSubtitleText">
                        @if($isInitialFitrah)
                            Pilih jumlah jiwa zakat fitrah atau masukkan nominal lainnya.
                        @elseif($isInitialZakatMaal)
                            Masukkan nominal zakat yang hendak Anda tunaikan (kadar 2,5%).
                        @else
                            Pilih nominal atau masukkan nominal donasi terbaik Anda.
                        @endif
                    </p>
                </div>

                <div class="space-y-3 pt-1">
                    <label class="block text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em]">
                        <span id="step2LabelText">
                            @if($isInitialFitrah)
                                Besaran Zakat Fitrah
                            @elseif($isInitialZakatMaal)
                                Nominal Zakat Anda
                            @else
                                Donasi Terbaik Anda
                            @endif
                        </span> <span class="text-[#DC2626]">*</span>
                    </label>

                    <input type="hidden" id="amount" name="amount" value="{{ old('amount') }}" required min="10000">

                    <!-- KASUS A: PROGRAM DONASI / SEDEKAH BIASA -->
                    <div id="nominalSectionRegular" class="{{ ($isInitialZakat) ? 'hidden' : '' }} space-y-3">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3">
                            @foreach([10000 => 'Rp 10rb', 50000 => 'Rp 50rb', 100000 => 'Rp 100rb', 500000 => 'Rp 500rb', 1000000 => 'Rp 1jt'] as $presetVal => $presetLabel)
                                <button type="button" onclick="selectPresetNominal({{ $presetVal }}, this)"
                                    class="nominal-card relative py-2.5 px-3 sm:py-3 sm:px-4 rounded border-2 border-[#E2E8F0] bg-white hover:border-[#78B7C6] transition-all text-center flex flex-col items-center justify-center cursor-pointer min-h-[50px]">
                                    <span class="text-xs sm:text-sm font-bold text-[#0F172A]">{{ $presetLabel }}</span>
                                    @if($presetVal === 100000)
                                        <span class="text-[10px] text-[#64748B] font-normal leading-none mt-0.5">sering dipilih</span>
                                    @endif
                                    <div class="check-badge hidden absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-[#077A97] text-white flex items-center justify-center shadow-2xs">
                                        <i data-lucide="check" class="w-2 h-2 stroke-[3]"></i>
                                    </div>
                                </button>
                            @endforeach

                            <button type="button" onclick="selectCustomNominal(this)" id="customNominalBtn"
                                class="nominal-card relative py-2.5 px-3 sm:py-3 sm:px-4 rounded border-2 border-[#E2E8F0] bg-white hover:border-[#78B7C6] transition-all text-center flex flex-col items-center justify-center cursor-pointer min-h-[50px]">
                                <span class="text-xs sm:text-sm font-bold text-[#0F172A]">Nominal</span>
                                <span class="text-[10px] text-[#64748B] font-normal leading-none mt-0.5">lainnya</span>
                                <div class="check-badge hidden absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-[#077A97] text-white flex items-center justify-center shadow-2xs">
                                    <i data-lucide="check" class="w-2 h-2 stroke-[3]"></i>
                                </div>
                            </button>
                        </div>

                        <div id="customAmountContainer" class="hidden pt-1.5 transition-all">
                            <div class="relative flex items-center">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#334155] font-bold text-sm">
                                    Rp
                                </span>
                                <input type="number" id="custom_amount_input" min="10000" step="1000"
                                    placeholder="Masukkan Nominal"
                                    oninput="onCustomAmountChange(this.value)"
                                    class="w-full pl-11 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-bold text-[#0F172A] placeholder:font-normal placeholder:text-[#94A3B8] focus:outline-none focus:bg-white focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] transition-all">
                            </div>
                            <p class="text-[11px] text-[#64748B] mt-1">Minimal donasi Rp 10.000. Masukkan nominal tanpa titik atau koma.</p>
                        </div>
                    </div>

                    <!-- KASUS B: ZAKAT FITRAH -->
                    <div id="nominalSectionFitrah" class="{{ ($isInitialFitrah) ? '' : 'hidden' }} space-y-3">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3">
                            @foreach([1 => 45000, 2 => 90000, 3 => 135000, 4 => 180000, 5 => 225000] as $jiwa => $nominalFitrah)
                                <button type="button" onclick="selectFitrahPreset({{ $nominalFitrah }}, this)"
                                    class="fitrah-card relative py-2.5 px-3 sm:py-3 sm:px-4 rounded border-2 border-[#E2E8F0] bg-white hover:border-[#78B7C6] transition-all text-center flex flex-col items-center justify-center cursor-pointer min-h-[56px]">
                                    <span class="text-xs sm:text-sm font-bold text-[#0F172A]">{{ $jiwa }} Jiwa</span>
                                    <span class="text-[11px] font-semibold text-[#077A97] mt-0.5">Rp {{ number_format($nominalFitrah, 0, ',', '.') }}</span>
                                    <div class="check-badge hidden absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-[#077A97] text-white flex items-center justify-center shadow-2xs">
                                        <i data-lucide="check" class="w-2 h-2 stroke-[3]"></i>
                                    </div>
                                </button>
                            @endforeach

                            <button type="button" onclick="selectFitrahCustom(this)" id="fitrahCustomBtn"
                                class="fitrah-card relative py-2.5 px-3 sm:py-3 sm:px-4 rounded border-2 border-[#E2E8F0] bg-white hover:border-[#78B7C6] transition-all text-center flex flex-col items-center justify-center cursor-pointer min-h-[56px]">
                                <span class="text-xs sm:text-sm font-bold text-[#0F172A]">&gt; 5 Jiwa</span>
                                <span class="text-[10px] text-[#64748B] font-normal leading-none mt-0.5">Nominal Lainnya</span>
                                <div class="check-badge hidden absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-[#077A97] text-white flex items-center justify-center shadow-2xs">
                                    <i data-lucide="check" class="w-2 h-2 stroke-[3]"></i>
                                </div>
                            </button>
                        </div>

                        <div id="fitrahCustomContainer" class="hidden pt-1.5 transition-all">
                            <div class="relative flex items-center">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#334155] font-bold text-sm">
                                    Rp
                                </span>
                                <input type="number" id="fitrah_custom_input" min="45000" step="45000"
                                    placeholder="Masukkan total nominal zakat fitrah"
                                    oninput="onCustomAmountChange(this.value)"
                                    class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-bold text-[#0F172A] placeholder:font-normal placeholder:text-[#94A3B8] focus:outline-none focus:bg-white focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] transition-all">
                            </div>
                        </div>

                        <p class="text-[11px] text-[#334155] bg-[#EDF6F8] border border-[#D4EAEF] p-2.5 rounded">
                            <strong>Catatan Syariat:</strong> Standar zakat fitrah setara 2,5 kg atau 3,5 liter beras makanan pokok (senilai <strong>Rp 45.000 per jiwa</strong>). Ditunaikan untuk diri sendiri dan anggota keluarga tanggungan.
                        </p>
                    </div>

                    <!-- KASUS C: ZAKAT MAAL & PENGHASILAN -->
                    <div id="nominalSectionZakatMaal" class="{{ ($isInitialZakatMaal) ? '' : 'hidden' }} space-y-3">
                        <div class="space-y-1.5">
                            <div class="relative flex items-center">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#334155] font-bold text-base">
                                    Rp
                                </span>
                                <input type="text" id="zakat_maal_input"
                                    inputmode="numeric"
                                    placeholder="Masukkan nominal zakat Anda (contoh: 250.000)"
                                    value="{{ old('amount') ? number_format(old('amount'), 0, ',', '.') : '' }}"
                                    oninput="onZakatMaalInputChange(this)"
                                    class="w-full pl-12 pr-4 py-3.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-base font-bold text-[#0F172A] placeholder:text-[#94A3B8] placeholder:font-normal focus:outline-none focus:border-[#077A97] focus:bg-white focus:ring-2 focus:ring-[#077A97]/20 transition-all">
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <span class="text-[11px] font-bold uppercase tracking-[0.05em] text-[#64748B]">Pilihan Cepat:</span>
                            <div class="flex flex-wrap items-center gap-2">
                                @foreach([250000, 500000, 1000000, 2500000] as $qVal)
                                    <button type="button" onclick="setQuickZakatMaal({{ $qVal }})"
                                        class="px-3 py-1.5 rounded border border-[#E2E8F0] bg-white hover:border-[#077A97] hover:bg-[#EDF6F8] hover:text-[#077A97] text-xs font-bold text-[#334155] transition-all cursor-pointer">
                                        Rp {{ number_format($qVal, 0, ',', '.') }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <p class="text-[11px] text-[#334155] bg-[#EDF6F8] border border-[#D4EAEF] p-2.5 rounded">
                            <strong>Ketentuan Fikih:</strong> Kadar zakat maal &amp; profesi adalah <strong>2,5%</strong> dari total harta simpanan atau penghasilan bulanan yang telah mencapai batas nisab.
                        </p>
                    </div>

                </div>
            </div>

            <!-- 3. Data Pribadi Donatur / Muzakki -->
            <div class="space-y-4 pt-4 border-t border-[#E2E8F0]">
                <div>
                    <label class="block text-[11px] font-bold text-[#334155] uppercase tracking-[0.05em] flex items-center gap-1.5">
                        @if(!$selectedProgram)
                            <span class="w-5 h-5 rounded-full bg-[#077A97] text-white flex items-center justify-center text-[11px] font-black">3</span>
                        @endif
                        <span id="step3LabelText">{{ $isInitialZakat ? 'Identitas Muzakki' : 'Identitas Donatur' }}</span>
                    </label>
                </div>

                <!-- Nama Lengkap & Atas Nama -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="donor_name" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                            Nama Lengkap <span class="text-[#DC2626]">*</span>
                        </label>
                        <input type="text" id="donor_name" name="donor_name" value="{{ old('donor_name', auth()->user()->name ?? '') }}" required
                            placeholder="Contoh: Muhammad Yusuf"
                            class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>

                    <div>
                        <label for="on_behalf_of" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                            Atas Nama <span class="text-[#94A3B8] font-normal lowercase">(opsional)</span>
                        </label>
                        <input type="text" id="on_behalf_of" name="on_behalf_of" value="{{ old('on_behalf_of') }}"
                            placeholder="Atas Nama (misal: orang tua / keluarga)"
                            class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Nomor HP / WhatsApp -->
                <div>
                    <label for="donor_phone" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Nomor WhatsApp / HP Aktif <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                        </div>
                        <input type="tel" id="donor_phone" name="donor_phone" value="{{ old('donor_phone', auth()->user()->phone ?? '') }}" required
                            placeholder="Contoh: 081234567890"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm font-mono text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    </div>
                    <p id="phoneHelperText" class="text-[11px] text-[#64748B] mt-1">
                        {{ $isInitialZakat ? 'Digunakan untuk melacak status zakat secara aman.' : 'Digunakan untuk melacak status donasi secara aman.' }}
                    </p>
                </div>

                <!-- Email & Opsi Anonim -->
                <div>
                    <label for="donor_email" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Alamat Email <span class="text-[#94A3B8] font-normal lowercase">(opsional)</span>
                    </label>
                    <input type="email" id="donor_email" name="donor_email" value="{{ old('donor_email', auth()->user()->email ?? '') }}"
                        placeholder="Contoh: donatur@email.com"
                        class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">
                    <p class="text-[11px] text-[#64748B] mt-1">Kuitansi donasi resmi berstempel akan otomatis dikirimkan jika email diisi.</p>
                </div>

                <div id="anonymousOptionWrapper" class="{{ $isInitialZakat ? 'hidden' : '' }} pt-1">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                            class="rounded bg-white border-[#CBD5E1] text-[#077A97] focus:ring-[#077A97]/20">
                        <span class="text-xs text-[#334155] font-medium select-none">
                            Sembunyikan nama saya dari publik (Tampil sebagai <strong class="text-[#0F172A]">Hamba Allah</strong> di daftar donatur)
                        </span>
                    </label>
                </div>

                <div>
                    <label for="notes" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#334155] mb-1.5">
                        Doa &amp; Pesan Kebaikan <span class="text-[#94A3B8] font-normal lowercase">(opsional)</span>
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                        placeholder="Tuliskan doa atau pesan untuk saudara kita yang menerima manfaat..."
                        class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#CBD5E1] rounded text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#077A97] focus:ring-1 focus:ring-[#077A97] focus:bg-white transition-all">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Ketentuan & Submit -->
            <div class="pt-4 border-t border-[#E2E8F0] space-y-4">
                <div class="p-4 rounded bg-amber-50 border border-amber-200 text-xs text-[#B45309] flex items-start gap-3">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-[#F59E0B] mt-0.5 flex-shrink-0"></i>
                    <p class="leading-[1.625]">
                        Setelah menekan tombol di bawah, Anda akan menerima <strong>Nomor Transaksi Unik</strong> dan instruksi nomor rekening resmi GSC. Setelah transfer, silakan langsung konfirmasi ke WhatsApp Admin (format pesan sudah tersedia otomatis).
                    </p>
                </div>

                <button type="submit"
                    class="w-full py-4 px-6 rounded bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-sm uppercase tracking-[0.05em] shadow-sm flex items-center justify-center gap-2 transition-all transform active:scale-[0.99]">
                    <span>Lanjutkan ke Instruksi Pembayaran</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function resetAllNominalCards() {
        document.querySelectorAll('.nominal-card').forEach(card => {
            card.classList.remove('border-[#077A97]', 'bg-[#EDF6F8]', 'shadow-xs');
            card.classList.add('border-[#E2E8F0]', 'bg-white');
            const badge = card.querySelector('.check-badge');
            if (badge) badge.classList.add('hidden');
        });
    }

    function setActiveCard(card) {
        resetAllNominalCards();
        card.classList.remove('border-[#E2E8F0]', 'bg-white');
        card.classList.add('border-[#077A97]', 'bg-[#EDF6F8]', 'shadow-xs');
        const badge = card.querySelector('.check-badge');
        if (badge) badge.classList.remove('hidden');
    }

    function selectPresetNominal(amount, btn) {
        setActiveCard(btn);
        const hiddenAmount = document.getElementById('amount');
        if (hiddenAmount) hiddenAmount.value = amount;

        const customContainer = document.getElementById('customAmountContainer');
        const customInput = document.getElementById('custom_amount_input');
        if (customContainer) {
            customContainer.classList.add('hidden');
        }
        if (customInput) {
            customInput.removeAttribute('required');
            customInput.value = '';
        }
    }

    function selectCustomNominal(btn) {
        setActiveCard(btn);

        const customContainer = document.getElementById('customAmountContainer');
        const customInput = document.getElementById('custom_amount_input');
        const hiddenAmount = document.getElementById('amount');

        if (customContainer) {
            customContainer.classList.remove('hidden');
        }
        if (customInput) {
            customInput.setAttribute('required', 'required');
            if (customInput.value) {
                hiddenAmount.value = customInput.value;
            } else {
                hiddenAmount.value = '';
            }
            customInput.focus();
        }
    }

    function selectFitrahPreset(amount, btn) {
        document.querySelectorAll('.fitrah-card').forEach(c => {
            c.classList.remove('border-[#077A97]', 'bg-[#EDF6F8]');
            c.classList.add('border-[#E2E8F0]', 'bg-white');
            const badge = c.querySelector('.check-badge');
            if (badge) badge.classList.add('hidden');
        });

        btn.classList.remove('border-[#E2E8F0]', 'bg-white');
        btn.classList.add('border-[#077A97]', 'bg-[#EDF6F8]');
        const badge = btn.querySelector('.check-badge');
        if (badge) badge.classList.remove('hidden');

        const customContainer = document.getElementById('fitrahCustomContainer');
        const customInput = document.getElementById('fitrah_custom_input');
        const hiddenAmount = document.getElementById('amount');

        if (customContainer) customContainer.classList.add('hidden');
        if (customInput) customInput.value = '';
        if (hiddenAmount) hiddenAmount.value = amount;
    }

    function selectFitrahCustom(btn) {
        document.querySelectorAll('.fitrah-card').forEach(c => {
            c.classList.remove('border-[#077A97]', 'bg-[#EDF6F8]');
            c.classList.add('border-[#E2E8F0]', 'bg-white');
            const badge = c.querySelector('.check-badge');
            if (badge) badge.classList.add('hidden');
        });

        btn.classList.remove('border-[#E2E8F0]', 'bg-white');
        btn.classList.add('border-[#077A97]', 'bg-[#EDF6F8]');
        const badge = btn.querySelector('.check-badge');
        if (badge) badge.classList.remove('hidden');

        const customContainer = document.getElementById('fitrahCustomContainer');
        const customInput = document.getElementById('fitrah_custom_input');
        const hiddenAmount = document.getElementById('amount');

        if (customContainer) customContainer.classList.remove('hidden');
        if (customInput) {
            if (customInput.value) {
                hiddenAmount.value = customInput.value;
            } else {
                hiddenAmount.value = '';
            }
            customInput.focus();
        }
    }

    // Handlers untuk Zakat Maal & Zakat Penghasilan
    function onZakatMaalInputChange(input) {
        const hiddenAmount = document.getElementById('amount');
        const rawVal = input.value.replace(/\D/g, '');
        if (rawVal) {
            input.value = parseInt(rawVal, 10).toLocaleString('id-ID');
            if (hiddenAmount) hiddenAmount.value = rawVal;
        } else {
            input.value = '';
            if (hiddenAmount) hiddenAmount.value = '';
        }
    }

    function setQuickZakatMaal(amount) {
        const input = document.getElementById('zakat_maal_input');
        const hiddenAmount = document.getElementById('amount');
        if (input) input.value = amount.toLocaleString('id-ID');
        if (hiddenAmount) hiddenAmount.value = amount;
    }

    function onCustomAmountChange(val) {
        const hiddenAmount = document.getElementById('amount');
        if (hiddenAmount) hiddenAmount.value = val;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const programSelect = document.getElementById('program_id');
        const niatBox = document.getElementById('zakatNiatBox');
        const niatTitle = document.getElementById('zakatNiatTitle');
        const niatArabic = document.getElementById('zakatNiatArabic');
        const niatLatin = document.getElementById('zakatNiatLatin');
        const niatMeaning = document.getElementById('zakatNiatMeaning');
        const badgeLabel = document.getElementById('formBadgeLabel');
        const headingTitle = document.getElementById('formHeadingTitle');
        const helperText = document.getElementById('programHelperText');
        const step1LabelText = document.getElementById('step1LabelText');
        const step2LabelText = document.getElementById('step2LabelText');
        const step3LabelText = document.getElementById('step3LabelText');
        const nominalHeadingText = document.getElementById('nominalHeadingText');
        const nominalSubtitle = document.getElementById('nominalSubtitleText');
        const phoneHelperText = document.getElementById('phoneHelperText');
        const anonymousWrapper = document.getElementById('anonymousOptionWrapper');
        const anonymousCheckbox = document.getElementById('is_anonymous');
        const hiddenAmount = document.getElementById('amount');
        const donationForm = document.getElementById('donationForm');

        // Form Submit Validation: Pastikan nominal sudah dipilih & minimal 10.000
        if (donationForm) {
            donationForm.addEventListener('submit', function (e) {
                const customContainer = document.getElementById('customAmountContainer');
                const customInput = document.getElementById('custom_amount_input');
                const fitrahContainer = document.getElementById('fitrahCustomContainer');
                const fitrahInput = document.getElementById('fitrah_custom_input');
                const zakatMaalInput = document.getElementById('zakat_maal_input');
                
                if (customContainer && !customContainer.classList.contains('hidden') && customInput && customInput.value) {
                    hiddenAmount.value = customInput.value;
                } else if (fitrahContainer && !fitrahContainer.classList.contains('hidden') && fitrahInput && fitrahInput.value) {
                    hiddenAmount.value = fitrahInput.value;
                } else if (zakatMaalInput && zakatMaalInput.offsetParent !== null && zakatMaalInput.value) {
                    hiddenAmount.value = zakatMaalInput.value.replace(/\D/g, '');
                }

                const currentAmount = parseInt(hiddenAmount.value) || 0;
                if (currentAmount < 10000) {
                    e.preventDefault();
                    alert('Mohon tentukan nominal zakat atau donasi minimal Rp 10.000.');
                    return false;
                }
            });
        }

        // Inisialisasi Pilihan Nominal Default
        const initialVal = parseInt(hiddenAmount?.value) || 0;
        const presetAmounts = [10000, 50000, 100000, 500000, 1000000];

        if (presetAmounts.includes(initialVal)) {
            const cards = document.querySelectorAll('.nominal-card');
            cards.forEach(c => {
                if (c.getAttribute('onclick')?.includes(initialVal.toString())) {
                    setActiveCard(c);
                }
            });
        } else if (initialVal >= 10000) {
            const customBtn = document.getElementById('customNominalBtn');
            if (customBtn) {
                selectCustomNominal(customBtn);
                const customInput = document.getElementById('custom_amount_input');
                if (customInput) customInput.value = initialVal;
            }
            const zakatMaalInput = document.getElementById('zakat_maal_input');
            if (zakatMaalInput) {
                zakatMaalInput.value = initialVal.toLocaleString('id-ID');
            }
        }

        function updateZakatUI() {
            if (!programSelect || programSelect.tagName.toLowerCase() !== 'select') return;
            const opt = programSelect.options[programSelect.selectedIndex];
            if (!opt) return;

            const isZakat = opt.dataset.isZakat === '1';
            const slug = (opt.dataset.slug || '').toLowerCase();
            const isFitrah = slug.includes('fitrah') || opt.text.toLowerCase().includes('fitrah');

            const secRegular = document.getElementById('nominalSectionRegular');
            const secFitrah = document.getElementById('nominalSectionFitrah');
            const secZakatMaal = document.getElementById('nominalSectionZakatMaal');

            if (niatBox) niatBox.classList.toggle('hidden', !isZakat);
            if (anonymousWrapper) anonymousWrapper.classList.toggle('hidden', isZakat);
            if (isZakat && anonymousCheckbox) anonymousCheckbox.checked = false;

            if (isZakat) {
                if (badgeLabel) badgeLabel.textContent = 'Formulir Zakat GSC';
                if (headingTitle) headingTitle.textContent = 'Tunaikan Zakat Anda';
                if (step1LabelText) step1LabelText.textContent = 'Pilih Jenis Zakat';
                if (step3LabelText) step3LabelText.textContent = 'Identitas Muzakki';
                if (helperText) helperText.textContent = 'Dana zakat dicatat terpisah dan disalurkan amanah khusus untuk fakir miskin & dhuafa.';
                if (phoneHelperText) phoneHelperText.textContent = 'Digunakan untuk melacak status zakat secara aman.';

                if (isFitrah) {
                    if (nominalHeadingText) nominalHeadingText.textContent = 'Nominal Zakat Fitrah';
                    if (nominalSubtitle) nominalSubtitle.textContent = 'Pilih jumlah jiwa zakat fitrah atau masukkan nominal lainnya.';
                    if (step2LabelText) step2LabelText.textContent = 'Besaran Zakat Fitrah';
                    if (secFitrah) secFitrah.classList.remove('hidden');
                    if (secZakatMaal) secZakatMaal.classList.add('hidden');
                    if (secRegular) secRegular.classList.add('hidden');

                    if (niatTitle) niatTitle.textContent = 'Niat Menunaikan Zakat Fitrah';
                    if (niatArabic) niatArabic.textContent = 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِي فَرْضًا لِلَّهِ تَعَالَى';
                    if (niatLatin) niatLatin.textContent = '"Nawaitu an ukhrija zakatal fithri \'an nafsi fardhan lillahi ta\'ala."';
                    if (niatMeaning) niatMeaning.textContent = 'Artinya: "Aku niat mengeluarkan zakat fitrah untuk diriku sendiri fardhu karena Allah Ta\'ala."';
                } else {
                    if (nominalHeadingText) nominalHeadingText.textContent = 'Nominal Zakat Anda';
                    if (nominalSubtitle) nominalSubtitle.textContent = 'Masukkan nominal zakat yang hendak Anda tunaikan (kadar 2,5%).';
                    if (step2LabelText) step2LabelText.textContent = 'Nominal Zakat Anda';
                    if (secZakatMaal) secZakatMaal.classList.remove('hidden');
                    if (secFitrah) secFitrah.classList.add('hidden');
                    if (secRegular) secRegular.classList.add('hidden');

                    if (niatTitle) niatTitle.textContent = 'Niat Menunaikan Zakat Maal';
                    if (niatArabic) niatArabic.textContent = 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلَّهِ تَعَالَى';
                    if (niatLatin) niatLatin.textContent = '"Nawaitu an ukhrija zakata maali fardhan lillahi ta\'ala."';
                    if (niatMeaning) niatMeaning.textContent = 'Artinya: "Aku niat mengeluarkan zakat hartaku fardhu karena Allah Ta\'ala."';
                }
            } else {
                if (badgeLabel) badgeLabel.textContent = 'Formulir Donasi GSC';
                if (headingTitle) headingTitle.textContent = 'Salurkan Sedekah Anda';
                if (nominalHeadingText) nominalHeadingText.textContent = 'Mulai Berdonasi';
                if (nominalSubtitle) nominalSubtitle.textContent = 'Pilih nominal atau masukkan nominal donasi terbaik Anda.';
                if (step1LabelText) step1LabelText.textContent = 'Pilih Program Donasi';
                if (step2LabelText) step2LabelText.textContent = 'Donasi Terbaik Anda';
                if (step3LabelText) step3LabelText.textContent = 'Identitas Donatur';
                if (helperText) helperText.textContent = 'Pilih "Donasi Umum" jika ingin alokasi dana disesuaikan fleksibel dengan kebutuhan mendesak GSC.';
                if (phoneHelperText) phoneHelperText.textContent = 'Digunakan untuk melacak status donasi secara aman.';

                if (secRegular) secRegular.classList.remove('hidden');
                if (secFitrah) secFitrah.classList.add('hidden');
                if (secZakatMaal) secZakatMaal.classList.add('hidden');
            }
        }

        if (programSelect && programSelect.tagName.toLowerCase() === 'select') {
            programSelect.addEventListener('change', updateZakatUI);
            updateZakatUI();
        }
    });
</script>
@endpush
@endsection
