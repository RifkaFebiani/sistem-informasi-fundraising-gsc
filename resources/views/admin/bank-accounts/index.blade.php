@extends('layouts.admin')

@section('title', 'Rekening Resmi GSC')
@section('page_title', 'Rekening Resmi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Rekening Resmi Gerak Sedekah Cilacap</h3>
            <p class="text-xs text-slate-500">Rekening ini otomatis ditampilkan pada halaman depan (Beranda) dan instruksi transfer donatur.</p>
        </div>

        <a href="{{ route('admin.bank-accounts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Rekening Baru</span>
        </a>
    </div>

    <!-- Alert Keamanan Rekening -->
    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-3">
        <i data-lucide="shield-alert" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
        <div class="text-xs space-y-1">
            <p class="font-bold">Penting: Verifikasi Kebenaran Nomor Rekening</p>
            <p>Pastikan nomor rekening, nama bank, logo, dan atas nama rekening yang dimasukkan di bawah ini benar-benar merupakan rekening resmi Gerak Sedekah Cilacap.</p>
        </div>
    </div>

    <!-- Accounts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($accounts as $acc)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between space-y-5 hover:border-[#077A97]/40 transition-all">
                <div>
                    <!-- Header Card: Logo Bank & Status -->
                    <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-8 rounded-lg bg-slate-50 border border-slate-200/80 flex items-center justify-center p-1 overflow-hidden shrink-0">
                                @if($acc->logo_url)
                                    <img src="{{ $acc->logo_url }}" alt="Logo {{ $acc->short_name }}" class="max-h-full max-w-full object-contain">
                                @else
                                    <i data-lucide="building-2" class="w-4 h-4 text-slate-400"></i>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900 leading-tight">{{ $acc->bank_name }}</h4>
                                <span class="text-[10px] text-slate-400">
                                    {{ $acc->has_custom_logo ? 'Logo Kustom' : 'Logo Bawaan' }}
                                </span>
                            </div>
                        </div>

                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold shrink-0 {{ $acc->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                            {{ $acc->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <!-- Display Rekening -->
                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-900 to-slate-800 text-white font-mono shadow-inner my-2">
                        <p class="text-[11px] text-slate-400 font-sans uppercase">Nomor Rekening</p>
                        <p class="text-lg font-bold tracking-wider mt-1 text-teal-300 select-all">{{ $acc->account_number }}</p>
                        <p class="text-xs text-slate-300 font-sans mt-2">a.n. {{ $acc->account_name }}</p>
                    </div>

                    @if($acc->branch)
                        <p class="text-xs text-slate-500 mt-2">Kantor Cabang: <span class="font-medium text-slate-800">{{ $acc->branch }}</span></p>
                    @endif

                    @if($acc->instructions)
                        <p class="text-xs text-slate-500 italic mt-2 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                            "{{ $acc->instructions }}"
                        </p>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <form method="POST" action="{{ route('admin.bank-accounts.toggle', $acc) }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold {{ $acc->is_active ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' }} transition-colors">
                            {{ $acc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <a href="{{ route('admin.bank-accounts.edit', $acc) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                        <span>Edit &amp; Logo</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
