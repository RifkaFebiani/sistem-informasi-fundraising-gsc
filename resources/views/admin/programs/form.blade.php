@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Program: ' . $program->title : 'Tambah Program Donasi')
@section('page_title', $isEdit ? 'Edit Program Donasi' : 'Tambah Program Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ route('admin.programs.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $isEdit ? 'Perbarui Program Donasi' : 'Tambah Program Donasi Baru' }}</h2>
            <p class="text-xs text-slate-500">Lengkapi formulir di bawah ini untuk menampilkan program di website donatur.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ $isEdit ? route('admin.programs.update', $program) : route('admin.programs.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Judul Program -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Judul / Nama Program <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $program->title) }}" required
                    placeholder="Contoh: Sedekah Beras Santri Penghafal Al-Qur'an"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Grid Kategori & Target -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Kategori Program <span class="text-rose-500">*</span>
                    </label>
                    @php
                        // Program & Pilar Resmi Gerak Sedekah Cilacap (GSC)
                        $officialPillars = [
                            'Sedekah',
                            'Zakat',
                            'Wakaf',
                            'Pendidikan',
                            'Dakwah',
                            'Kesehatan',
                            'Sosial Ekonomi',
                            'Insidental',
                        ];

                        $allCats = collect($officialPillars);
                        if (isset($existingCategories)) {
                            foreach ($existingCategories as $eCat) {
                                if (!$allCats->contains(fn($c) => strcasecmp($c, $eCat) === 0)) {
                                    $allCats->push($eCat);
                                }
                            }
                        }

                        $currentCat = old('category', $program->category ?? 'Pendidikan');
                        $isCustom = !empty($currentCat) && !$allCats->contains(fn($c) => strcasecmp($c, $currentCat) === 0);
                        if ($isCustom) {
                            $selectedVal = '__custom__';
                            $customVal = $currentCat;
                        } else {
                            $selectedVal = $currentCat;
                            $customVal = old('custom_category', '');
                        }
                    @endphp

                    <select id="category" name="category" required onchange="toggleProgramCustomCategory(this)"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <optgroup label="Program &amp; Pilar Resmi GSC">
                            @foreach($officialPillars as $pillar)
                                <option value="{{ $pillar }}" {{ strcasecmp($selectedVal, $pillar) === 0 ? 'selected' : '' }}>
                                    {{ $pillar }}
                                </option>
                            @endforeach
                        </optgroup>

                        @if($allCats->count() > count($officialPillars))
                            <optgroup label="Kategori Lainnya">
                                @foreach($allCats as $otherCat)
                                    @if(!in_array($otherCat, $officialPillars))
                                        <option value="{{ $otherCat }}" {{ strcasecmp($selectedVal, $otherCat) === 0 ? 'selected' : '' }}>
                                            {{ $otherCat }}
                                        </option>
                                    @endif
                                @endforeach
                            </optgroup>
                        @endif

                        <option value="__custom__" {{ $selectedVal === '__custom__' ? 'selected' : '' }} class="font-bold text-[#077A97] bg-[#D4EAEF]">
                            + Ketik Kategori Baru (Kustom)...
                        </option>
                    </select>

                    <div id="customProgramCategoryWrapper" class="mt-2 {{ $selectedVal === '__custom__' ? '' : 'hidden' }}">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#077A97]">
                                <i data-lucide="tag" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="custom_category" name="custom_category"
                                value="{{ $customVal }}"
                                placeholder="Ketik nama kategori baru..."
                                class="w-full pl-9 pr-4 py-2 bg-[#D4EAEF]/50 border border-[#A9D4DF] rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#077A97] focus:bg-white transition-all">
                        </div>
                        <p class="text-[11px] text-[#077A97] mt-1">Kategori baru akan otomatis tersimpan ke sistem.</p>
                    </div>
                </div>

                <div>
                    <label for="target_amount" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Target Dana (Rp) <span class="text-slate-400 font-normal lowercase">(kosongkan jika tanpa batas)</span>
                    </label>
                    <input type="number" id="target_amount" name="target_amount" value="{{ old('target_amount', $program->target_amount) }}"
                        placeholder="Contoh: 25000000" min="0" step="1000"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                </div>
            </div>

            <!-- Checkbox Donasi Umum -->
            <div class="p-4 rounded-xl bg-purple-50/60 border border-purple-200/80">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="is_general" value="1" {{ old('is_general', $program->is_general) ? 'checked' : '' }}
                        class="mt-1 rounded bg-white border-purple-300 text-purple-600 focus:ring-purple-500/20">
                    <div>
                        <span class="text-xs font-bold text-purple-900 block">Jadikan Sebagai Program "Donasi Umum"</span>
                        <span class="text-xs text-purple-700 leading-relaxed block mt-0.5">
                            Donasi umum diberikan keterangan bahwa alokasi dan penyaluran dana disesuaikan dengan program prioritas Gerak Sedekah Cilacap.
                        </span>
                    </div>
                </label>
            </div>

            <!-- Ringkasan Singkat -->
            <div>
                <label for="short_description" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Ringkasan Singkat <span class="text-slate-400 font-normal lowercase">(tampil pada kartu program di beranda)</span>
                </label>
                <textarea id="short_description" name="short_description" rows="2"
                    placeholder="Tuliskan 1-2 kalimat ringkasan tentang urgensi program ini..."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('short_description', $program->short_description) }}</textarea>
            </div>

            <!-- Deskripsi Lengkap -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Deskripsi Lengkap Program <span class="text-rose-500">*</span>
                </label>
                <textarea id="description" name="description" rows="6" required
                    placeholder="Tuliskan latar belakang, tujuan, sasaran penerima manfaat, dan rincian alokasi program secara transparan..."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('description', $program->description) }}</textarea>
            </div>

            <!-- Banner Gambar dengan Live Preview -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Foto / Banner Utama Program <span class="text-slate-400 font-normal lowercase">(maks 2MB)</span>
                </label>

                <!-- Input File Tersembunyi (dipicu lewat klik area dropzone / tombol) -->
                <input type="file" id="bannerInput" name="banner" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewBanner(this)">

                <!-- Dropzone / Area Pilih File -->
                <div id="bannerDropzone" onclick="document.getElementById('bannerInput').click()"
                    class="border-2 border-dashed border-slate-300 hover:border-[#077A97] rounded-2xl p-6 text-center bg-slate-50/50 hover:bg-[#D4EAEF]/30 cursor-pointer transition-all group {{ ($isEdit && $program->banner_image) ? 'hidden' : '' }}">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-xs border border-slate-200/80 flex items-center justify-center mx-auto mb-3 text-slate-400 group-hover:text-[#077A97] group-hover:scale-110 transition-all">
                        <i data-lucide="image-plus" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-800 group-hover:text-[#077A97] transition-colors">
                        Klik untuk Memilih Banner Program
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Pilih foto dari komputer atau galeri ponsel Anda</p>
                    <div class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-slate-600 shadow-xs group-hover:border-[#A9D4DF]">
                        <i data-lucide="upload" class="w-3.5 h-3.5 text-[#077A97]"></i>
                        <span>Pilih Banner Program</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2.5">Format: JPG, PNG, WEBP (Maksimal 2 MB &bull; Disarankan rasio lanskap 16:9)</p>
                </div>

                <!-- Container Live Preview -->
                <div id="bannerPreviewContainer" class="{{ ($isEdit && $program->banner_image) ? '' : 'hidden' }} space-y-3">
                    <div class="relative rounded-2xl overflow-hidden border-2 border-[#077A97]/30 bg-slate-950 shadow-md group">
                        <img id="bannerPreviewImage" src="{{ ($isEdit && $program->banner_image) ? $program->banner_url : '' }}" alt="Preview Banner Program"
                            class="w-full max-h-72 object-cover object-center">

                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600/90 text-white shadow-md backdrop-blur-xs">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                <span id="bannerBadgeText">{{ ($isEdit && $program->banner_image) ? 'Banner Program Tersimpan' : 'Banner Baru Terpilih' }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#D4EAEF]/70 border border-[#A9D4DF] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-white text-[#077A97] flex items-center justify-center flex-shrink-0 shadow-xs border border-[#A9D4DF]">
                                <i data-lucide="file-image" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p id="bannerFileName" class="text-xs font-bold text-slate-900 truncate">
                                    {{ ($isEdit && $program->banner_image) ? basename($program->banner_image) : 'banner-program.jpg' }}
                                </p>
                                <p id="bannerFileSize" class="text-[11px] text-[#077A97] font-medium">
                                    {{ ($isEdit && $program->banner_image) ? 'Banner saat ini tersimpan di server' : 'Siap diunggah saat program disimpan' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="document.getElementById('bannerInput').click()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold transition-all shadow-xs">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Ganti Foto</span>
                            </button>

                            <button type="button" onclick="cancelBannerSelection()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition-all border border-rose-200 shadow-xs">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                <span>Batal</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tanggal Pelaksanaan & Status Aktif -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                <div>
                    <label for="start_date" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Tanggal Mulai
                    </label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $program->start_date ? $program->start_date->format('Y-m-d') : '') }}"
                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Tanggal Berakhir (Opsional)
                    </label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $program->end_date ? $program->end_date->format('Y-m-d') : '') }}"
                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $program->is_active ?? true) ? 'checked' : '' }}
                            class="rounded bg-white border-slate-300 text-[#077A97] focus:ring-[#077A97]/20">
                        <span class="text-xs font-bold text-slate-800">Tayangkan di Website</span>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>{{ isset($program->id) ? 'Simpan Perubahan' : 'Terbitkan Program' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleProgramCustomCategory(select) {
        const wrapper = document.getElementById('customProgramCategoryWrapper');
        const input = document.getElementById('custom_category');
        if (select.value === '__custom__') {
            wrapper.classList.remove('hidden');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function previewBanner(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file banner terlalu besar (maksimal 2 MB). Silakan pilih foto lain.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const dropzone = document.getElementById('bannerDropzone');
                const container = document.getElementById('bannerPreviewContainer');
                const previewImg = document.getElementById('bannerPreviewImage');
                const fileName = document.getElementById('bannerFileName');
                const fileSize = document.getElementById('bannerFileSize');
                const badgeText = document.getElementById('bannerBadgeText');

                previewImg.src = e.target.result;
                fileName.textContent = file.name;

                const sizeKb = (file.size / 1024).toFixed(1);
                const sizeFormatted = file.size > 1024 * 1024 
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB' 
                    : sizeKb + ' KB';
                fileSize.textContent = sizeFormatted + ' • Siap diunggah saat program disimpan';
                badgeText.textContent = 'Banner Baru Terpilih';

                dropzone.classList.add('hidden');
                container.classList.remove('hidden');

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function cancelBannerSelection() {
        const input = document.getElementById('bannerInput');
        const dropzone = document.getElementById('bannerDropzone');
        const container = document.getElementById('bannerPreviewContainer');
        const previewImg = document.getElementById('bannerPreviewImage');

        input.value = '';

        @if($isEdit && $program->banner_image)
            previewImg.src = '{{ asset("storage/" . $program->banner_image) }}';
            document.getElementById('bannerFileName').textContent = '{{ basename($program->banner_image) }}';
            document.getElementById('bannerFileSize').textContent = 'Banner saat ini tersimpan di server';
            document.getElementById('bannerBadgeText').textContent = 'Banner Program Tersimpan';
            container.classList.remove('hidden');
            dropzone.classList.add('hidden');
        @else
            dropzone.classList.remove('hidden');
            container.classList.add('hidden');
            previewImg.src = '';
        @endif

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }
</script>
@endsection
