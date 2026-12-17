<?php

namespace App\Services;

use App\Models\Article;
use App\Models\BankAccount;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Kirim pesan teks WhatsApp melalui Fonnte API
     */
    public static function sendMessage(string $targetPhone, string $message): bool
    {
        $token = config('services.fonnte.token');
        $url = config('services.fonnte.url', 'https://api.fonnte.com/send');

        if (empty($token)) {
            Log::info('Fonnte: Token belum diatur di .env (FONNTE_TOKEN). Pesan WA dilewati.');
            return false;
        }

        // Standarisasi nomor telepon (08xx -> 628xx atau hilangkan karakter non-digit)
        $cleanPhone = preg_replace('/[^0-9]/', '', $targetPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(10)->post($url, [
                'target' => $cleanPhone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info("Fonnte: Pesan WA berhasil dikirim ke {$cleanPhone}");
                return true;
            }

            Log::warning("Fonnte: Gagal mengirim pesan ke {$cleanPhone}. Respon: " . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error("Fonnte: Terjadi kesalahan koneksi saat kirim WA: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim pesan instruksi transfer donasi ke WhatsApp Donatur
     */
    public static function sendDonationInstruction(Donation $donation): bool
    {
        $donorName = $donation->donor_name ?: 'Sahabat Kebaikan';
        $programTitle = $donation->program ? $donation->program->title : 'Donasi Umum GSC';
        $nominal = number_format($donation->total_amount, 0, ',', '.');
        $trxNumber = $donation->transaction_number;
        $instructionUrl = route('donation.instruction', [
            'transaction_number' => $donation->transaction_number,
            'token' => $donation->tracking_token,
        ]);

        // Ambil daftar rekening resmi aktif secara dinamis dari database (tanpa backtick agar tidak muncul kotak abu-abu di WA)
        $activeBanks = BankAccount::where('is_active', true)->get();
        $bankLines = '';
        if ($activeBanks->isNotEmpty()) {
            foreach ($activeBanks as $bank) {
                $bankLines .= "• {$bank->bank_name}: *{$bank->account_number}*\n";
            }
            $accountHolder = $activeBanks->first()->account_name ?: 'Yayasan Gerak Sedekah Cilacap';
            $bankLines .= "a.n. *{$accountHolder}*";
        } else {
            $bankLines = "• Silakan lihat pilihan rekening resmi pada tautan instruksi di bawah.";
        }

        $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\n"
            . "Terima kasih *{$donorName}*, niat baik Anda telah tercatat di sistem Gerak Sedekah Cilacap (GSC).\n\n"
            . "📋 *Rincian Donasi:*\n"
            . "• No. Transaksi: `{$trxNumber}`\n"
            . "• Program: *{$programTitle}*\n"
            . "• Total Transfer: *Rp {$nominal}*\n"
            . "_(Mohon transfer tepat hingga 3 digit terakhir untuk memudahkan verifikasi mutasi)_\n\n"
            . "💳 *Pilihan Rekening Resmi GSC:*\n"
            . "{$bankLines}\n\n"
            . "🔗 *Instruksi Lengkap & Status:*\n{$instructionUrl}\n\n"
            . "Semoga Allah membalas kebaikan Anda dengan keberkahan yang berlipat ganda. Aamiin ya Rabbal 'Alamin.\n\n"
            . "— *Admin Gerak Sedekah Cilacap (GSC)*";

        return self::sendMessage($donation->donor_phone, $message);
    }

    /**
     * Kirim pesan konfirmasi donasi berhasil diverifikasi ke WhatsApp Donatur
     */
    public static function sendDonationVerified(Donation $donation): bool
    {
        $donorName = $donation->donor_name ?: 'Sahabat Kebaikan';
        $programTitle = $donation->program ? $donation->program->title : 'Donasi Umum GSC';
        $nominalPokok = number_format($donation->amount, 0, ',', '.');
        $nominalTotal = number_format($donation->total_amount, 0, ',', '.');
        $trxNumber = $donation->transaction_number;
        $receiptUrl = route('donation.receipt', [
            'transaction_number' => $donation->transaction_number,
            'token' => $donation->tracking_token,
        ]);

        $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\n"
            . "Alhamdulillah, donasi Anda untuk program *{$programTitle}* sebesar *Rp {$nominalPokok}* (No. Transaksi: {$trxNumber}) telah kami verifikasi masuk ke rekening resmi Gerak Sedekah Cilacap (GSC).\n\n"
            . "📋 *Bukti Penerimaan Donasi:*\n"
            . "• No. Transaksi: `{$trxNumber}`\n"
            . "• Donatur: *{$donorName}*\n"
            . "• Program: *{$programTitle}*\n"
            . "• Nominal Sah Masuk: *Rp {$nominalTotal}*\n"
            . "• Status: *LUNAS / TERVERIFIKASI*\n\n"
            . "📄 *Unduh Kuitansi Resmi PDF:*\n{$receiptUrl}\n\n"
            . "Jazakumullahu khairan katsiran atas amanah sedekah yang telah diberikan. Ajarakallahu fima a'thaita, wa baraka laka fima abqaita, wa ja'alahu laka thahuran. Semoga Allah membalas dengan pahala berlipat atas apa yang engkau berikan, memberkahi harta yang masih tersisa, menjadikannya penyuci dosa, serta melimpahkan kesehatan dan keberkahan bagi Anda sekeluarga. Aamiin.\n\n"
            . "— *Pengurus & Relawan Gerak Sedekah Cilacap (GSC)*";

        return self::sendMessage($donation->donor_phone, $message);
    }

    /**
     * Kirim pesan konfirmasi tindak lanjut ke WhatsApp Donatur
     */
    public static function sendDonationActionNeeded(Donation $donation): bool
    {
        $donorName = $donation->donor_name ?: 'Sahabat Kebaikan';
        $programTitle = $donation->program ? $donation->program->title : 'Donasi Umum GSC';
        $nominalTotal = number_format($donation->total_amount, 0, ',', '.');
        $trxNumber = $donation->transaction_number;
        $notes = $donation->verification_notes ?: 'Perlu konfirmasi pencocokan mutasi rekening bank.';
        $instructionUrl = route('donation.instruction', [
            'transaction_number' => $donation->transaction_number,
            'token' => $donation->tracking_token,
        ]);

        $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak {$donorName},\n\n"
            . "Kami dari pengurus Gerak Sedekah Cilacap (GSC) ingin mengonfirmasi transaksi donasi Anda:\n\n"
            . "📋 *Rincian Donasi:*\n"
            . "• No. Transaksi: `{$trxNumber}`\n"
            . "• Program: *{$programTitle}*\n"
            . "• Total Transfer: *Rp {$nominalTotal}*\n\n"
            . "Saat ini transaksi tersebut memerlukan tindak lanjut/konfirmasi dengan catatan bendahara:\n"
            . "*\"{$notes}\"*\n\n"
            . "Mohon berkenan membalas pesan WhatsApp ini (bisa disertai info/bukti transfer jika sudah transfer) agar donasi dapat segera kami verifikasi.\n\n"
            . "🔗 *Rincian Transaksi:*\n"
            . "{$instructionUrl}\n\n"
            . "Jazakumullah khairan katsiran.";

        return self::sendMessage($donation->donor_phone, $message);
    }

    /**
     * Kirim notifikasi kabar penyaluran donasi ke WhatsApp Donatur (dipanggil lewat antrean global)
     */
    public static function sendDistributionUpdate(Article $article, string $donorPhone, string $donorName = 'Sahabat Kebaikan'): bool
    {
        $displayName = trim($donorName) !== '' ? trim($donorName) : 'Sahabat Kebaikan';
        $programTitle = $article->program ? $article->program->title : 'Program Kebaikan GSC';
        $publishedDate = $article->published_at
            ? $article->published_at->translatedFormat('d F Y')
            : now()->translatedFormat('d F Y');
        $excerpt = trim((string) ($article->excerpt ?: strip_tags((string) $article->content)));
        if (mb_strlen($excerpt) > 180) {
            $excerpt = mb_substr($excerpt, 0, 177) . '...';
        }
        $articleUrl = route('news.show', $article->slug);

        $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh Kak {$displayName},\n\n"
            . "Alhamdulillah, amanah kebaikan yang Anda titipkan melalui program *{$programTitle}* telah kami salurkan kepada para penerima manfaat.\n\n"
            . "📋 *Kabar Penyaluran Terbaru:*\n"
            . "• Judul: *{$article->title}*\n"
            . "• Program: *{$programTitle}*\n"
            . "• Lokasi: {$article->location}\n"
            . "• Tanggal: {$publishedDate}\n\n"
            . "\"{$excerpt}\"\n\n"
            . "🔗 *Lihat Dokumentasi & Cerita Lengkap:*\n"
            . "{$articleUrl}\n\n"
            . "Jazakumullahu khairan katsiran atas amanah sedekah yang telah diberikan. Semoga Allah membalas dengan pahala berlipat serta melimpahkan kesehatan dan keberkahan bagi Anda sekeluarga. Aamiin.\n\n"
            . "— *Pengurus & Relawan Gerak Sedekah Cilacap (GSC)*";

        return self::sendMessage($donorPhone, $message);
    }
}
