<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar akun pengguna sistem (Staf Internal & Akun Donatur).
     */
    public function index(Request $request)
    {
        $roleFilter = $request->query('role', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = User::latest();

        if ($roleFilter === 'staff') {
            $query->whereIn('role', [User::ROLE_ADMIN, User::ROLE_TREASURER]);
        } elseif ($roleFilter === 'donor') {
            $query->where('role', User::ROLE_DONOR);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => User::count(),
            'staff' => User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_TREASURER])->count(),
            'donor' => User::where('role', User::ROLE_DONOR)->count(),
        ];

        return view('admin.users.index', compact('users', 'roleFilter', 'search', 'counts'));
    }

    /**
     * Tampilkan formulir tambah staf baru.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Simpan staf baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'treasurer'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun harus Administrator atau Bendahara.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengelola '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Tampilkan formulir edit data & hak akses (role) pengguna.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Perbarui data & hak akses (role) pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_TREASURER, User::ROLE_DONOR])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'phone.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun harus Administrator, Bendahara, atau Donatur / User.',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== $user->role) {
            return back()
                ->withInput()
                ->with('warning', 'Anda tidak dapat mengubah hak akses (role) akun Anda sendiri yang sedang aktif.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'role' => $validated['role'],
        ]);

        $roleLabel = match ($user->role) {
            User::ROLE_ADMIN => 'Administrator',
            User::ROLE_TREASURER => 'Bendahara',
            default => 'Donatur / User',
        };

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$user->name}' berhasil diperbarui (Peran: {$roleLabel}).");
    }

    /**
     * Reset password staf lain oleh Administrator (misal jika staf lupa kata sandi).
     */
    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->back()
            ->with('success', "Password untuk akun '{$user->name}' berhasil direset.");
    }

    /**
     * Hapus akun pengguna/staf (Administrator tidak boleh menghapus akun sendiri).
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('warning', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->back()
            ->with('success', "Akun '{$userName}' berhasil dihapus.");
    }
}

