@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Kabar Penyaluran: ' . $article->title : 'Tambah Kabar Penyaluran')
@section('page_title', $isEdit ? 'Edit Kabar Penyaluran' : 'Tambah Kabar Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb / Header -->
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ route('admin.articles.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $isEdit ? 'Perbarui Kabar Penyaluran' : 'Tambah Dokumentasi Penyaluran Baru' }}</h2>
            <p class="text-xs text-slate-500">Isi formulir dokumentasi di bawah ini untuk mengabarkan amanah donasi yang telah disalurkan kepada donatur.</p>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
            <div class="flex items-center gap-2 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                <span>Terdapat kesalahan pada isian formulir:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Judul Berita -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Judul Kabar Penyaluran <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required
                    placeholder="Contoh: Beras Santri Tersalurkan: 50 Karung Beras Berkualitas Tiba di Pesantren..."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Grid Kategori & Program Terkait -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Kategori Penyaluran <span class="text-rose-500">*</span>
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

                        // Gabungkan dengan kategori lain yang ada di database (jika ada)
                        $allCats = collect($officialPillars);
                        if (isset($existingCategories)) {
                            foreach ($existingCategories as $eCat) {
                                if (!$allCats->contains(fn($c) => strcasecmp($c, $eCat) === 0)) {
                                    $allCats->push($eCat);
                                }
                            }
                        }

                        $currentCat = old('category', $article->category ?? 'Pendidikan');
                        $isCustom = !empty($currentCat) && !$allCats->contains(fn($c) => strcasecmp($c, $currentCat) === 0);
                        if ($isCustom) {
                            $selectedVal = '__custom__';
                            $customVal = $currentCat;
                        } else {
                            $selectedVal = $currentCat;
                            $customVal = old('custom_category', '');
                        }
                    @endphp

                    <select id="category" name="category" required onchange="toggleArticleCustomCategory(this)"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <optgroup label="Program & Pilar Resmi GSC">
                            @foreach($officialPillars as $pillar)
                                <option value="{{ $pillar }}" {{ strcasecmp($selectedVal, $pillar) === 0 ? 'selected' : '' }}>
                                    {{ $pillar }}
                                </option>
                            @endforeach
                        </optgroup>

                        @if($allCats->count() > count($officialPillars))
                            <optgroup label="Kategori Lainnya Tercatat">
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

                    <!-- Input Kategori Kustom Jika Memilih Ketik Baru -->
                    <div id="customCategoryWrapper" class="mt-2 {{ $selectedVal === '__custom__' ? '' : 'hidden' }}">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#077A97]">
                                <i data-lucide="tag" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="custom_category" name="custom_category"
                                value="{{ $customVal }}"
                                placeholder="Ketik nama kategori baru..."
                                class="w-full pl-9 pr-4 py-2 bg-[#D4EAEF]/50 border border-[#A9D4DF] rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#077A97] focus:bg-white transition-all">
                        </div>
                        <p class="text-[11px] text-[#077A97] mt-1">Kategori baru akan otomatis tersimpan dan masuk ke daftar filter.</p>
                    </div>
                </div>

                <div>
                    <label for="program_id" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Terkait Program Donasi <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                    </label>
                    <select id="program_id" name="program_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                        <option value="">-- Sedekah / Program Fleksibel GSC --</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog->id }}" {{ old('program_id', $article->program_id) == $prog->id ? 'selected' : '' }}>
                                {{ $prog->title }} {{ $prog->is_general ? '(Sedekah)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Jika dipilih, berita ini akan menampilkan tombol ajakan donasi langsung ke program tersebut.</p>
                </div>
            </div>

            <!-- Grid Lokasi & Penulis -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="location" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Lokasi Penyaluran <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="location" name="location" value="{{ old('location', $article->location ?? 'Cilacap') }}" required
                            placeholder="Contoh: CILACAP, KESUGIHAN, JERUKLEGI"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>

                <div>
                    <label for="author" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Penulis / Tim Peliput
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="author" name="author" value="{{ old('author', $article->author ?? (auth()->user()->name ?? 'Relawan GSC')) }}"
                            placeholder="Contoh: Tim Relawan GSC"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    </div>
                </div>
            </div>

            <!-- Upload Foto Dokumentasi (Thumbnail) -->
            <!-- Upload Foto Dokumentasi (Thumbnail) dengan Live Preview -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Foto Dokumentasi Kegiatan (Thumbnail Utama) <span class="text-slate-400 font-normal lowercase">(maks 3MB)</span>
                </label>

                <!-- Input File Tersembunyi (dipicu lewat klik tombol / dropzone) -->
                <input type="file" id="thumbnailInput" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="previewThumbnail(this)">

                <!-- Dropzone / Area Pilih File (Tampil saat belum ada file dipilih) -->
                <div id="uploadDropzone" onclick="document.getElementById('thumbnailInput').click()"
                    class="border-2 border-dashed border-slate-300 hover:border-[#077A97] rounded-2xl p-6 text-center bg-slate-50/50 hover:bg-[#D4EAEF]/30 cursor-pointer transition-all group {{ ($isEdit && $article->thumbnail) ? 'hidden' : '' }}">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-xs border border-slate-200/80 flex items-center justify-center mx-auto mb-3 text-slate-400 group-hover:text-[#077A97] group-hover:scale-110 transition-all">
                        <i data-lucide="image-plus" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-800 group-hover:text-[#077A97] transition-colors">
                        Klik untuk Memilih Foto Dokumentasi
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Pilih foto dari komputer atau galeri ponsel Anda</p>
                    <div class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-slate-600 shadow-xs group-hover:border-[#A9D4DF]">
                        <i data-lucide="upload" class="w-3.5 h-3.5 text-[#077A97]"></i>
                        <span>Pilih File Gambar</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2.5">Format: JPG, PNG, WEBP (Maksimal 3 MB &bull; Disarankan orientasi lanskap 16:9 / 4:3)</p>
                </div>

                <!-- Container Live Preview (Tampil saat ada file dipilih atau saat Edit data lama) -->
                <div id="previewContainer" class="{{ ($isEdit && $article->thumbnail) ? '' : 'hidden' }} space-y-3">
                    <div class="relative rounded-2xl overflow-hidden border-2 border-[#077A97]/30 bg-slate-950 shadow-md group">
                        <!-- Gambar Preview -->
                        <img id="previewImage" src="{{ ($isEdit && $article->thumbnail) ? $article->thumbnail_url : '' }}" alt="Preview Foto Dokumentasi"
                            class="w-full max-h-72 object-cover object-center">
                        
                        <!-- Badge Status di Atas Gambar -->
                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span id="previewBadge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600/90 text-white shadow-md backdrop-blur-xs">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                <span id="previewBadgeText">{{ ($isEdit && $article->thumbnail) ? 'Foto Dokumentasi Tersimpan' : 'Foto Baru Terpilih' }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Bar Informasi File & Tombol Aksi -->
                    <div class="p-3.5 rounded-xl bg-[#D4EAEF]/70 border border-[#A9D4DF] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-white text-[#077A97] flex items-center justify-center flex-shrink-0 shadow-xs border border-[#A9D4DF]">
                                <i data-lucide="file-image" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p id="previewFileName" class="text-xs font-bold text-slate-900 truncate">
                                    {{ ($isEdit && $article->thumbnail) ? basename($article->thumbnail) : 'foto-dokumentasi.jpg' }}
                                </p>
                                <p id="previewFileSize" class="text-[11px] text-[#077A97] font-medium">
                                    {{ ($isEdit && $article->thumbnail) ? 'Foto saat ini tersimpan di server' : 'Siap diunggah saat formulir disimpan' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="document.getElementById('thumbnailInput').click()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold transition-all shadow-xs">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#077A97]"></i>
                                <span>Ganti Foto</span>
                            </button>

                            <button type="button" onclick="cancelThumbnailSelection()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition-all border border-rose-200 shadow-xs">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                <span>Batal</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Excerpt (Ringkasan) -->
            <div>
                <label for="excerpt" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Ringkasan Singkat (Lead Paragraph)
                </label>
                <textarea id="excerpt" name="excerpt" rows="2"
                    placeholder="Tuliskan 1-2 kalimat ringkasan yang menarik. Akan muncul di kartu berita beranda dan cuplikan sosial media."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('excerpt', $article->excerpt) }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika ingin sistem memotong otomatis dari isi berita.</p>
            </div>

            <!-- Isi Lengkap Berita -->
            <div>
                <label for="content" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Isi Lengkap Cerita Penyaluran <span class="text-rose-500">*</span>
                </label>
                <textarea id="content" name="content" rows="10" required
                    placeholder="Tuliskan cerita lengkap mengenai kegiatan penyaluran donasi:&#10;- Siapa penerima manfaatnya?&#10;- Berapa bantuan yang disalurkan?&#10;- Bagaimana situasi dan respon mereka di lokasi?&#10;- Doa dan ucapan terima kasih kepada para donatur GSC."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all font-sans leading-relaxed">{{ old('content', $article->content) }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1">Gunakan enter/paragraf baru untuk memisahkan alinea cerita agar nyaman dibaca.</p>
            </div>

            <!-- Status Publikasi & Notifikasi WA Otomatis -->
            <div class="pt-2 border-t border-slate-100 space-y-3">
                <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-[#D4EAEF]/60 hover:border-[#A9D4DF] transition-colors">
                    <input type="checkbox" name="is_published" value="1"
                        {{ old('is_published', $article->is_published ?? true) ? 'checked' : '' }}
                        class="mt-0.5 w-4 h-4 rounded text-[#077A97] focus:ring-[#077A97] border-slate-300">
                    <div>
                        <span class="text-sm font-bold text-slate-800">Terbitkan Langsung ke Website Donatur</span>
                        <p class="text-xs text-slate-500 mt-0.5">Jika dicentang, berita ini akan langsung tampil di beranda dan halaman berita publik. Hapus centang jika masih ingin menyimpannya sebagai draf rahasia.</p>
                    </div>
                </label>

                @if($isEdit && $article->isWaNotified())
                    <div class="p-4 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-700 space-y-1">
                        <p class="font-bold text-slate-900">
                            Notifikasi WhatsApp Sudah Terjadwal / Terkirim ({{ $article->wa_sent_count }}/{{ $article->wa_notified_count }} Donatur)
                        </p>
                        <p class="text-[11px] text-slate-500">
                            Dijadwalkan pada {{ $article->wa_notified_at->format('d/m/Y H:i') }} WIB &bull; Target otomatis: {{ $article->wa_notified_period ?? '-' }}. Menyimpan perubahan edit tidak akan mengirim pesan ulang ke donatur.
                        </p>
                    </div>
                @else
                    <label class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50/70 border border-emerald-200/90 cursor-pointer hover:bg-emerald-50 transition-colors">
                        <input type="checkbox" name="auto_notify_wa" value="1"
                            {{ old('auto_notify_wa', !$isEdit) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 rounded text-emerald-600 focus:ring-emerald-600 border-emerald-300">
                        <div>
                            <span class="text-sm font-bold text-emerald-950">Otomatis Kirim Notifikasi WA ke Donatur Program Terkait</span>
                            <p class="text-xs text-emerald-800/90 mt-0.5 leading-relaxed">
                                Saat berita diterbitkan dan ditautkan ke Program Donasi, sistem otomatis mendeteksi donatur terverifikasi sesuai jadwal tayang program (atau donatur baru sejak kabar penyaluran terakhir) lalu mengirimkannya bertahap via 1 jalur antrean global (jeda 15–25 detik/pesan, maks. 150/hari). Hapus centang jika ini hanya arsip lama atau uji coba.
                            </p>
                        </div>
                    </label>
                @endif
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white text-sm font-bold shadow-md shadow-blue-950/20 transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan Berita' : 'Terbitkan Kabar Penyaluran' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleArticleCustomCategory(select) {
        const wrapper = document.getElementById('customCategoryWrapper');
        const input = document.getElementById('custom_category');
        if (select.value === '__custom__') {
            wrapper.classList.remove('hidden');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function previewThumbnail(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validasi ukuran maks 3MB
            if (file.size > 3 * 1024 * 1024) {
                alert('Ukuran file foto terlalu besar (maksimal 3 MB). Silakan pilih foto lain.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const dropzone = document.getElementById('uploadDropzone');
                const container = document.getElementById('previewContainer');
                const previewImg = document.getElementById('previewImage');
                const fileName = document.getElementById('previewFileName');
                const fileSize = document.getElementById('previewFileSize');
                const badgeText = document.getElementById('previewBadgeText');

                previewImg.src = e.target.result;
                fileName.textContent = file.name;

                // Format ukuran file
                const sizeKb = (file.size / 1024).toFixed(1);
                const sizeFormatted = file.size > 1024 * 1024 
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB' 
                    : sizeKb + ' KB';
                fileSize.textContent = sizeFormatted + ' • Siap diunggah saat formulir disimpan';
                badgeText.textContent = 'Foto Baru Terpilih';

                dropzone.classList.add('hidden');
                container.classList.remove('hidden');

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function cancelThumbnailSelection() {
        const input = document.getElementById('thumbnailInput');
        const dropzone = document.getElementById('uploadDropzone');
        const container = document.getElementById('previewContainer');
        const previewImg = document.getElementById('previewImage');

        input.value = '';

        @if($isEdit && $article->thumbnail)
            // Kembalikan ke foto lama saat ini di server
            previewImg.src = '{{ $article->thumbnail_url }}';
            document.getElementById('previewFileName').textContent = '{{ basename($article->thumbnail) }}';
            document.getElementById('previewFileSize').textContent = 'Foto saat ini tersimpan di server';
            document.getElementById('previewBadgeText').textContent = 'Foto Dokumentasi Tersimpan';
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
