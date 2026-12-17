<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Donation;
use App\Models\Program;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class DonationController extends Controller
{
    private function getFilteredQuery(Request $request)
    {
        $status = $request->query('status');
        $fundType = $request->query('fund_type');
        $programId = $request->query('program_id');
        $search = $request->query('search');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Donation::with(['program', 'bankAccount', 'verifier'])->latest();

        if ($status && in_array($status, [
            Donation::STATUS_PENDING_PAYMENT,
            Donation::STATUS_PENDING_VERIFICATION,
            Donation::STATUS_VERIFIED,
            Donation::STATUS_ACTION_NEEDED,
            Donation::STATUS_CANCELLED,
        ])) {
            $query->where('status', $status);
        }

        if ($fundType === 'zakat') {
            $query->whereHas('program', fn ($q) => $q->where('category', Program::CATEGORY_ZAKAT));
        } elseif ($fundType === 'wakaf') {
            $query->whereHas('program', fn ($q) => $q->where('category', Program::CATEGORY_WAKAF));
        } elseif ($fundType === 'donasi') {
            $query->where(function ($q) {
                $q->whereNull('program_id')
                  ->orWhereHas('program', function ($pq) {
                      $pq->whereNull('category')
                         ->orWhereNotIn('category', [Program::CATEGORY_ZAKAT, Program::CATEGORY_WAKAF]);
                  });
            });
        }

        if ($programId) {
            $query->where('program_id', $programId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhere('donor_name', 'like', "%{$search}%")
                  ->orWhere('donor_phone', 'like', "%{$search}%");
            });
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return $query;
    }

    public function index(Request $request)
    {
        // Otomatis batalkan transaksi pending yang melewati batas 24 jam
        Donation::expireOverdueTransactions();

        $status = $request->query('status');
        $fundType = $request->query('fund_type');
        $programId = $request->query('program_id');
        $search = $request->query('search');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = $this->getFilteredQuery($request);
        $donations = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Donation::count(),
            'pending_verification' => Donation::where('status', Donation::STATUS_PENDING_VERIFICATION)->count(),
            'action_needed' => Donation::where('status', Donation::STATUS_ACTION_NEEDED)->count(),
            'verified' => Donation::where('status', Donation::STATUS_VERIFIED)->count(),
            'pending_payment' => Donation::where('status', Donation::STATUS_PENDING_PAYMENT)->count(),
            'cancelled' => Donation::where('status', Donation::STATUS_CANCELLED)->count(),
        ];

        $programs = Program::orderBy('title')->get();

        return view('admin.donations.index', compact('donations', 'counts', 'programs', 'status', 'fundType', 'programId', 'search', 'startDate', 'endDate'));
    }

    /**
     * Tampilkan formulir pencatatan donasi manual (transfer via WA / tunai).
     */
    public function create(Request $request)
    {
        $programs = Program::where('is_active', true)
            ->orderBy('is_general', 'desc')
            ->orderBy('title')
            ->get();

        $bankAccounts = BankAccount::where('is_active', true)->get();

        // Daftar donatur unik yang sudah tercatat untuk fitur auto-isi donatur lama
        $existingDonors = Donation::select(
            'donor_phone',
            DB::raw('MAX(donor_name) as donor_name'),
            DB::raw('MAX(donor_address) as donor_address'),
            DB::raw('COUNT(*) as total_donations')
        )
            ->whereNotNull('donor_phone')
            ->where('donor_phone', '!=', '')
            ->groupBy('donor_phone')
            ->orderByDesc(DB::raw('MAX(created_at)'))
            ->get();

        // Opsional: prefill jika dibuka dari halaman detail Rekap Donatur
        $prefillDonor = null;
        if ($request->filled('phone')) {
            $phoneParam = trim((string) $request->query('phone'));
            $cleanParam = preg_replace('/[^0-9]/', '', $phoneParam);

            $latestForPhone = Donation::where('donor_phone', $phoneParam)
                ->orWhere('donor_phone', $cleanParam)
                ->latest('created_at')
                ->first();

            if ($latestForPhone) {
                $prefillDonor = [
                    'donor_phone' => $latestForPhone->donor_phone,
                    'donor_name' => $latestForPhone->donor_name,
                    'donor_address' => $latestForPhone->donor_address,
                ];
            }
        }

        return view('admin.donations.create', compact('programs', 'bankAccounts', 'existingDonors', 'prefillDonor'));
    }

    /**
     * Simpan transaksi donasi manual oleh Admin / Bendahara.
     */
    public function store(Request $request)
    {
        // Bersihkan format titik/koma pada nominal jika user mengetik "100.000"
        if ($request->has('amount')) {
            $rawAmount = preg_replace('/[^0-9]/', '', (string) $request->input('amount'));
            $request->merge(['amount' => $rawAmount]);
        }

        $validated = $request->validate([
            'source' => ['required', Rule::in([Donation::SOURCE_MANUAL_WA, Donation::SOURCE_MANUAL_CASH])],
            'donor_name' => ['required', 'string', 'max:150'],
            'on_behalf_of' => ['nullable', 'string', 'max:150'],
            'donor_phone' => ['required', 'string', 'min:9', 'max:20'],
            'donor_address' => ['nullable', 'string', 'max:255'],
            'is_anonymous' => ['nullable', 'boolean'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'bank_account_id' => ['nullable', 'required_if:source,' . Donation::SOURCE_MANUAL_WA, 'exists:bank_accounts,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'donated_at' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in([Donation::STATUS_VERIFIED, Donation::STATUS_PENDING_VERIFICATION])],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
            'verification_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'source.required' => 'Kanal pencatatan donasi wajib dipilih.',
            'donor_name.required' => 'Nama donatur wajib diisi.',
            'donor_phone.required' => 'Nomor WhatsApp donatur wajib diisi agar terhubung ke Rekap Donatur.',
            'donor_phone.min' => 'Nomor WhatsApp tidak valid (minimal 9 digit).',
            'bank_account_id.required_if' => 'Rekening tujuan wajib dipilih untuk donasi Transfer Manual via WA.',
            'amount.required' => 'Nominal donasi wajib diisi.',
            'amount.min' => 'Nominal donasi minimal Rp 1.000.',
            'donated_at.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
            'proof.mimes' => 'Format bukti transfer harus JPG, PNG, atau PDF.',
            'proof.max' => 'Ukuran file bukti transfer maksimal 2MB.',
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['donor_phone']);
        $matchedUserId = User::where('phone', $cleanPhone)->value('id');

        $donatedAt = ! empty($validated['donated_at'])
            ? Carbon::parse($validated['donated_at'])->setTimeFrom(now())
            : now();

        $transactionNumber = Donation::generateTransactionNumber((int) $donatedAt->format('Y'));
        $trackingToken = Str::random(40);

        $proofPath = null;
        $proofUploadedAt = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('proofs', 'local');
            $proofUploadedAt = now();
        }

        $isVerified = $validated['status'] === Donation::STATUS_VERIFIED;
        $sourceText = $validated['source'] === Donation::SOURCE_MANUAL_CASH
            ? 'Tunai / Langsung di Kantor'
            : 'Transfer Manual via WhatsApp';

        $defaultNote = "Dicatat manual oleh " . Auth::user()->name . " ({$sourceText}).";
        $verificationNotes = ! empty($validated['verification_notes'])
            ? $validated['verification_notes']
            : $defaultNote;

        $selectedProgramModel = ! empty($validated['program_id'])
            ? Program::find($validated['program_id'])
            : null;
        $isZakatProgram = (bool) $selectedProgramModel?->isZakat();

        $donation = new Donation([
            'transaction_number' => $transactionNumber,
            'tracking_token' => $trackingToken,
            'user_id' => $matchedUserId,
            'program_id' => $validated['program_id'] ?: null,
            'bank_account_id' => $validated['source'] === Donation::SOURCE_MANUAL_CASH
                ? null
                : ($validated['bank_account_id'] ?: null),
            'donor_name' => $validated['donor_name'],
            'on_behalf_of' => ! empty($validated['on_behalf_of']) ? trim($validated['on_behalf_of']) : null,
            'is_anonymous' => $isZakatProgram ? false : $request->boolean('is_anonymous'),
            'donor_phone' => $cleanPhone,
            'donor_address' => $validated['donor_address'] ?: null,
            'amount' => (int) $validated['amount'],
            'unique_code' => 0,
            'notes' => $validated['notes'] ?: null,
            'status' => $validated['status'],
            'source' => $validated['source'],
            'proof_file' => $proofPath,
            'proof_uploaded_at' => $proofUploadedAt,
            'verified_by' => $isVerified ? Auth::id() : null,
            'verified_at' => $isVerified ? now() : null,
            'verification_notes' => $verificationNotes,
        ]);

        $donation->created_at = $donatedAt;
        $donation->save();

        if ($isVerified && $donation->program) {
            $donation->program->recalculateCollectedAmount();
        }

        return redirect()->route('admin.donations.show', $donation)
            ->with('success', "Donasi manual {$donation->transaction_number} atas nama {$donation->donor_name} berhasil dicatat dan otomatis masuk ke Rekap Donatur.");
    }

    /**
     * Ekspor data donasi terfilter ke format CSV / Microsoft Excel.
     */
    public function export(Request $request)
    {
        $query = $this->getFilteredQuery($request);
        $filename = 'rekap-donasi-gsc-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas langsung Microsoft Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Baris header kolom (gunakan pemisah titik koma agar Excel otomatis membagi ke kolom terpisah)
            fputcsv($handle, [
                'No',
                'No. Transaksi',
                'Tanggal',
                'Jam',
                'Nama Donatur',
                'Atas Nama',
                'Nomor WhatsApp',
                'Status Anonim',
                'Jenis Dana',
                'Program Donasi',
                'Sumber / Kanal',
                'Rekening Tujuan',
                'Nominal Donasi (Rp)',
                'Kode Unik',
                'Total Transfer (Rp)',
                'Status Verifikasi',
                'Diverifikasi Oleh',
                'Waktu Verifikasi',
                'Doa / Pesan Donatur',
                'Catatan Verifikasi Bendahara',
            ], ';');

            $no = 1;
            $query->chunk(200, function ($donations) use ($handle, &$no) {
                foreach ($donations as $d) {
                    fputcsv($handle, [
                        $no++,
                        $d->transaction_number,
                        $d->created_at->format('d/m/Y'),
                        $d->created_at->format('H:i') . ' WIB',
                        $d->donor_name,
                        $d->on_behalf_of ?: '-',
                        $d->donor_phone ? '="' . $d->donor_phone . '"' : '-',
                        $d->is_anonymous ? 'Ya (Anonim)' : 'Tidak',
                        $d->isZakat() ? 'Zakat (8 Asnaf)' : 'Infak / Sedekah',
                        $d->program ? $d->program->title : 'Donasi Umum GSC',
                        $d->source_label,
                        $d->source === Donation::SOURCE_MANUAL_CASH
                            ? 'Tunai / Kantor'
                            : ($d->bankAccount ? $d->bankAccount->bank_name . ' (' . $d->bankAccount->account_number . ')' : '-'),
                        $d->amount,
                        $d->unique_code ?? 0,
                        $d->amount + ($d->unique_code ?? 0),
                        $d->status_label,
                        $d->verifier ? $d->verifier->name : '-',
                        $d->verified_at ? $d->verified_at->format('d/m/Y H:i') . ' WIB' : '-',
                        $d->notes ?? '-',
                        $d->verification_notes ?? '-',
                    ], ';');
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Tampilan cetak / simpan PDF formal laporan pertanggungjawaban donasi.
     */
    public function report(Request $request)
    {
        $query = $this->getFilteredQuery($request);
        $donations = $query->get();

        $status = $request->query('status');
        $fundType = $request->query('fund_type');
        $programId = $request->query('program_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $selectedProgram = $programId ? Program::find($programId) : null;

        $totalAmount = $donations->sum('amount');
        $verifiedAmount = $donations->where('status', Donation::STATUS_VERIFIED)->sum('amount');
        $verifiedCount = $donations->where('status', Donation::STATUS_VERIFIED)->count();

        return view('admin.donations.report', compact(
            'donations',
            'status',
            'fundType',
            'selectedProgram',
            'startDate',
            'endDate',
            'totalAmount',
            'verifiedAmount',
            'verifiedCount'
        ));
    }

    public function show(Donation $donation)
    {
        $donation->load(['program', 'bankAccount', 'verifier']);
        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('admin.donations.show', compact('donation', 'bankAccounts'));
    }

    public function verify(Request $request, Donation $donation)
    {
        $request->validate([
            'verification_notes' => ['nullable', 'string', 'max:500'],
            'bank_account_id' => ['nullable', 'exists:bank_accounts,id'],
        ]);

        $updateData = [
            'status' => Donation::STATUS_VERIFIED,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'verification_notes' => $request->input('verification_notes') ?: 'Dana terverifikasi masuk pada mutasi rekening resmi GSC.',
        ];

        if ($request->filled('bank_account_id')) {
            $updateData['bank_account_id'] = $request->input('bank_account_id');
        }

        $donation->update($updateData);

        if ($donation->program) {
            $donation->program->recalculateCollectedAmount();
        }

        return redirect()->back()->with('success', "Transaksi {$donation->transaction_number} berhasil diverifikasi.");
    }

    /**
     * Kirim pesan kuitansi resmi ke WhatsApp donatur via Fonnte secara manual on-demand
     */
    public function sendWaReceipt(Donation $donation)
    {
        if ($donation->status !== Donation::STATUS_VERIFIED) {
            return redirect()->back()->with('error', 'Kuitansi hanya dapat dikirim untuk transaksi yang telah berstatus Terverifikasi.');
        }

        if ($donation->isWaReceiptSent()) {
            return redirect()->back()->with('error', 'Kuitansi telah berhasil dikirim sebelumnya.');
        }

        if (empty($donation->donor_phone)) {
            return redirect()->back()->with('error', 'Nomor WhatsApp donatur tidak ditemukan pada transaksi ini.');
        }

        $sent = \App\Services\FonnteService::sendDonationVerified($donation);

        if ($sent) {
            $donation->update(['wa_receipt_sent_at' => now()]);
            // Tidak menampilkan banner success di atas, status berhasil langsung tampil di tombol
            return redirect()->back();
        }

        return redirect()->back()->with('error', 'Gagal mengirim pesan via Fonnte. Silakan periksa status koneksi perangkat di dashboard Fonnte.');
    }

    /**
     * Kirim pesan konfirmasi tindak lanjut ke WhatsApp donatur via Fonnte secara on-demand
     */
    public function sendWaAction(Donation $donation)
    {
        if ($donation->status !== Donation::STATUS_ACTION_NEEDED) {
            return redirect()->back()->with('error', 'Pesan tindak lanjut hanya dapat dikirim untuk transaksi yang berstatus Perlu Tindak Lanjut.');
        }

        if ($donation->isWaActionSent()) {
            return redirect()->back()->with('error', 'Pesan tindak lanjut telah berhasil dikirim sebelumnya.');
        }

        if (empty($donation->donor_phone)) {
            return redirect()->back()->with('error', 'Nomor WhatsApp donatur tidak ditemukan pada transaksi ini.');
        }

        $sent = \App\Services\FonnteService::sendDonationActionNeeded($donation);

        if ($sent) {
            $donation->update(['wa_action_sent_at' => now()]);
            // Status pengiriman langsung tampil di tombol (tanpa banner atas)
            return redirect()->back();
        }

        return redirect()->back()->with('error', 'Gagal mengirim pesan via Fonnte. Silakan periksa status koneksi perangkat di dashboard Fonnte.');
    }

    public function actionNeeded(Request $request, Donation $donation)
    {
        $request->validate([
            'verification_notes' => ['required', 'string', 'max:500'],
        ], [
            'verification_notes.required' => 'Catatan alasan tindak lanjut wajib diisi untuk dokumentasi bendahara.',
        ]);

        $donation->update([
            'status' => Donation::STATUS_ACTION_NEEDED,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'verification_notes' => $request->input('verification_notes'),
            'wa_action_sent_at' => null,
        ]);

        if ($donation->program) {
            $donation->program->recalculateCollectedAmount();
        }

        return redirect()->back()->with('warning', "Status transaksi {$donation->transaction_number} diubah menjadi 'Perlu Tindak Lanjut'.");
    }

    public function cancel(Request $request, Donation $donation)
    {
        $request->validate([
            'cancellation_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $donation->update([
            'status' => Donation::STATUS_CANCELLED,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'verification_notes' => $request->input('cancellation_notes') ?: 'Dibatalkan oleh pengelola.',
        ]);

        if ($donation->program) {
            $donation->program->recalculateCollectedAmount();
        }

        return redirect()->back()->with('info', "Transaksi {$donation->transaction_number} telah dibatalkan.");
    }

    /**
     * Tampilkan file bukti transfer secara privat dan aman hanya untuk bendahara/admin.
     */
    public function viewProof(Donation $donation)
    {
        if (!$donation->proof_file) {
            abort(Response::HTTP_NOT_FOUND, 'Bukti transfer belum diunggah.');
        }

        // Cek path privat di storage/app/private atau storage/app
        $relativePath = $donation->proof_file;
        $disk = Storage::disk('local');

        if (!$disk->exists($relativePath)) {
            abort(Response::HTTP_NOT_FOUND, 'File bukti transfer tidak ditemukan di penyimpanan server.');
        }

        $fullPath = $disk->path($relativePath);
        $mimeType = $disk->mimeType($relativePath) ?? 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="bukti-' . str_replace('/', '-', $donation->transaction_number) . '.' . pathinfo($fullPath, PATHINFO_EXTENSION) . '"',
        ]);
    }

    /**
     * Hapus permanen data donasi beserta file bukti transfer jika ada.
     */
    public function destroy(Donation $donation)
    {
        $trxNumber = $donation->transaction_number;
        $donorName = $donation->donor_name;
        $program = $donation->program;

        // Hapus file bukti transfer jika tersimpan di disk lokal
        if ($donation->proof_file && Storage::disk('local')->exists($donation->proof_file)) {
            Storage::disk('local')->delete($donation->proof_file);
        }

        $donation->delete();

        // Hitung ulang perolehan dana jika transaksi terkait program
        if ($program) {
            $program->recalculateCollectedAmount();
        }

        return redirect()->route('admin.donations.index')
            ->with('success', "Data donasi #{$trxNumber} ({$donorName}) berhasil dihapus.");
    }
}

