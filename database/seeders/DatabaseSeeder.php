<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengelola Awal & Sampel Donatur
        User::firstOrCreate(
            ['email' => 'admin@gsc.org'],
            [
                'name' => 'Administrator GSC',
                'phone' => '081122334455',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'bendahara@gsc.org'],
            [
                'name' => 'Bendahara GSC',
                'phone' => '082233445566',
                'password' => Hash::make('bendahara12345'),
                'role' => 'treasurer',
            ]
        );

        User::firstOrCreate(
            ['email' => 'donatur@gmail.com'],
            [
                'name' => 'Muhammad Yusuf',
                'phone' => '081234567890',
                'password' => Hash::make('donatur12345'),
                'role' => 'donor',
            ]
        );

        // 2. Rekening Resmi GSC
        BankAccount::firstOrCreate(
            ['account_number' => '7112233445'],
            [
                'bank_name' => 'Bank Syariah Indonesia (BSI)',
                'account_name' => 'Gerak Sedekah Cilacap',
                'branch' => 'KC Cilacap',
                'instructions' => 'Gunakan ATM/BSI Mobile/Internet Banking untuk transfer sesama BSI atau transfer antar bank.',
                'is_active' => true,
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '5012345678'],
            [
                'bank_name' => 'Bank Jateng Syariah',
                'account_name' => 'Gerak Sedekah Cilacap',
                'branch' => 'Cilacap',
                'instructions' => 'Transfer manual melalui ATM Bersama / Prima / Mobile Banking.',
                'is_active' => true,
            ]
        );

        // 3. Program Donasi
        // Program Khusus: Donasi Umum
        Program::firstOrCreate(
            ['slug' => 'donasi-umum'],
            [
                'title' => 'Donasi Umum Gerak Sedekah Cilacap',
                'category' => 'Sedekah',
                'short_description' => 'Sedekah umum yang disalurkan secara fleksibel ke program-program paling mendesak di Gerak Sedekah Cilacap.',
                'description' => 'Program Donasi Umum GSC ditujukan bagi donatur yang ingin memberikan kontribusi fleksibel. Seluruh dana yang terkumpul akan dialokasikan oleh pengurus dan bendahara GSC ke berbagai program kemanusiaan, dakwah, pendidikan, dan kesehatan sesuai urgensi kebutuhan masyarakat Cilacap.',
                'target_amount' => null, // Tanpa batas target
                'collected_amount' => 0,
                'is_general' => true,
                'is_active' => true,
            ]
        );

        // Program Tematik 1
        Program::firstOrCreate(
            ['slug' => 'sedekah-beras-santri'],
            [
                'title' => 'Sedekah Beras Santri Penghafal Al-Qur\'an',
                'category' => 'Pendidikan',
                'short_description' => 'Penyediaan pasokan beras bergizi untuk santri yatim dan dhuafa penghafal Al-Qur\'an di Cilacap.',
                'description' => 'Program sedekah beras untuk memastikan ratusan santri yatim dan dhuafa di pondok pesantren binaan GSC mendapatkan asupan pangan yang layak setiap bulannya demi kelancaran menuntut ilmu dan menghafal Al-Qur\'an.',
                'target_amount' => 25000000,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );

        // Program Tematik 2
        Program::firstOrCreate(
            ['slug' => 'operasional-ambulans-gratis'],
            [
                'title' => 'Dukungan Operasional Ambulans Gratis Dhuafa',
                'category' => 'Kesehatan',
                'short_description' => 'Dukungan bahan bakar, perawatan armada, dan operasional layanan antar jemput pasien dhuafa.',
                'description' => 'Armada ambulans GSC melayani warga Cilacap yang membutuhkan rujukan darurat ke rumah sakit secara gratis 24 jam. Donasi ini digunakan khusus untuk biaya operasional bahan bakar, servis kendaraan, dan kelengkapan medis ambulans.',
                'target_amount' => 30000000,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );

        // Program Tematik 3
        Program::firstOrCreate(
            ['slug' => 'bantuan-biaya-pengobatan-dhuafa'],
            [
                'title' => 'Bantuan Biaya Pengobatan & Nutrisi Warga Pra-Sejahtera',
                'category' => 'Kesehatan',
                'short_description' => 'Bantuan pembelian obat, alat bantu, dan suplemen bagi warga dhuafa yang sakit kronis.',
                'description' => 'Membantu saudara-saudara kita di Cilacap yang tengah berjuang melawan penyakit berat namun terkendala biaya pengobatan di luar jaminan atau biaya pendampingan rumah sakit.',
                'target_amount' => 20000000,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );

        // 4. Layanan Zakat (Zakat Maal & Zakat Fitrah)
        $this->call(ZakatProgramSeeder::class);
    }
}
