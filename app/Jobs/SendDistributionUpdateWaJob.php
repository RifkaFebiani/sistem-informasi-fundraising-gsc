<?php

namespace App\Jobs;

use App\Models\Article;
use App\Services\FonnteService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendDistributionUpdateWaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Nama 1 jalur antrean global untuk seluruh notifikasi kabar penyaluran WA.
     */
    public const QUEUE_NAME = 'wa-broadcast';

    /**
     * Batas aman harian pesan kabar penyaluran dari 1 nomor WA Admin (anti-spam/anti-banned).
     */
    public const MAX_DAILY_LIMIT = 150;

    /**
     * Jeda otomatis antar pesan (detik) agar pengiriman terlihat natural di mata WhatsApp.
     */
    public const MIN_DELAY_SECONDS = 15;
    public const MAX_DELAY_SECONDS = 25;

    /**
     * Maksimal percobaan ulang bila koneksi Fonnte sempat terputus.
     */
    public int $tries = 2;

    /**
     * Waktu tunggu sebelum mencoba ulang (detik).
     */
    public int $backoff = 60;

    public function __construct(
        public int $articleId,
        public string $donorPhone,
        public string $donorName
    ) {
        $this->onQueue(self::QUEUE_NAME);
    }

    /**
     * Masukkan sekumpulan donatur ke 1 jalur antrean global (wa-broadcast)
     * dengan jeda otomatis 15–25 detik antar pesan dan batas aman harian 150 pesan/hari.
     *
     * @param  Collection<int, array{phone: string, name: string}>  $recipients
     * @return array{queued: int, first_at: Carbon|null, last_at: Carbon|null}
     */
    public static function dispatchBatch(Article $article, Collection $recipients): array
    {
        if ($recipients->isEmpty()) {
            return ['queued' => 0, 'first_at' => null, 'last_at' => null];
        }

        // Ambil slot waktu terakhir yang sudah terpakai di jalur antrean global wa-broadcast
        $latestTimestamp = DB::table('jobs')
            ->where('queue', self::QUEUE_NAME)
            ->max('available_at');

        $cursor = $latestTimestamp && (int) $latestTimestamp > now()->timestamp
            ? Carbon::createFromTimestamp((int) $latestTimestamp)
            : now();

        // Hitung jumlah pesan yang sudah terjadwal per tanggal pada antrean global
        $dailyScheduledCounts = [];
        $getDayCount = function (Carbon $date) use (&$dailyScheduledCounts): int {
            $key = $date->format('Y-m-d');
            if (! array_key_exists($key, $dailyScheduledCounts)) {
                $startTs = $date->copy()->startOfDay()->timestamp;
                $endTs = $date->copy()->endOfDay()->timestamp;

                $queuedOnDay = DB::table('jobs')
                    ->where('queue', self::QUEUE_NAME)
                    ->whereBetween('available_at', [$startTs, $endTs])
                    ->count();

                // Jika hari ini, ikut hitung pesan yang sudah terkirim hari ini
                $sentToday = $key === now()->format('Y-m-d')
                    ? (int) Article::whereDate('wa_notified_at', $key)->sum('wa_sent_count')
                    : 0;

                $dailyScheduledCounts[$key] = $queuedOnDay + $sentToday;
            }

            return $dailyScheduledCounts[$key];
        };

        $firstAt = null;
        $lastAt = null;
        $queued = 0;

        foreach ($recipients as $index => $recipient) {
            // Tambah jeda acak 15–25 detik per pesan (pesan pertama pada antrean kosong cukup jeda 5 detik)
            $delaySeconds = ($index === 0 && ! $latestTimestamp)
                ? 5
                : random_int(self::MIN_DELAY_SECONDS, self::MAX_DELAY_SECONDS);

            $cursor = $cursor->copy()->addSeconds($delaySeconds);

            // Jika kuota aman harian (150 pesan/hari) penuh, lanjutkan otomatis ke jam 08:00 WIB hari berikutnya
            while ($getDayCount($cursor) >= self::MAX_DAILY_LIMIT) {
                $cursor = $cursor->copy()->addDay()->setTime(8, 0, 0);
            }

            $dayKey = $cursor->format('Y-m-d');
            $dailyScheduledCounts[$dayKey] = $getDayCount($cursor) + 1;

            self::dispatch($article->id, $recipient['phone'], $recipient['name'])
                ->onQueue(self::QUEUE_NAME)
                ->delay($cursor);

            if ($firstAt === null) {
                $firstAt = $cursor->copy();
            }
            $lastAt = $cursor->copy();
            $queued++;
        }

        return [
            'queued' => $queued,
            'first_at' => $firstAt,
            'last_at' => $lastAt,
        ];
    }

    public function handle(): void
    {
        $article = Article::with('program')->find($this->articleId);

        if (! $article || ! $article->is_published) {
            Log::info("WA Broadcast dilewati: Artikel #{$this->articleId} tidak ditemukan atau tidak tayang.");
            return;
        }

        $sent = FonnteService::sendDistributionUpdate($article, $this->donorPhone, $this->donorName);

        if ($sent) {
            Article::where('id', $article->id)->increment('wa_sent_count');
        } else {
            throw new \RuntimeException("Gagal mengirim kabar penyaluran #{$article->id} ke {$this->donorPhone} via Fonnte.");
        }
    }
}
