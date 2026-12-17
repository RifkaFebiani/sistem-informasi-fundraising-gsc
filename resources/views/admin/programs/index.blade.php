@extends('layouts.admin')

@section('title', 'Kelola Program Donasi')
@section('page_title', 'Program Donasi')

@section('content')
<div class="space-y-6">
    <!-- Header Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Daftar Program Fundraising GSC</h3>
            <p class="text-xs text-slate-500">Kelola campaign donasi, layanan Sedekah, Zakat, dan Wakaf Gerak Sedekah Cilacap.</p>
        </div>

        <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Program Baru</span>
        </a>
    </div>

    <!-- Programs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($programs as $program)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col group hover:shadow-md transition-shadow">
                <!-- Banner Image / Header -->
                <div class="relative h-44 bg-slate-100 overflow-hidden flex items-center justify-center">
                    @if($program->banner_image)
                        <img src="{{ $program->banner_url }}" alt="{{ $program->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="text-center p-6 text-slate-400">
                            <i data-lucide="folder-heart" class="w-12 h-12 mx-auto mb-1 text-slate-300"></i>
                            <span class="text-xs">Banner Belum Diatur</span>
                        </div>
                    @endif

                    <div class="absolute top-3 left-3 flex gap-2">
                        @if($program->is_general)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#077A97] text-white shadow-md">
                                Sedekah Utama
                            </span>
                        @endif
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 backdrop-blur text-slate-800 shadow-sm">
                            {{ $program->category ?? 'Umum' }}
                        </span>
                    </div>

                    <div class="absolute top-3 right-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $program->is_active ? 'bg-[#077A97] text-white' : 'bg-slate-700 text-slate-200' }} shadow-md">
                            {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h4 class="text-base font-bold text-slate-900 line-clamp-2 leading-snug">{{ $program->title }}</h4>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $program->short_description ?: Str::limit(strip_tags($program->description), 100) }}</p>
                    </div>

                    <!-- Funding Progress -->
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Terkumpul:</span>
                            <span class="font-bold text-[#077A97]">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Target:</span>
                            @if($program->target_amount)
                                <span class="font-medium text-slate-700">Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span>
                            @else
                                <span class="italic text-slate-400">Tanpa Target Nominal</span>
                            @endif
                        </div>

                        @if($program->target_amount)
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-[#077A97] rounded-full" style="width: {{ $program->progress_percentage }}%"></div>
                            </div>
                            <p class="text-[11px] text-right font-medium text-slate-400">{{ $program->progress_percentage }}% tercapai</p>
                        @endif

                        <div class="text-[11px] text-slate-400 pt-1 flex items-center justify-between">
                            <span>{{ $program->donations_count }} Total Transaksi</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <form method="POST" action="{{ route('admin.programs.toggle', $program) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                                {{ $program->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                <span>Edit</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm">
        {{ $programs->links() }}
    </div>
</div>
@endsection
