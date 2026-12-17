<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Tampilkan Halaman Login Terpadu (Satu Pintu untuk Publik & Pengelola)
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses Masuk ke Sistem (Login)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $user = Auth::user();

            return $this->redirectBasedOnRole($user);
        }

        RateLimiter::hit($throttleKey, 60);

        throw ValidationException::withMessages([
            'email' => 'Alamat email atau kata sandi yang Anda masukkan tidak sesuai.',
        ]);
    }

    /**
     * Tampilkan Formulir Pendaftaran Akun Donatur
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Proses Pendaftaran Akun Donatur Baru
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.min' => 'Nomor WhatsApp minimal 9 digit.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan masuk menggunakan email ini.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $cleanPhone,
            'role' => User::ROLE_DONOR,
            'password' => Hash::make($validated['password']),
        ]);

        // Auto-link: Sambungkan donasi masa lalu yang pernah dibuat dengan nomor WA ini
        $altPhone = str_starts_with($cleanPhone, '0')
            ? '62' . substr($cleanPhone, 1)
            : (str_starts_with($cleanPhone, '62') ? '0' . substr($cleanPhone, 2) : $cleanPhone);

        Donation::whereNull('user_id')
            ->where(function ($q) use ($cleanPhone, $altPhone) {
                $q->where('donor_phone', $cleanPhone)
                  ->orWhere('donor_phone', $altPhone);
            })
            ->update(['user_id' => $user->id]);

        return redirect()->route('login')
            ->withInput(['email' => $user->email])
            ->with('success', "Alhamdulillah, pendaftaran akun atas nama {$user->name} berhasil! Silakan masuk menggunakan email dan kata sandi yang telah Anda buat.");
    }

    /**
     * Tampilkan Halaman Lupa Password (Opsi 1: Verifikasi Mandiri Email + WhatsApp)
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Verifikasi Pasangan Email & Nomor WhatsApp untuk Reset Password Mandiri
     */
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $request->input('phone'));
        $altPhone = str_starts_with($cleanPhone, '0')
            ? '62' . substr($cleanPhone, 1)
            : (str_starts_with($cleanPhone, '62') ? '0' . substr($cleanPhone, 2) : $cleanPhone);

        // Cari user dengan email dan nomor HP yang cocok
        $user = User::where('email', $request->input('email'))
            ->where(function ($q) use ($cleanPhone, $altPhone) {
                $q->where('phone', $cleanPhone)
                  ->orWhere('phone', $altPhone)
                  ->orWhere('phone', 'like', "%{$cleanPhone}%");
            })
            ->first();

        if (! $user) {
            return back()->withInput()->withErrors([
                'email' => 'Kombinasi alamat email dan nomor WhatsApp tidak cocok dengan akun terdaftar manapun. Pastikan data yang dimasukkan sama saat mendaftar.',
            ]);
        }

        // Simpan penanda otorisasi reset di sesi browser
        session([
            'pw_reset_user_id' => $user->id,
            'pw_reset_email' => $user->email,
            'pw_reset_token' => Str::random(40),
            'pw_reset_expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        return redirect()->route('password.reset.form')
            ->with('success', "Identitas akun Anda berhasil diverifikasi! Silakan tentukan kata sandi baru Anda.");
    }

    /**
     * Tampilkan Formulir Buat Kata Sandi Baru
     */
    public function showResetPasswordForm()
    {
        if (! session()->has('pw_reset_user_id')) {
            return redirect()->route('password.request')
                ->with('warning', 'Sesi verifikasi lupa kata sandi Anda belum dimulai atau sudah kedaluwarsa. Silakan ulangi langkah verifikasi.');
        }

        $email = session('pw_reset_email');

        return view('auth.reset-password', compact('email'));
    }

    /**
     * Simpan Kata Sandi Baru
     */
    public function resetPassword(Request $request)
    {
        if (! session()->has('pw_reset_user_id')) {
            return redirect()->route('password.request')
                ->with('warning', 'Sesi verifikasi telah kedaluwarsa. Silakan lakukan verifikasi ulang.');
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $userId = session('pw_reset_user_id');
        $user = User::findOrFail($userId);

        $user->update([
            'password' => Hash::make($request->input('password')),
        ]);

        // Bersihkan data sesi reset
        session()->forget(['pw_reset_user_id', 'pw_reset_email', 'pw_reset_token', 'pw_reset_expires_at']);

        return redirect()->route('login')
            ->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }

    /**
     * Keluar dari Sistem (Logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Redirect Berdasarkan Peran Pengguna
     */
    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === User::ROLE_TREASURER) {
            return redirect()->route('admin.donations.index');
        }

        // Default role: donor
        return redirect()->route('donor.dashboard');
    }
}

