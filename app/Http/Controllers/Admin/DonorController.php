<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonorController extends Controller
{
    /**
     * Tampilkan rekapitulasi data donatur unik (teragregasi per nomor WhatsApp).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $sort = $request->query('sort', 'latest');

        // Ringkasan KPI Donatur Keseluruhan
        $distinctDonorsQuery = Donation::select('donor_phone')
            ->selectRaw('COUNT(*) as total_tx')
            ->selectRaw("SUM(CASE WHEN status = 'verified' THEN amount ELSE 0 END) as total_verified")
            ->groupBy('donor_phone');

        $allAggregated = $distinctDonorsQuery->get();
        $totalDonorsCount = $allAggregated->count();
        $loyalDonorsCount = $allAggregated->where('total_tx', '>=', 2)->count();
        $totalVerifiedAmount = $allAggregated->sum('total_verified');
        $avgDonation = $totalDonorsCount > 0 ? (int) ($totalVerifiedAmount / $totalDonorsCount) : 0;

        $kpis = [
            'total_donors' => $totalDonorsCount,
            'loyal_donors' => $loyalDonorsCount,
            'total_verified_amount' => $totalVerifiedAmount,
            'avg_donation' => $avgDonation,
        ];

        // Query tabel agregasi donatur
        $query = Donation::select(
            'donor_phone',
            DB::raw('MAX(donor_name) as donor_name'),
            DB::raw('MAX(donor_address) as donor_address'),
            DB::raw('COUNT(*) as total_donations'),
            DB::raw("SUM(CASE WHEN status = 'verified' THEN 1 ELSE 0 END) as verified_count"),
            DB::raw("SUM(CASE WHEN status = 'pending_verification' THEN 1 ELSE 0 END) as pending_verification_count"),
            DB::raw("SUM(CASE WHEN status = 'verified' THEN amount ELSE 0 END) as total_verified_amount"),
            DB::raw('MAX(created_at) as last_donation_at'),
            DB::raw('MIN(created_at) as first_donation_at'),
            DB::raw('MAX(is_anonymous) as has_anonymous')
        )->groupBy('donor_phone');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%{$search}%")
                  ->orWhere('donor_phone', 'like', "%{$search}%")
                  ->orWhere('donor_address', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'total_amount' => $query->orderByDesc('total_verified_amount')->orderByDesc('last_donation_at'),
            'donations_count' => $query->orderByDesc('total_donations')->orderByDesc('last_donation_at'),
            'oldest' => $query->orderBy('first_donation_at', 'asc'),
            default => $query->orderByDesc('last_donation_at'),
        };

        $donors = $query->paginate(15)->withQueryString();

        return view('admin.donors.index', compact('donors', 'kpis', 'search', 'sort'));
    }

    /**
     * Tampilkan detail rekapitulasi dan riwayat transaksi donatur berdasarkan nomor telepon.
     */
    public function show(string $phone)
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        $donations = Donation::with(['program', 'bankAccount', 'verifier'])
            ->where(function ($q) use ($phone, $cleanPhone) {
                $q->where('donor_phone', $phone)
                  ->orWhere('donor_phone', $cleanPhone);
            })
            ->latest('created_at')
            ->get();

        if ($donations->isEmpty()) {
            abort(404, 'Data riwayat donatur tidak ditemukan.');
        }

        // Informasi profil donatur dari transaksi terbaru
        $latestDonation = $donations->first();
        $firstDonation = $donations->last();

        $donorName = $latestDonation->donor_name;
        $donorAddress = $donations->firstWhere('donor_address', '!=', null)?->donor_address;
        $donorPhone = $latestDonation->donor_phone;

        // Statistik agregat
        $totalTransactions = $donations->count();
        $verifiedCount = $donations->where('status', Donation::STATUS_VERIFIED)->count();
        $pendingCount = $donations->where('status', Donation::STATUS_PENDING_VERIFICATION)->count();
        $actionNeededCount = $donations->where('status', Donation::STATUS_ACTION_NEEDED)->count();
        $totalVerifiedAmount = $donations->where('status', Donation::STATUS_VERIFIED)->sum('amount');
        $totalAllAmount = $donations->sum('amount');

        // Daftar program yang pernah disumbang
        $programsSupported = $donations->map(function ($donation) {
            return $donation->program ? $donation->program->title : 'Donasi Umum';
        })->unique()->values();

        // Variasi nama yang pernah digunakan (jika ada)
        $nameVariations = $donations->pluck('donor_name')->unique()->values();

        // Format nomor untuk link WhatsApp
        $waNumber = $donorPhone;
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $donorStats = [
            'name' => $donorName,
            'phone' => $donorPhone,
            'wa_number' => $waNumber,
            'address' => $donorAddress,
            'total_transactions' => $totalTransactions,
            'verified_count' => $verifiedCount,
            'pending_count' => $pendingCount,
            'action_needed_count' => $actionNeededCount,
            'total_verified_amount' => $totalVerifiedAmount,
            'total_all_amount' => $totalAllAmount,
            'first_donated_at' => $firstDonation->created_at,
            'last_donated_at' => $latestDonation->created_at,
            'programs_supported' => $programsSupported,
            'name_variations' => $nameVariations,
        ];

        return view('admin.donors.show', compact('donations', 'donorStats'));
    }
}
