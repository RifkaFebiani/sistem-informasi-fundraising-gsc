<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $berasProgram = Program::where('slug', 'sedekah-beras-santri')->first();
        $ambulansProgram = Program::where('slug', 'operasional-ambulans-gratis')->first();
        $pengobatanProgram = Program::where('slug', 'bantuan-biaya-pengobatan-dhuafa')->first();

        $articles = [
            [
                'title' => 'Beras Santri Tersalurkan: 50 Karung Beras Berkualitas Tiba di Pesantren Tahfidz Cilacap',
                'slug' => 'beras-santri-tersalurkan-50-karung-beras-tiba-di-pesantren-tahfidz-cilacap',
                'category' => 'Kisah Kasih',
                'program_id' => $berasProgram?->id,
                'thumbnail' => 'images/beras_santri.jpg',
                'location' => 'Cilacap',
                'excerpt' => 'CILACAP — Kebahagiaan terpancar di wajah para santri yatim dan penghafal Al-Qur\'an saat armada pengangkut beras Gerak Sedekah Cilacap tiba di halaman pondok...',
                'content' => "CILACAP, JAWA TENGAH — Kebahagiaan dan rasa syukur terpancar jelas di wajah puluhan santri yatim dan dhuafa penghafal Al-Qur'an. Armada relawan Gerak Sedekah Cilacap (GSC) kembali bergerak menyalurkan amanah titipan sedekah para donatur berupa 50 karung beras kualitas premium untuk kebutuhan makan harian para santri.

Bantuan pangan pokok ini didistribusikan langsung ke pondok pesantren tahfidz binaan di kawasan pelosok Cilacap. Bagi santri yang mayoritas berasal dari keluarga pra-sejahtera, asupan beras yang cukup dan layak adalah penopang utama energi mereka dalam menghafal kalam ilahi setiap harinya.

\"Alhamdulillah, kami para santri sangat bersyukur dan berterima kasih kepada seluruh donatur GSC. Beras ini sangat meringankan beban dapur pesantren kami, sehingga para santri bisa fokus mengaji dan menghafal tanpa khawatir kekurangan makanan,\" tutur Ustadz Rahmat, pimpinan pondok pesantren binaan.

Relawan GSC di lapangan memastikan setiap butir beras yang disalurkan berkualitas bersih dan bebas dari bahan pengawet. Program Sedekah Beras Santri ini akan terus berjalan secara rutin setiap bulan demi menjaga keberlanjutan pasokan pangan generasi penerus umat.",
                'author' => 'Tim Media GSC',
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Layanan Ambulans Gratis GSC Antar Pasien Lansia Prasejahtera Jalani Kontrol Medis ke RSUD',
                'slug' => 'layanan-ambulans-gratis-gsc-antar-pasien-lansia-prasejahtera-jalani-kontrol-medis',
                'category' => 'Kabar Penyaluran',
                'program_id' => $ambulansProgram?->id,
                'thumbnail' => 'images/ambulans_gsc.jpg',
                'location' => 'Cilacap Tengah',
                'excerpt' => 'CILACAP — Pagi buta, armada ambulans sosial Gerak Sedekah Cilacap telah bersiap menjemput Mbah Sutarmi (68) yang harus menjalani terapi berkala ke rumah sakit...',
                'content' => "CILACAP, JAWA TENGAH — Sejak pukul 06.00 WIB, armada ambulans sosial Gerak Sedekah Cilacap (GSC) telah terparkir di depan gang sempit kawasan Cilacap. Dua orang relawan sigap membantu Mbah Sutarmi (68), seorang lansia dhuafa yang mengalami gangguan saraf gerak, untuk naik ke ranjang tandu ambulans.

Mbah Sutarmi harus menjalani kontrol rutin ke RSUD Cilacap. Sebelum adanya armada ambulans gratis GSC, keluarga sering kali kebingungan menyewa mobil carteran yang biayanya cukup memberatkan kondisi ekonomi mereka yang serba pas-pasan.

\"Layanan ambulans ini benar-benar gratis tanpa dipungut biaya bensin maupun supir. Kami ingin memastikan tidak ada warga miskin yang tertunda berobat hanya karena tidak punya biaya transportasi ke rumah sakit,\" ungkap Wahyu, salah satu koordinator operasional ambulans GSC.

Operasional bahan bakar, servis berkala armada, serta perlengkapan medis darurat ambulans ini sepenuhnya didukung oleh infak dan sedekah masyarakat yang disalurkan melalui website resmi GSC.",
                'author' => 'Relawan GSC',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Hangatnya Kebersamaan: Puluhan Paket Sembako Diserahkan Langsung untuk Warga Lansia Dhuafa',
                'slug' => 'hangatnya-kebersamaan-puluhan-paket-sembako-diserahkan-langsung-untuk-lansia',
                'category' => 'Kisah Kasih',
                'program_id' => $pengobatanProgram?->id,
                'thumbnail' => 'images/hero_kegiatan_gsc.jpg',
                'location' => 'Cilacap Barat',
                'excerpt' => 'CILACAP — Senyum haru mengembang di kediaman Mbah Karsem saat relawan menyerahkan paket bantuan pangan dan sembako berisi beras, minyak goreng, dan telur...',
                'content' => "CILACAP, JAWA TENGAH — Melewati pematang sawah dan jalan setapak berbatu, relawan Gerak Sedekah Cilacap mendatangi satu per satu rumah keluarga prasejahtera dan lansia sebatang kara di wilayah pedesaan Cilacap.

Paket sembako berisi beras, minyak goreng, gula pasir, teh, dan nutrisi telur diserahkan langsung ke tangan penerima manfaat. Kedatangan relawan bukan hanya sekadar mengantarkan barang bantuan, melainkan juga menyapa, mendengarkan keluh kesah, serta mendoakan kesehatan para sesepuh dhuafa.

\"Maturnuwun sanget nggih nak, mugi-mugi sedaya donatur diparingi rezeki ingkang berkah lan umur panjang,\" ucap salah seorang nenek lansia penerima sembako sambil menitikkan air mata haru.

Program santunan sembako langsung ini menjadi agenda rutin GSC untuk menyisir warga yang luput dari pendataan bantuan reguler, sehingga tidak ada lagi saudara kita yang tidur dalam keadaan lapar.",
                'author' => 'Tim Media GSC',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Bantuan Medis Warga: Ringankan Beban Pengobatan Pak Slamet Penderita Stroke Menahun',
                'slug' => 'bantuan-medis-warga-ringankan-beban-pengobatan-pak-slamet-stroke-menahun',
                'category' => 'Kabar Penyaluran',
                'program_id' => $pengobatanProgram?->id,
                'thumbnail' => 'images/hero_kegiatan_gsc.jpg',
                'location' => 'Kesugihan',
                'excerpt' => 'KESUGIHAN — Tim kemanusiaan GSC menyalurkan bantuan dana tunai untuk kebutuhan popok medis dan nutrisi khusus bagi warga sakit menahun di Kecamatan Kesugihan...',
                'content' => "KESUGIHAN, CILACAP — Sakit menahun sering kali menguras seluruh tabungan keluarga pra-sejahtera. Hal ini dialami oleh keluarga Pak Slamet (52) yang telah terbaring lemah akibat serangan stroke berulang selama hampir dua tahun terakhir.

Untuk meringankan beban ekonomi keluarga yang kini hanya mengandalkan penghasilan serabutan sang istri, Gerak Sedekah Cilacap menyalurkan santunan bantuan kesehatan. Dana tersebut digunakan untuk pembelian kebutuhan penunjang yang tidak ditanggung oleh BPJS, seperti popok medis, cairan desinfektan, serta susu formula khusus pemulihan saraf.

Kunjungan relawan juga disertai dengan doa bersama demi kesembuhan dan ketabahan bagi keluarga yang merawat.

GSC mengajak seluruh masyarakat dermawan untuk terus menyisihkan sebagian rezeki demi membantu saudara-saudara kita yang sedang diuji dengan penyakit dan keterbatasan ekonomi.",
                'author' => 'Relawan GSC',
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Semangat Belajar Al-Qur\'an: Santunan Perlengkapan Belajar untuk Santri Yatim di Pelosok',
                'slug' => 'semangat-belajar-al-quran-santunan-perlengkapan-belajar-santri-yatim',
                'category' => 'Kisah Kasih',
                'program_id' => $berasProgram?->id,
                'thumbnail' => 'images/beras_santri.jpg',
                'location' => 'Kawunganten',
                'excerpt' => 'KAWUNGANTEN — Menunjang kenyamanan para santri menghafal kitab suci, relawan menyalurkan mushaf Al-Qur\'an hafalan dan perlengkapan sarung serta mukena...',
                'content' => "KAWUNGANTEN, CILACAP — Tidak hanya kebutuhan pangan harian, kelayakan sarana ibadah dan belajar bagi para santri yatim juga menjadi perhatian Gerak Sedekah Cilacap. Sebanyak puluhan mushaf Al-Qur'an khusus hafalan serta sarung dan mukena baru disalurkan ke pesantren di pelosok Kawunganten.

Melihat mushaf-mushaf lama yang lembarannya telah koyak dan lapuk karena sering dibaca siang dan malam, bantuan mushaf baru ini disambut dengan sukacita oleh anak-anak santri.

\"Setiap huruf yang mereka lantunkan dan hafal insya Allah mengalirkan pahala jariyah yang tiada putus bagi setiap tangan yang telah berdonasi melalui Gerak Sedekah Cilacap,\" tutur koordinator dakwah GSC.",
                'author' => 'Tim Media GSC',
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Respon Cepat Tanggap Darurat: Antar Jemput Jenazah Warga Dhuafa Tanpa Biaya',
                'slug' => 'respon-cepat-tanggap-darurat-antar-jemput-jenazah-warga-dhuafa-tanpa-biaya',
                'category' => 'Kabar Penyaluran',
                'program_id' => $ambulansProgram?->id,
                'thumbnail' => 'images/ambulans_gsc.jpg',
                'location' => 'Kroya',
                'excerpt' => 'KROYA — Layanan ambulans jenazah GSC beroperasi 24 jam untuk melayani pengantaran jenazah warga tidak mampu menuju pemakaman umum secara tulus dan gratis...',
                'content' => "KROYA, CILACAP — Duka mendalam yang menyelimuti keluarga dhuafa sering kali diperberat dengan mahalnya biaya sewa mobil jenazah. Menjawab kebutuhan darurat masyarakat tersebut, armada ambulans Gerak Sedekah Cilacap siaga 24 jam melayani warga yang membutuhkan.

Terbaru, relawan GSC mengantar jenazah salah seorang warga prasejahtera dari rumah duka di Kroya menuju tempat peristirahatan terakhir di pemakaman keluarga. Seluruh layanan diberikan secara gratis tanpa membebankan keluarga yang sedang berduka.

Layanan sosial tanpa syarat ini menjadi bukti nyata hadirnya kepedulian masyarakat Cilacap melalui wadah sedekah bersama.",
                'author' => 'Relawan GSC',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ]
        ];

        foreach ($articles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
