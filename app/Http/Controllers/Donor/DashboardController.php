<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Dashboard Ringkasan & Riwayat Donasi Pribadi Donatur
     */
    public function index(Request $request)
    {
        // Otomatis batalkan transaksi pending yang melewati batas 24 jam
        Donation::expireOverdueTransactions();

        $user = Auth::user();
        $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone ?? '');
        $altPhone = str_starts_with($cleanPhone, '0')
            ? '62' . substr($cleanPhone, 1)
            : (str_starts_with($cleanPhone, '62') ? '0' . substr($cleanPhone, 2) : $cleanPhone);

        // Ambil query dasar transaksi milik user (berdasarkan user_id atau nomor WhatsApp)
        $baseQuery = Donation::with(['program', 'bankAccount'])
            ->where(function ($q) use ($user, $cleanPhone, $altPhone) {
                $q->where('user_id', $user->id);
                if (!empty($cleanPhone)) {
                    $q->orWhere('donor_phone', $cleanPhone)
                      ->orWhere('donor_phone', $altPhone);
                }
            });

        // Ringkasan KPI Kebaikan Donatur
        $allDonations = (clone $baseQuery)->get();
        $totalVerifiedAmount = $allDonations->where('status', Donation::STATUS_VERIFIED)->sum('amount');
        $verifiedCount = $allDonations->where('status', Donation::STATUS_VERIFIED)->count();
        $programsSupportedCount = $allDonations->where('status', Donation::STATUS_VERIFIED)->pluck('program_id')->unique()->filter()->count();
        $pendingCount = $allDonations->whereIn('status', [Donation::STATUS_PENDING_PAYMENT, Donation::STATUS_PENDING_VERIFICATION, Donation::STATUS_ACTION_NEEDED])->count();
        $cancelledCount = $allDonations->where('status', Donation::STATUS_CANCELLED)->count();

        $kpis = [
            'total_verified_amount' => $totalVerifiedAmount,
            'verified_count' => $verifiedCount,
            'programs_supported' => $programsSupportedCount,
            'pending_count' => $pendingCount,
        ];

        $counts = [
            'all' => $allDonations->count(),
            'verified' => $verifiedCount,
            'pending' => $pendingCount,
            'cancelled' => $cancelledCount,
        ];

        // Filter status transaksi
        $status = $request->query('status', 'all');
        $query = clone $baseQuery;

        if ($status === 'verified') {
            $query->where('status', Donation::STATUS_VERIFIED);
        } elseif ($status === 'pending') {
            $query->whereIn('status', [Donation::STATUS_PENDING_PAYMENT, Donation::STATUS_PENDING_VERIFICATION, Donation::STATUS_ACTION_NEEDED]);
        } elseif ($status === 'cancelled') {
            $query->where('status', Donation::STATUS_CANCELLED);
        }

        // Tampilkan 5 per halaman agar pagination aktif, rapi, dan tidak memanjang
        $donations = $query->latest()->paginate(5)->withQueryString();

        $currentTab = $request->query('tab', 'donations');

        return view('donor.dashboard', compact('user', 'donations', 'kpis', 'counts', 'status', 'currentTab'));
    }

    /**
     * Perbarui Profil Pribadi Donatur
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email tersebut sudah digunakan akun lain.',
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);

        $user->update([
            'name' => $validated['name'],
            'phone' => $cleanPhone,
            'email' => $validated['email'],
        ]);

        return redirect()->route('donor.dashboard', ['tab' => 'profile'])->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Perbarui Kata Sandi Donatur
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini salah.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('donor.dashboard', ['tab' => 'profile'])->with('success', 'Kata sandi akun Anda berhasil diubah.');
    }
}

