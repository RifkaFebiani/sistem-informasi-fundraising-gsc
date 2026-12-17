@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Staf')
@section('page_title', 'Pengaturan Pengguna')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 transition-colors">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-slate-800 font-semibold">Manajemen Pengguna</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Pengguna & Hak Akses</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun staf internal (Administrator & Bendahara) serta akun donatur terdaftar.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white font-semibold text-xs shadow-md shadow-blue-950/20 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Staf Baru</span>
        </a>
    </div>

    <!-- Alert Penjelasan Hak Akses -->
    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-[#095E70] flex items-start gap-3">
        <i data-lucide="shield-check" class="w-5 h-5 text-[#077A97] mt-0.5 flex-shrink-0"></i>
        <div class="text-xs space-y-1">
            <p class="font-bold">Pembagian Hak Akses Pengguna:</p>
            <p class="text-slate-600 leading-relaxed">
                <strong class="text-purple-700">Administrator</strong> memiliki akses penuh mengelola program donasi, berita, transaksi, dan pengguna.
                <strong class="text-[#077A97]">Bendahara</strong> berfokus pada verifikasi mutasi donasi, laporan keuangan, dan rekening bank.
                Sedangkan <strong class="text-[#077A97]">Donatur / User</strong> adalah akun pengguna publik untuk memantau riwayat donasi dan mengunduh kuitansi digital.
            </p>
        </div>
    </div>

    <!-- Tab Filter & Pencarian -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs sm:text-sm">
            <a href="{{ route('admin.users.index', $search !== '' ? ['search' => $search] : []) }}"
                class="px-4 py-2 rounded-xl font-medium whitespace-nowrap transition-colors {{ $roleFilter === 'all' ? 'bg-slate-900 text-white font-semibold shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Semua ({{ $counts['all'] }})
            </a>

            <a href="{{ route('admin.users.index', array_filter(['role' => 'staff', 'search' => $search !== '' ? $search : null])) }}"
                class="px-4 py-2 rounded-xl font-medium whitespace-nowrap transition-colors flex items-center gap-1.5 {{ $roleFilter === 'staff' ? 'bg-[#077A97] text-white font-semibold shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                <span>Staf Internal ({{ $counts['staff'] }})</span>
            </a>

            <a href="{{ route('admin.users.index', array_filter(['role' => 'donor', 'search' => $search !== '' ? $search : null])) }}"
                class="px-4 py-2 rounded-xl font-medium whitespace-nowrap transition-colors flex items-center gap-1.5 {{ $roleFilter === 'donor' ? 'bg-[#077A97] text-white font-semibold shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <i data-lucide="heart-handshake" class="w-3.5 h-3.5"></i>
                <span>Akun Donatur ({{ $counts['donor'] }})</span>
            </a>
        </div>

        <!-- Live Search Pengguna -->
        <form method="GET" action="{{ route('admin.users.index') }}" id="userFilterForm" class="flex items-center gap-2 w-full md:w-72">
            @if($roleFilter !== 'all')
                <input type="hidden" name="role" value="{{ $roleFilter }}">
            @endif
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" id="userSearchInput" value="{{ $search }}"
                    placeholder="Cari nama, email, no. WA..."
                    autocomplete="off"
                    class="w-full pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#077A97] transition-all">
            </div>
            @if($search !== '')
                <a href="{{ route('admin.users.index', $roleFilter !== 'all' ? ['role' => $roleFilter] : []) }}"
                    title="Reset Pencarian"
                    class="p-2 bg-white border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Pengguna -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($users->isEmpty())
            <div class="p-14 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Tidak Ada Pengguna Ditemukan</h4>
                <p class="text-xs text-slate-500 mt-1">
                    @if($search !== '')
                        Tidak ada akun yang cocok dengan kata kunci "{{ $search }}".
                    @else
                        Belum ada data pengguna pada kategori ini.
                    @endif
                </p>
                @if($search !== '' || $roleFilter !== 'all')
                    <a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Tampilkan Semua Pengguna</span>
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                            <th class="px-6 py-4">Nama & Kontak</th>
                            <th class="px-6 py-4">Peran (Role)</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Terdaftar</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($users as $u)
                            @php
                                $avatarStyle = match ($u->role) {
                                    \App\Models\User::ROLE_ADMIN => 'bg-purple-100 text-purple-800 border border-purple-200',
                                    \App\Models\User::ROLE_TREASURER => 'bg-[#095E70] text-blue-100',
                                    default => 'bg-[#D4EAEF] text-[#077A97] border border-[#A9D4DF]',
                                };
                                $roleLabel = match ($u->role) {
                                    \App\Models\User::ROLE_ADMIN => 'Administrator',
                                    \App\Models\User::ROLE_TREASURER => 'Bendahara',
                                    default => 'Donatur / User',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full {{ $avatarStyle }} flex items-center justify-center font-bold text-xs flex-shrink-0">
                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 flex items-center gap-1.5">
                                                <span>{{ $u->name }}</span>
                                                @if($u->id === auth()->id())
                                                    <span class="text-xs font-medium text-slate-400">(Anda)</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-slate-500 font-mono">
                                                {{ $u->email }}
                                                @if($u->phone)
                                                    <span class="mx-1 text-slate-300">&bull;</span>{{ $u->phone }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($u->role === \App\Models\User::ROLE_ADMIN)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200">
                                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                            <span>Administrator</span>
                                        </span>
                                    @elseif($u->role === \App\Models\User::ROLE_TREASURER)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#077A97] border border-blue-200">
                                            <i data-lucide="badge-dollar-sign" class="w-3.5 h-3.5"></i>
                                            <span>Bendahara</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#D4EAEF]/70 text-[#077A97] border border-[#A9D4DF]">
                                            <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                            <span>Donatur / User</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $u->created_at ? $u->created_at->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Tombol Edit Data & Role -->
                                        <a href="{{ route('admin.users.edit', $u) }}"
                                            title="Edit Data & Hak Akses"
                                            class="px-3 py-1.5 rounded-lg border border-slate-200 hover:border-[#077A97] hover:bg-[#D4EAEF]/50 text-[#077A97] text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            <span>Edit</span>
                                        </a>

                                        <!-- Tombol Reset Password -->
                                        <button type="button" 
                                            onclick="openResetModal({{ $u->id }}, '{{ addslashes($u->name) }}')"
                                            title="Reset Password Akun" 
                                            class="px-3 py-1.5 rounded-lg border border-slate-200 hover:border-amber-300 hover:bg-amber-50 text-amber-700 text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                            <i data-lucide="key" class="w-3.5 h-3.5"></i>
                                            <span>Reset Sandi</span>
                                        </button>

                                        <!-- Tombol Hapus (tidak bisa hapus akun sendiri) -->
                                        @if($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($u->name) }} ({{ $roleLabel }})?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Akun" class="p-1.5 rounded-lg border border-slate-200 hover:border-rose-300 hover:bg-rose-50 text-rose-600 transition-colors">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>

</div>

<!-- Modal Reset Password -->
<div id="resetModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-5 animate-in fade-in zoom-in-95 duration-150">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-100">
                    <i data-lucide="key-round" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Reset Kata Sandi Akun</h3>
                    <p id="resetModalSubtitle" class="text-xs text-slate-500">Akun: -</p>
                </div>
            </div>
            <button type="button" onclick="closeResetModal()" class="text-slate-400 hover:text-slate-600 p-1">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="resetModalForm" method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label for="modal_password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                    Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="modal_password" name="password" required minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <button type="button" onclick="togglePasswordVisibility('modal_password', this)"
                        class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                        title="Sandi disembunyikan (klik untuk melihat)">
                        <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="modal_password_confirmation" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                    Ulangi Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="modal_password_confirmation" name="password_confirmation" required minlength="8"
                        placeholder="Ketik ulang password baru"
                        class="w-full pl-4 pr-11 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#077A97] focus:bg-white transition-all">
                    <button type="button" onclick="togglePasswordVisibility('modal_password_confirmation', this)"
                        class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600 flex items-center transition-colors"
                        title="Sandi disembunyikan (klik untuk melihat)">
                        <i data-lucide="eye-off" class="w-4 h-4 eye-icon"></i>
                    </button>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-semibold shadow-md shadow-blue-950/20 flex items-center gap-1.5 transition-all">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    <span>Simpan Sandi Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) return;

        const isCurrentlyHidden = input.type === 'password';
        input.type = isCurrentlyHidden ? 'text' : 'password';

        const icon = btn.querySelector('.eye-icon');
        if (icon) {
            if (isCurrentlyHidden) {
                icon.setAttribute('data-lucide', 'eye');
                btn.setAttribute('title', 'Sandi ditampilkan (klik untuk menyembunyikan)');
            } else {
                icon.setAttribute('data-lucide', 'eye-off');
                btn.setAttribute('title', 'Sandi disembunyikan (klik untuk melihat)');
            }
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    }

    function openResetModal(userId, userName) {
        const modal = document.getElementById('resetModal');
        const form = document.getElementById('resetModalForm');
        const subtitle = document.getElementById('resetModalSubtitle');

        subtitle.textContent = 'Akun: ' + userName;
        form.action = '{{ url("/admin/users") }}/' + userId + '/reset-password';

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        ['modal_password', 'modal_password_confirmation'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                el.value = '';
                el.type = 'password';
                const btn = el.parentElement.querySelector('button');
                if (btn) {
                    btn.setAttribute('title', 'Sandi disembunyikan (klik untuk melihat)');
                    const icon = btn.querySelector('.eye-icon');
                    if (icon) icon.setAttribute('data-lucide', 'eye-off');
                }
            }
        });
        if (typeof lucide !== 'undefined') lucide.createIcons();

        document.getElementById('modal_password').focus();
    }

    function closeResetModal() {
        const modal = document.getElementById('resetModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('resetModal').addEventListener('click', function(e) {
        if (e.target === this) closeResetModal();
    });

    // Live Search Pengguna (Debounce 500ms)
    document.addEventListener('DOMContentLoaded', function () {
        const userFilterForm = document.getElementById('userFilterForm');
        const userSearchInput = document.getElementById('userSearchInput');

        if (sessionStorage.getItem('user_search_focused') === 'true') {
            sessionStorage.removeItem('user_search_focused');
            if (userSearchInput) {
                userSearchInput.focus();
                const len = userSearchInput.value.length;
                userSearchInput.setSelectionRange(len, len);
            }
        }

        let userDebounceTimer;
        if (userSearchInput && userFilterForm) {
            userSearchInput.addEventListener('input', function () {
                clearTimeout(userDebounceTimer);
                userDebounceTimer = setTimeout(function () {
                    sessionStorage.setItem('user_search_focused', 'true');
                    userFilterForm.submit();
                }, 500);
            });

            userSearchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    clearTimeout(userDebounceTimer);
                    sessionStorage.setItem('user_search_focused', 'true');
                    userFilterForm.submit();
                }
            });
        }
    });
</script>
@endpush
@endsection

