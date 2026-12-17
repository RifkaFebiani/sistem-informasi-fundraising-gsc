<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_verified_amount' => Donation::where('status', Donation::STATUS_VERIFIED)->sum('amount'),
            'total_transactions' => Donation::count(),
            'verified_transactions' => Donation::where('status', Donation::STATUS_VERIFIED)->count(),
            'pending_verification' => Donation::where('status', Donation::STATUS_PENDING_VERIFICATION)->count(),
            'action_needed' => Donation::where('status', Donation::STATUS_ACTION_NEEDED)->count(),
            'pending_payment' => Donation::where('status', Donation::STATUS_PENDING_PAYMENT)->count(),
            'unique_donors' => Donation::where('status', Donation::STATUS_VERIFIED)
                ->distinct('donor_phone')
                ->count('donor_phone'),
            'active_programs' => Program::where('is_active', true)->count(),
            'total_articles' => Article::count(),
        ];

        // Transaksi mendesak yang butuh verifikasi
        $pendingVerifications = Donation::with(['program', 'bankAccount'])
            ->where('status', Donation::STATUS_PENDING_VERIFICATION)
            ->latest('created_at')
            ->take(5)
            ->get();

        // 8 Transaksi terbaru keseluruhan
        $recentDonations = Donation::with(['program', 'bankAccount'])
            ->latest()
            ->take(8)
            ->get();

        // Rekapitulasi program utama
        $programs = Program::where('is_active', true)
            ->withCount(['verifiedDonations'])
            ->orderBy('is_general', 'desc')
            ->latest()
            ->take(6)
            ->get();

        // Kabar penyaluran terbaru
        $recentArticles = Article::with('program')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingVerifications', 'recentDonations', 'programs', 'recentArticles'));
    }
}
