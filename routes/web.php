<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Donor\DashboardController as DonorDashboardController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Website Fundraising Gerak Sedekah Cilacap (GSC)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. RUTE PUBLIK DONATUR (Tanpa Akun & Tanpa Login)
// ==========================================

// Beranda Publik
Route::get('/', [PublicController::class, 'index'])->name('home');

// Katalog & Detail Program Donasi
Route::get('/program', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/program/{slug}', [PublicController::class, 'programDetail'])->name('programs.detail');

// Halaman Detail Sedekah (Gaya Editorial + Tab Detail / Kabar Terbaru / Donatur)
Route::get('/sedekah', [PublicController::class, 'sedekah'])->name('sedekah.index');

// Layanan Zakat (Zakat Penghasilan, Zakat Maal, Zakat Fitrah)
Route::get('/zakat', [PublicController::class, 'zakat'])->name('zakat.index');
Route::get('/zakat/{type}', [PublicController::class, 'zakat'])->name('zakat.show');

// Portal Berita & Kisah Penyaluran Donasi
Route::get('/berita', [PublicController::class, 'articles'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'articleDetail'])->name('news.show');

// Formulir Donasi
Route::get('/donasi', [PublicController::class, 'donateForm'])->name('donation.form');
Route::get('/donasi/{slug}', [PublicController::class, 'donateForm'])->name('donation.form.program');
Route::post('/donasi', [PublicController::class, 'storeDonation'])->name('donation.store');

// Instruksi Pembayaran & Unggah Bukti
Route::get('/donasi/instruksi/{transaction_number}', [PublicController::class, 'instruction'])->name('donation.instruction')->where('transaction_number', '.*');
Route::post('/donasi/instruksi/{transaction_number}/upload', [PublicController::class, 'uploadProof'])->name('donation.upload-proof')->where('transaction_number', '.*');
Route::get('/donasi/bukti/{transaction_number}', [PublicController::class, 'viewProof'])->name('donation.view-proof')->where('transaction_number', '.*');

// Cek Status Donasi Mandiri (Mudah dengan Nomor WhatsApp atau No. Transaksi)
Route::get('/cek-donasi', [PublicController::class, 'checkStatusForm'])->name('donation.check');
Route::post('/cek-donasi', [PublicController::class, 'checkStatusProcess'])->name('donation.check.process');
Route::get('/cek-donasi/{transaction_number}', [PublicController::class, 'checkStatusDetail'])->name('donation.check.detail')->where('transaction_number', '.*');

// Kuitansi & Tanda Terima Sah Donasi Resmi Digital
Route::get('/donasi/kuitansi/{transaction_number}', [PublicController::class, 'receipt'])->name('donation.receipt')->where('transaction_number', '.*');


// ==========================================
// 2. RUTE AUTENTIKASI SATU PINTU (Publik & Pengelola)
// ==========================================
Route::middleware('guest')->group(function () {
    // Satu Pintu Masuk
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Pendaftaran Akun Donatur
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Lupa Password Mandiri (Opsi 1: Verifikasi Email + Nomor WhatsApp)
    Route::get('/lupa-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/lupa-password/verifikasi', [AuthController::class, 'verifyForgotPassword'])->name('password.verify');
    Route::get('/lupa-password/reset', [AuthController::class, 'showResetPasswordForm'])->name('password.reset.form');
    Route::post('/lupa-password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Alias rute lama /admin/login agar tetap redirect aman ke satu pintu login
Route::get('/admin/login', function () {
    return redirect()->route('login');
})->name('admin.login');

// Logout Global
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// 3. RUTE KHUSUS DONATUR TERDAFTAR (Role: donor)
// ==========================================
Route::middleware(['auth', 'role:donor'])->prefix('donatur')->name('donor.')->group(function () {
    Route::get('/dashboard', [DonorDashboardController::class, 'index'])->name('dashboard');
    Route::put('/profile', [DonorDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [DonorDashboardController::class, 'updatePassword'])->name('password.update');
});

// Shortcut Global /dashboard (Redirect sesuai role pengguna yang sedang login)
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) {
        return redirect()->route('login');
    }
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->role === 'treasurer') {
        return redirect()->route('admin.donations.index');
    }
    return redirect()->route('donor.dashboard');
})->middleware('auth')->name('dashboard');


// ==========================================
// 4. RUTE PENGELOLA INTERNAL (Admin & Bendahara)
// ==========================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,treasurer'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // A. FITUR BERSAMA (Admin & Bendahara)
    // ==========================================

    // Dashboard Ringkasan Keuangan & Donasi
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Transaksi Donasi & Verifikasi Mutasi
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/donations/export', [DonationController::class, 'export'])->name('donations.export');
    Route::get('/donations/report', [DonationController::class, 'report'])->name('donations.report');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('donations.show');
    Route::post('/donations/{donation}/verify', [DonationController::class, 'verify'])->name('donations.verify');
    Route::post('/donations/{donation}/send-wa-receipt', [DonationController::class, 'sendWaReceipt'])->name('donations.send_wa_receipt');
    Route::post('/donations/{donation}/send-wa-action', [DonationController::class, 'sendWaAction'])->name('donations.send_wa_action');
    Route::post('/donations/{donation}/action-needed', [DonationController::class, 'actionNeeded'])->name('donations.action-needed');
    Route::post('/donations/{donation}/cancel', [DonationController::class, 'cancel'])->name('donations.cancel');
    Route::get('/donations/{donation}/proof', [DonationController::class, 'viewProof'])->name('donations.proof');

    // Rekap Donatur & Riwayat Kebaikan Donatur
    Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
    Route::get('/donors/{phone}', [DonorController::class, 'show'])->name('donors.show');

    // Manajemen Rekening Bank Resmi GSC (Tujuan Donasi)
    Route::get('/bank-accounts', [BankAccountController::class, 'index'])->name('bank-accounts.index');
    Route::get('/bank-accounts/create', [BankAccountController::class, 'create'])->name('bank-accounts.create');
    Route::post('/bank-accounts', [BankAccountController::class, 'store'])->name('bank-accounts.store');
    Route::get('/bank-accounts/{bankAccount}/edit', [BankAccountController::class, 'edit'])->name('bank-accounts.edit');
    Route::put('/bank-accounts/{bankAccount}', [BankAccountController::class, 'update'])->name('bank-accounts.update');
    Route::post('/bank-accounts/{bankAccount}/toggle', [BankAccountController::class, 'toggleStatus'])->name('bank-accounts.toggle');

    // Pengaturan Profil & Kata Sandi Mandiri
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');


    // ==========================================
    // B. FITUR KHUSUS ADMINISTRATOR UTAMA (Role: Admin)
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        // Hapus Transaksi Donasi (Hanya Admin untuk menjaga jejak audit bendahara)
        Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');

        // Manajemen Program Donasi (Kampanye Penggalangan Dana)
        Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
        Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
        Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
        Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
        Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
        Route::post('/programs/{program}/toggle', [ProgramController::class, 'toggleStatus'])->name('programs.toggle');

        // Manajemen Kabar Penyaluran / Berita Publikasi
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::post('/articles/{article}/toggle', [ArticleController::class, 'toggleStatus'])->name('articles.toggle');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

        // Manajemen Akun Pengelola & Reset Password Staf
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
