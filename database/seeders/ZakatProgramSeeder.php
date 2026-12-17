<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ZakatProgramSeeder extends Seeder
{
    /**
     * Seed dua layanan zakat utama GSC: Zakat Maal dan Zakat Fitrah.
     */
    public function run(): void
    {
        Program::firstOrCreate(
            ['slug' => 'zakat-penghasilan'],
            [
                'title' => 'Zakat Penghasilan',
                'category' => Program::CATEGORY_ZAKAT,
                'short_description' => 'Zakat yang wajib dikeluarkan atas pendapatan gaji rutin atau penghasilan profesi halal yang telah mencapai nisab untuk membersihkan harta.',
                'description' => "Zakat Penghasilan (Zakat Profesi) adalah zakat yang dikeluarkan dari penghasilan rutin bulanan atau pendapatan profesi lainnya yang telah mencapai nisab (senilai 85 gram emas per tahun atau 1/12 per bulan) dengan kadar zakat 2,5%.\n\nSeluruh dana Zakat Penghasilan yang dihimpun melalui Yayasan Gerak Sedekah Cilacap (GSC) disalurkan secara amanah khusus kepada 8 Asnaf mustahik di Cilacap dan sekitarnya.",
                'target_amount' => null,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );

        Program::firstOrCreate(
            ['slug' => 'zakat-maal'],
            [
                'title' => 'Zakat Maal',
                'category' => Program::CATEGORY_ZAKAT,
                'short_description' => 'Zakat harta atas kepemilikan penghasilan/profesi, tabungan, emas, perniagaan, dan aset lainnya yang telah memenuhi nisab untuk disalurkan kepada 8 Asnaf mustahik.',
                'description' => "Zakat Maal (Zakat Harta) meliputi zakat penghasilan/profesi, uang tabungan, emas & perak, hasil perniagaan, serta aset simpanan lainnya yang telah mencapai batas nisab (setara 85 gram emas) dengan kadar umumnya sebesar 2,5%.\n\nSeluruh dana Zakat Maal yang dihimpun melalui Yayasan Gerak Sedekah Cilacap (GSC) dicatat terpisah dari dana sedekah/infak umum dan disalurkan secara amanah khusus kepada 8 golongan penerima zakat (Asnaf) di wilayah Cilacap dan sekitarnya.",
                'target_amount' => null,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );

        Program::firstOrCreate(
            ['slug' => 'zakat-fitrah'],
            [
                'title' => 'Zakat Fitrah',
                'category' => Program::CATEGORY_ZAKAT,
                'short_description' => 'Zakat jiwa yang wajib ditunaikan setiap muslim pada bulan Ramadhan menjelang Hari Raya Idul Fitri untuk menyucikan diri dan membahagiakan fakir miskin.',
                'description' => "Zakat Fitrah adalah zakat jiwa yang wajib ditunaikan oleh setiap muslim (untuk diri sendiri maupun tanggungan keluarga) pada bulan Ramadhan hingga sebelum pelaksanaan Shalat Idul Fitri, setara dengan 2,5 kg atau 3,5 liter beras makanan pokok (atau nilai rupiahnya).\n\nDana Zakat Fitrah yang diterima Yayasan Gerak Sedekah Cilacap (GSC) dicatat secara terpisah dan disalurkan tepat waktu kepada fakir miskin dan kaum dhuafa agar mereka dapat merasakan kebahagiaan di Hari Raya Idul Fitri.",
                'target_amount' => null,
                'collected_amount' => 0,
                'is_general' => false,
                'is_active' => true,
            ]
        );
    }
}
