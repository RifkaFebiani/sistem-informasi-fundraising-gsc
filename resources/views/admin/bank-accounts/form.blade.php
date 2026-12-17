@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Rekening: ' . $account->bank_name : 'Tambah Rekening Baru')
@section('page_title', $isEdit ? 'Edit Rekening Bank' : 'Tambah Rekening Resmi')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3 pb-2">
        <a href="{{ route('admin.bank-accounts.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $isEdit ? 'Perbarui Rekening Bank' : 'Tambah Rekening Resmi Baru' }}</h2>
            <p class="text-xs text-slate-500">Nomor rekening dan logo ini akan tampil langsung pada beranda serta petunjuk transfer donatur.</p>
        </div>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <p class="font-bold">Terjadi kesalahan pada input:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ $isEdit ? route('admin.bank-accounts.update', $account) : route('admin.bank-accounts.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="bank_name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Nama Bank / Dompet Digital <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $account->bank_name) }}" required
                    placeholder="Contoh: Bank Syariah Indonesia (BSI)"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <!-- Upload Logo Bank -->
            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-200 space-y-3">
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                    Logo Bank / Lembaga Keuangan (Opsional)
                </label>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <!-- Preview Container -->
                    <div class="w-28 h-16 rounded-xl bg-white border-2 border-dashed border-slate-200 flex items-center justify-center p-2 overflow-hidden shadow-2xs relative shrink-0">
                        @if($account->logo_url)
                            <img id="logoPreview" src="{{ $account->logo_url }}" alt="Logo {{ $account->bank_name }}" class="max-h-full max-w-full object-contain">
                        @else
                            <div id="logoPlaceholder" class="text-center text-slate-400">
                                <i data-lucide="image" class="w-6 h-6 mx-auto mb-0.5 opacity-60"></i>
                                <span class="text-[10px] block">Belum ada</span>
                            </div>
                            <img id="logoPreview" src="#" alt="Preview" class="max-h-full max-w-full object-contain hidden">
                        @endif
                    </div>

                    <!-- Input File -->
                    <div class="flex-1 space-y-1.5 w-full">
                        <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/jpg,image/svg+xml,image/webp"
                            onchange="previewBankLogo(event)"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#D4EAEF] file:text-[#095E70] hover:file:bg-[#A9D4DF] file:cursor-pointer cursor-pointer transition-all">
                        <p class="text-[11px] text-slate-500">
                            Format didukung: PNG, JPG, JPEG, SVG, WebP (Maks. 2MB). Disarankan berlatar transparan atau putih.
                        </p>
                    </div>
                </div>

                @if($isEdit && $account->logo)
                    <div class="pt-2 border-t border-slate-200/60 flex items-center gap-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded bg-white border-slate-300 text-rose-600 focus:ring-rose-500/20">
                            <span class="text-xs text-rose-600 font-medium">Hapus logo kustom yang tersimpan saat ini</span>
                        </label>
                    </div>
                @endif
            </div>

            <div>
                <label for="account_number" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Nomor Rekening <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $account->account_number) }}" required
                    placeholder="Contoh: 7112233445"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <div>
                <label for="account_name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Atas Nama Rekening <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="account_name" name="account_name" value="{{ old('account_name', $account->account_name) }}" required
                    placeholder="Contoh: Yayasan Gerak Sedekah Cilacap"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <div>
                <label for="branch" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Kantor Cabang (Opsional)
                </label>
                <input type="text" id="branch" name="branch" value="{{ old('branch', $account->branch) }}"
                    placeholder="Contoh: Kantor Cabang Cilacap"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
            </div>

            <div>
                <label for="instructions" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Petunjuk Transfer Tambahan (Opsional)
                </label>
                <textarea id="instructions" name="instructions" rows="2"
                    placeholder="Contoh: Dapat ditransfer via ATM Bersama atau Prima. Sertakan berita transfer jika diperlukan."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">{{ old('instructions', $account->instructions) }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $account->is_active ?? true) ? 'checked' : '' }}
                        class="rounded bg-white border-slate-300 text-[#077A97] focus:ring-[#077A97]/20">
                    <span class="text-xs font-bold text-slate-800">Aktifkan sebagai Rekening Tujuan Donasi (Tampil di Website)</span>
                </label>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.bank-accounts.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 flex items-center gap-2 transition-all">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Rekening' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewBankLogo(event) {
    const input = event.target;
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
