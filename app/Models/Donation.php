<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_ACTION_NEEDED = 'action_needed';
    public const STATUS_CANCELLED = 'cancelled';

    public const SOURCE_WEBSITE = 'website';
    public const SOURCE_MANUAL_WA = 'manual_wa';
    public const SOURCE_MANUAL_CASH = 'manual_cash';

    protected $fillable = [
        'transaction_number',
        'tracking_token',
        'user_id',
        'program_id',
        'bank_account_id',
        'donor_name',
        'on_behalf_of',
        'is_anonymous',
        'donor_phone',
        'donor_address',
        'amount',
        'unique_code',
        'notes',
        'status',
        'source',
        'proof_file',
        'proof_uploaded_at',
        'verified_by',
        'verified_at',
        'verification_notes',
        'wa_receipt_sent_at',
        'wa_action_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'unique_code' => 'integer',
            'is_anonymous' => 'boolean',
            'proof_uploaded_at' => 'datetime',
            'verified_at' => 'datetime',
            'wa_receipt_sent_at' => 'datetime',
            'wa_action_sent_at' => 'datetime',
        ];
    }

    /**
     * Total nominal yang harus ditransfer donatur (Nominal Pokok + Kode Unik).
     */
    public function getTotalAmountAttribute(): int
    {
        return (int) $this->amount + (int) ($this->unique_code ?? 0);
    }

    /**
     * Generate kode unik / biaya layanan 3 digit acak (101 - 500) yang tidak bentrok
     * dengan transaksi pending dalam 24 jam terakhir.
     */
    public static function generateUniqueCode(?int $bankAccountId = null): int
    {
        $query = self::whereIn('status', [self::STATUS_PENDING_PAYMENT, self::STATUS_PENDING_VERIFICATION])
            ->where('created_at', '>=', now()->subHours(24));

        if ($bankAccountId) {
            $query->where('bank_account_id', $bankAccountId);
        }

        $usedCodes = $query->pluck('unique_code')->filter()->toArray();

        for ($i = 0; $i < 50; $i++) {
            $code = rand(101, 500);
            if (!in_array($code, $usedCodes)) {
                return $code;
            }
        }

        return rand(101, 500);
    }

    /**
     * Batalkan otomatis seluruh transaksi pending yang telah melewati batas waktu (default: 24 jam).
     *
     * @param int $hours Batas toleransi dalam jam (default: 24)
     * @return int Jumlah transaksi yang berhasil dibatalkan
     */
    public static function expireOverdueTransactions(int $hours = 24): int
    {
        $expiryThreshold = now()->subHours($hours);

        $overdueDonations = self::where(function ($query) {
                $query->where('status', self::STATUS_PENDING_PAYMENT)
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status', self::STATUS_PENDING_VERIFICATION)
                            ->whereNull('proof_file');
                    });
            })
            ->where('created_at', '<', $expiryThreshold)
            ->get();

        $count = 0;
        foreach ($overdueDonations as $donation) {
            $donation->markAsExpired($hours);
            $count++;
        }

        return $count;
    }

    /**
     * Periksa apakah transaksi ini sudah kedaluwarsa (melewati 24 jam dan masih menunggu konfirmasi/pembayaran).
     * Jika ya, batalkan seketika itu juga.
     */
    public function checkAndExpire(int $hours = 24): bool
    {
        $isExpirable = $this->status === self::STATUS_PENDING_PAYMENT
            || ($this->status === self::STATUS_PENDING_VERIFICATION && empty($this->proof_file));

        if ($isExpirable && $this->created_at < now()->subHours($hours)) {
            $this->markAsExpired($hours);

            return true;
        }

        return false;
    }

    private function markAsExpired(int $hours): void
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
            'verification_notes' => 'Dibatalkan otomatis oleh sistem karena melewati batas waktu pembayaran ' . $hours . ' jam.',
        ]);

        if ($this->program) {
            $this->program->recalculateCollectedAmount();
        }
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getPublicDonorNameAttribute(): string
    {
        if ($this->is_anonymous) {
            return 'Hamba Allah';
        }

        return $this->donor_name ?: 'Hamba Allah';
    }

    public function getMaskedPhoneAttribute(): string
    {
        $phone = (string) $this->donor_phone;
        if (strlen($phone) < 7) {
            return '****';
        }

        return substr($phone, 0, 4) . '****' . substr($phone, -3);
    }

    /**
     * Generate nomor transaksi kumulatif format GSC/YYYY/XXXXXX.
     */
    public static function generateTransactionNumber(?int $year = null): string
    {
        $targetYear = $year ?: (int) date('Y');
        $prefix = "GSC/{$targetYear}/";

        $lastDonation = self::where('transaction_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextSequence = 1;
        if ($lastDonation && preg_match('/GSC\/\d{4}\/(\d+)/', $lastDonation->transaction_number, $matches)) {
            $nextSequence = (int) $matches[1] + 1;
        } else {
            $nextSequence = self::whereYear('created_at', $targetYear)->count() + 1;
        }

        $transactionNumber = $prefix . str_pad((string) $nextSequence, 6, '0', STR_PAD_LEFT);

        while (self::where('transaction_number', $transactionNumber)->exists()) {
            $nextSequence++;
            $transactionNumber = $prefix . str_pad((string) $nextSequence, 6, '0', STR_PAD_LEFT);
        }

        return $transactionNumber;
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isWaReceiptSent(): bool
    {
        return ! is_null($this->wa_receipt_sent_at);
    }

    public function isWaActionSent(): bool
    {
        return ! is_null($this->wa_action_sent_at);
    }

    public function isZakat(): bool
    {
        return (bool) $this->program?->isZakat();
    }

    public function isManual(): bool
    {
        return in_array($this->source, [self::SOURCE_MANUAL_WA, self::SOURCE_MANUAL_CASH], true);
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            self::SOURCE_MANUAL_WA => 'Manual (Transfer WA)',
            self::SOURCE_MANUAL_CASH => 'Manual (Tunai / Kantor)',
            default => 'Website',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_PENDING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_ACTION_NEEDED => 'Perlu Tindak Lanjut',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => 'Tidak Diketahui',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'bg-slate-100 text-slate-700 border-slate-300',
            self::STATUS_PENDING_VERIFICATION => 'bg-amber-100 text-amber-800 border-amber-300',
            self::STATUS_VERIFIED => 'bg-[#ddf0f3] text-[#095e70] border-[#bfe2e8]',
            self::STATUS_ACTION_NEEDED => 'bg-rose-100 text-rose-800 border-rose-300',
            self::STATUS_CANCELLED => 'bg-slate-100 text-slate-700 border-slate-300',
            default => 'bg-slate-100 text-slate-700 border-slate-300',
        };
    }
}
