<?php

namespace App\Console\Commands;

use App\Models\Donation;
use Illuminate\Console\Command;

class ExpirePendingDonations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'donations:expire {--hours=24 : Batas jam kedaluwarsa transaksi pending}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membatalkan otomatis transaksi donasi pending yang telah melewati batas waktu pembayaran 24 jam';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours = (int) $this->option('hours');

        $this->info("Memeriksa transaksi donasi yang belum dibayar lebih dari {$hours} jam...");

        $count = Donation::expireOverdueTransactions($hours);

        if ($count > 0) {
            $this->info("Alhamdulillah! Berhasil membatalkan {$count} transaksi kedaluwarsa.");
        } else {
            $this->line("Tidak ada transaksi kedaluwarsa yang perlu dibatalkan.");
        }

        return Command::SUCCESS;
    }
}

