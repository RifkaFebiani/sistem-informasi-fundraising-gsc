<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\BankAccount;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Halaman Beranda Publik
     */
    public function index()
    {
        // Program Donasi Umum
        $generalProgram = Program::where('is_general', true)
            ->where('is_active', true)
            ->first();

        // 6 Program aktif pilihan di Beranda (Donasi Umum di urutan pertama, diikuti program aktif terbaru; pisahkan kategori Zakat)
        $programs = Program::where('is_active', true)
            ->nonZakat()
            ->orderBy('is_general', 'desc')
            ->latest()
            ->take(6)
            ->get();

        // Daftar kategori program aktif untuk filter beranda (non-Zakat)
        $categories = Program::where('is_active', true)
            ->nonZakat()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        // 4 Berita / Kisah Penyaluran Terbaru untuk Highlight di Beranda
        $articles = Article::published()->take(4)->get();

        // Rekening Resmi GSC aktif
        $bankAccounts = BankAccount::where('is_active', true)->get();

        // Statistik Capaian & Dampak Transparansi (Sesuai Referensi Dompet Dhuafa)
        $totalCampaigns = Program::where('is_active', true)->count();
        $totalCollected = Donation::where('status', 'verified')->sum('amount');
        $totalDonationsCount = Donation::where('status', 'verified')->count();

        return view('public.home', compact(
            'generalProgram', 
            'programs', 
            'categories', 
            'bankAccounts', 
            'articles',
            'totalCampaigns',
            'totalCollected',
            'totalDonationsCount'
        ));
    }

    /**
     * Katalog Semua Campaign Donasi (Khusus Campaign Spesifik Non-Zakat & Non-Sedekah Umum)
     */
    public function programs(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('q') ?? $request->query('search');
        $sort = $request->query('sort', 'latest');
        $isWakafMode = strcasecmp((string) $category, Program::CATEGORY_WAKAF) === 0;

        $baseQuery = Program::where('is_active', true)
            ->nonZakat()
            ->where('is_general', false);

        if ($isWakafMode) {
            $baseQuery->wakaf();
        } else {
            $baseQuery->where(function ($q) {
                $q->whereNull('category')
                  ->orWhere('category', '!=', Program::CATEGORY_WAKAF);
            });
        }

        $totalCampaignsCount = (clone $baseQuery)->count();
        $query = clone $baseQuery;

        if (!$isWakafMode && $category && $category !== 'semua') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $query->withCount(['donations as verified_donations_count' => function ($q) {
            $q->where('status', \App\Models\Donation::STATUS_VERIFIED);
        }]);

        switch ($sort) {
            case 'most_collected':
                $query->orderBy('collected_amount', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
                break;
        }

        $programs = $query->paginate(12)->withQueryString();

        $dbCategories = Program::where('is_active', true)
            ->nonZakat()
            ->where('is_general', false)
            ->whereNotNull('category')
            ->where('category', '!=', Program::CATEGORY_WAKAF)
            ->distinct()
            ->pluck('category');

        $categories = collect([
            'Sosial Ekonomi',
            'Kesehatan',
            'Dakwah',
            'Pendidikan',
            'Insidental',
        ])->merge($dbCategories)
            ->unique(fn ($c) => strtolower(trim($c)))
            ->values();

        return view('public.programs.index', compact(
            'programs',
            'categories',
            'category',
            'search',
            'sort',
            'totalCampaignsCount'
        ));
    }

    /**
     * Halaman Detail Sedekah Langsung (Gaya Editorial + Tab Detail / Kabar Terbaru / Donatur)
     */
    public function sedekah()
    {
        $sedekahProgram = Program::where('is_active', true)
            ->where('is_general', true)
            ->first()
            ?? Program::where('is_active', true)
                ->where('category', 'Sedekah')
                ->first();

        $donationsQuery = Donation::where('status', Donation::STATUS_VERIFIED);
        if ($sedekahProgram) {
            $donationsQuery->where('program_id', $sedekahProgram->id);
        }

        $totalDonors = (clone $donationsQuery)->count();
        $donations = (clone $donationsQuery)
            ->latest('verified_at')
            ->latest('created_at')
            ->take(200)
            ->get();

        // Ambil kabar penyaluran terkait program sedekah; jika belum ada yang spesifik, tampilkan kabar penyaluran terbaru GSC
        $articles = Article::where('is_published', true)
            ->when($sedekahProgram, function ($q) use ($sedekahProgram) {
                $q->where(function ($sub) use ($sedekahProgram) {
                    $sub->where('program_id', $sedekahProgram->id)
                        ->orWhereNull('program_id');
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(12)
            ->get();

        if ($articles->isEmpty()) {
            $articles = Article::where('is_published', true)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->take(12)
                ->get();
        }

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.sedekah.index', compact(
            'sedekahProgram',
            'donations',
            'totalDonors',
            'articles',
            'bankAccounts'
        ));
    }

    /**
     * Halaman Layanan Zakat (Zakat Penghasilan, Zakat Maal & Zakat Fitrah)
     */
    public function zakat($type = null)
    {
        $zakatTypes = [
            'penghasilan' => [
                'slug' => 'zakat-penghasilan',
                'key' => 'penghasilan',
                'title' => 'Zakat Penghasilan',
                'image' => 'images/hero_kegiatan_gsc.jpg',
                'badge' => 'Zakat Profesi & Penghasilan',
                'subtitle' => 'Zakat penghasilan merupakan bagian dari zakat maal dan wajib diberikan atas pendapatan yang dimiliki dari profesi halal.',
                'headline' => 'Apapun Profesinya, Zakatnya Bersama Gerak Sedekah Cilacap',
                'niat_title' => 'Niat Zakat Penghasilan',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ كَسْبِي فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaata kasbii fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat penghasilanku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Dalil Al-Qur\'an (QS. Al-Baqarah: 267)',
                        'desc' => '“Hai orang-orang yang beriman, nafkahkanlah (di jalan Allah) sebagian dari hasil usahamu yang baik-baik dan sebagian dari apa yang Kami keluarkan dari bumi untuk kamu...”',
                    ],
                    [
                        'title' => 'Fatwa MUI No. 3 Tahun 2003',
                        'desc' => 'Semua bentuk penghasilan halal wajib dikeluarkan zakatnya dengan ketentuan telah mencapai nisab setara 85 gram emas per tahun (atau senilai per bulannya) dengan kadar zakat 2,5%.',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Seluruh dana Zakat Penghasilan dicatat secara terpisah dan disalurkan tepat sasaran kepada 8 golongan (Asnaf) mustahik di wilayah Cilacap dan sekitarnya.',
                    ],
                ],
            ],
            'maal' => [
                'slug' => 'zakat-maal',
                'key' => 'maal',
                'title' => 'Zakat Maal',
                'image' => 'images/hero_bahagiakan_lansia.jpg',
                'badge' => 'Zakat Harta Simpanan',
                'subtitle' => 'Zakat maal wajib dikeluarkan atas kepemilikan harta simpanan, tabungan, emas, perniagaan, atau investasi yang telah mencapai nisab dan haul.',
                'headline' => 'Bersihkan Harta Simpanan, Hadirkan Keberkahan Melimpah',
                'niat_title' => 'Niat Zakat Maal',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaata maali fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat harta milikku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Dalil Al-Qur\'an (QS. At-Taubah: 103)',
                        'desc' => '“Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan mensucikan mereka dan mendoalah untuk mereka...”',
                    ],
                    [
                        'title' => 'Ketentuan Nisab & Haul',
                        'desc' => 'Zakat Maal wajib dikeluarkan apabila nilai harta simpanan telah mencapai nisab setara 85 gram emas dan telah tersimpan selama 1 tahun hijriyah (haul). Besaran zakat adalah 2,5%.',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Didistribusikan kepada mustahik yang membutuhkan guna mengentaskan kemiskinan dan meningkatkan kemandirian ekonomi umat.',
                    ],
                ],
            ],
            'fitrah' => [
                'slug' => 'zakat-fitrah',
                'key' => 'fitrah',
                'title' => 'Zakat Fitrah',
                'image' => 'images/beras_santri.jpg',
                'badge' => 'Zakat Jiwa Ramadhan',
                'subtitle' => 'Zakat jiwa yang wajib dikeluarkan oleh setiap muslim pada bulan Ramadhan hingga sebelum pelaksanaan Shalat Idul Fitri.',
                'headline' => 'Sempurnakan Puasa Ramadhan, Bahagiakan Saudara Dhuafa di Hari Raya',
                'niat_title' => 'Niat Zakat Fitrah',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِي فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaatal fithri \'an nafsii fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat fitrah untuk diriku sendiri fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Hadits Shahih (HR. Bukhari & Muslim)',
                        'desc' => '“Rasulullah SAW telah mewajibkan zakat fitrah sebanyak satu sha\' kurma atau satu sha\' gandum atas setiap orang muslim, baik hamba maupun merdeka, laki-laki maupun perempuan.”',
                    ],
                    [
                        'title' => 'Waktu Pelaksanaan & Besaran',
                        'desc' => 'Wajib ditunaikan sejak awal bulan Ramadhan hingga sebelum pelaksanaan Shalat Idul Fitri. Besarannya setara 2,5 kg atau 3,5 liter beras makanan pokok (atau nominal uang senilai beras tersebut).',
                    ],
                    [
                        'title' => 'Penyaluran Tepat Waktu',
                        'desc' => 'GSC mendistribusikan beras zakat fitrah langsung menjelang Idul Fitri kepada keluarga fakir miskin agar tidak ada saudara kita yang kekurangan pangan di hari raya.',
                    ],
                ],
            ],
            'pertanian' => [
                'slug' => 'zakat-pertanian',
                'key' => 'pertanian',
                'title' => 'Zakat Pertanian',
                'image' => 'images/beras_santri.jpg',
                'badge' => 'Zakat Hasil Bumi & Panen',
                'subtitle' => 'Zakat yang wajib dikeluarkan atas hasil pertanian, perkebunan, atau pangan pokok setiap kali panen apabila telah mencapai nisab.',
                'headline' => 'Berkahi Hasil Panen Anda, Bantu Ketahanan Pangan Dhuafa',
                'niat_title' => 'Niat Zakat Pertanian',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الزَّرْعِ فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaataz zar\'i fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat hasil pertanianku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Dalil Al-Qur\'an (QS. Al-An\'am: 141)',
                        'desc' => '“Makanlah buahnya apabila ia berbuah dan berikanlah haknya (zakatnya) pada waktu memetik hasilnya, tapi janganlah berlebih-lebihan...”',
                    ],
                    [
                        'title' => 'Ketentuan Nisab & Kadar Panen',
                        'desc' => 'Ditunaikan setiap kali panen (tanpa menunggu haul 1 tahun) bila mencapai nisab 653 kg gabah (≈ 520 kg beras). Kadar 10% untuk pengairan tadah hujan/alami, dan 5% untuk pengairan berbiaya (irigasi/pompa).',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Zakat pertanian yang ditunaikan melalui GSC disalurkan secara transparan kepada 8 asnaf mustahik, termasuk bantuan pangan bagi keluarga prasejahtera di Cilacap.',
                    ],
                ],
            ],
            'emas-perak' => [
                'slug' => 'zakat-emas-perak',
                'key' => 'emas-perak',
                'title' => 'Zakat Emas & Perak',
                'image' => 'images/hero_bahagiakan_lansia.jpg',
                'badge' => 'Zakat Logam Mulia',
                'subtitle' => 'Zakat atas kepemilikan emas, perak, atau logam mulia simpanan yang telah mencapai nisab dan tersimpan selama satu tahun hijriyah (haul).',
                'headline' => 'Sucikan Simpanan Emas & Perak Anda, Tebar Manfaat Berkelanjutan',
                'niat_title' => 'Niat Zakat Emas & Perak',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الذَّهَبِ وَالْفِضَّةِ فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaatadz dzahabi wal fidhdhati fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat emas dan perak milikku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Dalil Al-Qur\'an (QS. At-Taubah: 34)',
                        'desc' => '“Dan orang-orang yang menyimpan emas dan perak dan tidak menginfakkannya di jalan Allah, maka berikanlah kabar gembira kepada mereka (bahwa mereka akan mendapat) azab yang pedih.”',
                    ],
                    [
                        'title' => 'Ketentuan Nisab & Haul',
                        'desc' => 'Wajib dikeluarkan bila kepemilikan emas mencapai nisab 85 gram emas (atau 595 gram perak) dan telah tersimpan selama 1 tahun hijriyah (haul) dengan kadar zakat 2,5%.',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Nilai zakat emas & perak dapat ditunaikan dalam bentuk uang tunai/transfer senilai 2,5% harga emas saat ini dan disalurkan kepada 8 asnaf yang berhak.',
                    ],
                ],
            ],
            'perdagangan' => [
                'slug' => 'zakat-perdagangan',
                'key' => 'perdagangan',
                'title' => 'Zakat Perdagangan',
                'image' => 'images/hero_kegiatan_gsc.jpg',
                'badge' => 'Zakat Usaha & Perniagaan',
                'subtitle' => 'Zakat yang dikeluarkan atas harta niaga/usaha dagang berupa barang dagangan, modal lancar, dan keuntungan bersih yang mencapai nisab dan haul.',
                'headline' => 'Tumbuhkan Keberkahan Usaha Anda Melalui Zakat Perdagangan',
                'niat_title' => 'Niat Zakat Perdagangan',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ التِّجَارَةِ فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaatat tijaarati fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat perdagangan milikku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Dalil Al-Qur\'an (QS. Al-Baqarah: 267)',
                        'desc' => '“Wahai orang-orang yang beriman! Infakkanlah sebagian dari hasil usahamu yang baik-baik dan sebagian dari apa yang Kami keluarkan dari bumi untukmu...”',
                    ],
                    [
                        'title' => 'Rumus Hitung & Nisab Usaha',
                        'desc' => 'Dihitung dari (Modal Lancar + Laba + Piutang Lancar − Utang Jatuh Tempo) yang telah mencapai nisab setara 85 gram emas selama 1 tahun (haul), dengan kadar zakat 2,5%.',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Zakat perniagaan membantu menggerakkan pemberdayaan ekonomi umat dan meringankan beban saudara dhuafa melalui program terverifikasi GSC.',
                    ],
                ],
            ],
            'peternakan' => [
                'slug' => 'zakat-peternakan',
                'key' => 'peternakan',
                'title' => 'Zakat Peternakan',
                'image' => 'images/hero_kegiatan_gsc.jpg',
                'badge' => 'Zakat Hewan Ternak',
                'subtitle' => 'Zakat atas kepemilikan hewan ternak (kambing, domba, sapi, kerbau) yang telah mencapai jumlah nisab tertentu dan dipelihara selama satu tahun (haul).',
                'headline' => 'Berkahi Ternak & Rezeki Anda, Kuatkan Kesejahteraan Mustahik',
                'niat_title' => 'Niat Zakat Peternakan',
                'niat_arab' => 'نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْمَاشِيَةِ فَرْضًا لِلّٰهِ تَعَالَى',
                'niat_latin' => 'Nawaitu an ukhrija zakaatal maasyiyati fardhan lillaahi ta\'aala',
                'niat_arti' => 'Saya berniat mengeluarkan zakat hewan ternak milikku fardhu karena Allah Ta\'ala',
                'dasar_hukum' => [
                    [
                        'title' => 'Hadits Shahih (HR. Bukhari)',
                        'desc' => 'Rasulullah SAW menetapkan kewajiban zakat atas hewan ternak (unta, sapi, dan kambing) yang telah mencapai jumlah nisab dan dimiliki genap satu tahun hijriyah.',
                    ],
                    [
                        'title' => 'Ketentuan Nisab Hewan Ternak',
                        'desc' => 'Nisab kambing/domba minimal 40 ekor (zakat 1 ekor usia 1–2 tahun), sedangkan nisab sapi/kerbau minimal 30 ekor (zakat 1 ekor anak sapi usia 1 tahun) setelah mencapai haul 1 tahun.',
                    ],
                    [
                        'title' => 'Penyaluran Amanah 8 Asnaf',
                        'desc' => 'Zakat peternakan dapat ditunaikan senilai harga hewan ternak yang wajib dizakatkan dan disalurkan amanah kepada 8 asnaf mustahik oleh relawan GSC.',
                    ],
                ],
            ],
        ];

        // Jika akses ke /zakat tanpa jenis, redirect ke penghasilan
        if (!$type) {
            return redirect()->route('zakat.show', 'penghasilan');
        }

        $typeKey = strtolower($type);
        if (!array_key_exists($typeKey, $zakatTypes)) {
            return redirect()->route('zakat.show', 'penghasilan');
        }

        $currentZakat = $zakatTypes[$typeKey];
        $program = Program::where('slug', $currentZakat['slug'])->where('is_active', true)->first();

        // Hitung donasi zakat terhimpun secara keseluruhan
        $allZakatPrograms = Program::zakat()->get();
        $totalZakatCollected = Donation::whereIn('program_id', $allZakatPrograms->pluck('id'))
            ->where('status', Donation::STATUS_VERIFIED)
            ->sum('amount');
        $totalMuzakki = Donation::whereIn('program_id', $allZakatPrograms->pluck('id'))
            ->where('status', Donation::STATUS_VERIFIED)
            ->count();

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.zakat.show', compact(
            'zakatTypes',
            'currentZakat',
            'typeKey',
            'program',
            'totalZakatCollected',
            'totalMuzakki',
            'bankAccounts'
        ));
    }

    /**
     * Detail Program Donasi
     */
    public function programDetail($slug)
    {
        $program = Program::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Donatur terverifikasi terbaru pada program ini
        $donations = Donation::where('program_id', $program->id)
            ->where('status', Donation::STATUS_VERIFIED)
            ->latest('verified_at')
            ->latest('created_at')
            ->take(200)
            ->get();

        $totalDonors = Donation::where('program_id', $program->id)
            ->where('status', Donation::STATUS_VERIFIED)
            ->count();

        // Kabar penyaluran / update terbaru yang terhubung dengan program ini
        $articles = Article::where('program_id', $program->id)
            ->published()
            ->get();

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.programs.show', compact('program', 'donations', 'totalDonors', 'bankAccounts', 'articles'));
    }

    /**
     * Halaman Indeks / Portal Berita & Kisah Penyaluran (dengan Pagination)
     */
    public function articles(Request $request)
    {
        $articles = Article::published()->paginate(8);

        return view('public.news.index', compact('articles'));
    }

    /**
     * Halaman Detail Artikel Berita & Kisah Penyaluran
     */
    public function articleDetail($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Tambah jumlah view
        $article->increment('views_count');

        // Berita terbaru lainnya untuk sidebar
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->take(4)
            ->get();

        // Rekening bank untuk box ajakan donasi
        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.news.show', compact('article', 'relatedArticles', 'bankAccounts'));
    }

    /**
     * Shortcut Donasi Umum
     */
    public function generalDonation()
    {
        $generalProgram = Program::where('is_general', true)->first();

        if ($generalProgram) {
            return redirect()->route('donation.form.program', ['slug' => $generalProgram->slug]);
        }

        return redirect()->route('donation.form');
    }

    /**
     * Halaman Formulir Donasi
     */
    public function donateForm(Request $request, $slug = null)
    {
        $selectedProgram = null;
        if ($slug) {
            $selectedProgram = Program::where('slug', $slug)
                ->where('is_active', true)
                ->first();
        } elseif ($request->filled('program')) {
            $selectedProgram = Program::where(function ($q) use ($request) {
                $q->where('slug', $request->query('program'))
                  ->orWhere('id', $request->query('program'));
            })
            ->where('is_active', true)
            ->first();
        }

        $programs = Program::where('is_active', true)
            ->orderBy('is_general', 'desc')
            ->get();

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.donations.form', compact('selectedProgram', 'programs', 'bankAccounts'));
    }

    /**
     * Proses Pembuatan Transaksi Donasi
     */
    public function storeDonation(Request $request)
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'amount' => ['required', 'numeric', 'min:10000'],
            'donor_name' => ['required', 'string', 'max:150'],
            'on_behalf_of' => ['nullable', 'string', 'max:150'],
            'donor_phone' => ['required', 'string', 'min:9', 'max:20'],
            'donor_address' => ['nullable', 'string', 'max:255'],
            'is_anonymous' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.min' => 'Nominal minimal Rp 10.000.',
            'donor_name.required' => 'Nama lengkap wajib diisi.',
            'donor_phone.required' => 'Nomor WhatsApp wajib diisi untuk verifikasi transaksi.',
            'donor_phone.min' => 'Nomor WhatsApp tidak valid (minimal 9 digit).',
        ]);

        // Generate Nomor Transaksi Kumulatif: GSC/YYYY/XXXXXX (contoh: GSC/2026/000001)
        $currentYear = date('Y');
        $prefix = "GSC/{$currentYear}/";

        // Cari transaksi terakhir di tahun ini yang memiliki format GSC/YYYY/
        $lastDonation = Donation::where('transaction_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextSequence = 1;
        if ($lastDonation && preg_match('/GSC\/\d{4}\/(\d+)/', $lastDonation->transaction_number, $matches)) {
            $nextSequence = (int) $matches[1] + 1;
        } else {
            // Jika belum ada format baru di tahun ini, gunakan total donasi tahun ini + 1
            $nextSequence = Donation::whereYear('created_at', $currentYear)->count() + 1;
        }

        $transactionNumber = $prefix . str_pad($nextSequence, 6, '0', STR_PAD_LEFT);

        while (Donation::where('transaction_number', $transactionNumber)->exists()) {
            $nextSequence++;
            $transactionNumber = $prefix . str_pad($nextSequence, 6, '0', STR_PAD_LEFT);
        }

        // Token pelacakan unik
        $trackingToken = Str::random(40);

        // Standarisasi nomor telepon
        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['donor_phone']);

        // Generate kode unik 3 digit acak agar donatur tidak wajib upload bukti transfer
        // Dihasilkan unik secara global terhadap transaksi pending dalam 24 jam terakhir
        $uniqueCode = Donation::generateUniqueCode();

        $selectedProgramModel = ! empty($validated['program_id'])
            ? Program::find($validated['program_id'])
            : null;
        $isZakatProgram = (bool) $selectedProgramModel?->isZakat();

        $donation = Donation::create([
            'transaction_number' => $transactionNumber,
            'tracking_token' => $trackingToken,
            'user_id' => Auth::id(),
            'program_id' => $validated['program_id'] ?? null,
            'bank_account_id' => null,
            'donor_name' => $validated['donor_name'],
            'on_behalf_of' => ! empty($validated['on_behalf_of']) ? trim($validated['on_behalf_of']) : null,
            'is_anonymous' => $isZakatProgram ? false : $request->boolean('is_anonymous'),
            'donor_phone' => $cleanPhone,
            'donor_address' => $validated['donor_address'] ?? null,
            'amount' => (int) $validated['amount'],
            'unique_code' => $uniqueCode,
            'notes' => $validated['notes'] ?? null,
            'status' => Donation::STATUS_PENDING_VERIFICATION,
        ]);

        // Kirim notifikasi WhatsApp otomatis via Fonnte jika token telah diatur di .env
        \App\Services\FonnteService::sendDonationInstruction($donation);

        return redirect()->route('donation.instruction', [
            'transaction_number' => $donation->transaction_number,
            'token' => $donation->tracking_token,
        ]);
    }

    /**
     * Halaman Instruksi Pembayaran & Unggah Bukti
     */
    public function instruction(Request $request, $transactionNumber)
    {
        $token = $request->query('token');

        $donation = Donation::with(['program', 'bankAccount'])
            ->where('transaction_number', $transactionNumber)
            ->firstOrFail();

        // Otomatis batalkan jika telah melewati batas waktu 24 jam
        $donation->checkAndExpire();

        // Validasi keamanan token akses jika bukan sesi baru
        if ($token && $donation->tracking_token !== $token) {
            abort(403, 'Akses tidak sah ke transaksi ini.');
        }

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('public.donations.instruction', compact('donation', 'token', 'bankAccounts'));
    }

    /**
     * Proses Unggah Bukti Transfer oleh Donatur
     */
    public function uploadProof(Request $request, $transactionNumber)
    {
        $token = $request->input('token');

        $donation = Donation::where('transaction_number', $transactionNumber)->firstOrFail();

        if ($token && $donation->tracking_token !== $token) {
            abort(403, 'Akses tidak sah ke transaksi ini.');
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.required' => 'File bukti transfer wajib dipilih.',
            'proof.mimes' => 'Format file bukti transfer harus berupa JPG, PNG, atau PDF.',
            'proof.max' => 'Ukuran file bukti transfer maksimal 2MB.',
        ]);

        // Simpan bukti transfer di disk private ('local' -> storage/app/private)
        $path = $request->file('proof')->store('proofs', 'local');

        $donation->update([
            'proof_file' => $path,
            'proof_uploaded_at' => now(),
            'status' => Donation::STATUS_PENDING_VERIFICATION,
        ]);

        return redirect()->route('donation.instruction', [
            'transaction_number' => $donation->transaction_number,
            'token' => $donation->tracking_token,
        ])->with('success', 'Bukti transfer berhasil dikirim. Bendahara GSC akan memeriksa mutasi rekening segera.');
    }

    /**
     * Tampilkan File Bukti Transfer ke Donatur yang Memiliki Token Valid
     */
    public function viewProof(Request $request, $transactionNumber)
    {
        $token = $request->query('token');

        $donation = Donation::where('transaction_number', $transactionNumber)->firstOrFail();

        if ($token && $donation->tracking_token !== $token) {
            abort(403, 'Akses tidak sah.');
        }

        if (!$donation->proof_file) {
            abort(404, 'Bukti transfer belum diunggah.');
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        if (!$disk->exists($donation->proof_file)) {
            abort(404, 'File bukti transfer tidak ditemukan di penyimpanan server.');
        }

        $fullPath = $disk->path($donation->proof_file);
        $mimeType = $disk->mimeType($donation->proof_file) ?? 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="bukti-' . str_replace('/', '-', $donation->transaction_number) . '.' . pathinfo($fullPath, PATHINFO_EXTENSION) . '"',
        ]);
    }

    /**
     * Halaman Formulir Cek Status Donasi
     */
    public function checkStatusForm(Request $request)
    {
        $query = $request->query('q') ?? $request->query('phone') ?? $request->query('trx');
        return view('public.donations.check', compact('query'));
    }

    /**
     * Proses Pencarian Cek Status Donasi (Bisa menggunakan Nomor WhatsApp atau Nomor Transaksi)
     */
    public function checkStatusProcess(Request $request)
    {
        // Batalkan transaksi pending yang melewati batas 24 jam terlebih dahulu
        Donation::expireOverdueTransactions();

        $request->validate([
            'search_query' => ['required', 'string', 'min:3'],
        ], [
            'search_query.required' => 'Nomor WhatsApp atau Nomor Transaksi wajib diisi.',
            'search_query.min' => 'Masukkan minimal 3 karakter untuk melakukan pencarian.',
        ]);

        $input = trim($request->input('search_query'));

        // 1. Cek apakah input berupa format Nomor Transaksi (misal mengandung 'GSC' atau '/')
        if (str_contains(strtoupper($input), 'GSC') || str_contains($input, '/')) {
            $donation = Donation::with(['program', 'bankAccount'])
                ->where('transaction_number', $input)
                ->first();

            if (!$donation) {
                return back()->withInput()->withErrors([
                    'search_query' => "Transaksi donasi dengan nomor '{$input}' tidak ditemukan. Silakan periksa kembali atau cari menggunakan nomor WhatsApp Anda.",
                ]);
            }

            return view('public.donations.check-result', compact('donation'));
        }

        // 2. Jika bukan format nomor transaksi, perlakukan sebagai Nomor WhatsApp
        $cleanPhone = preg_replace('/[^0-9]/', '', $input);

        if (strlen($cleanPhone) < 8) {
            return back()->withInput()->withErrors([
                'search_query' => 'Format nomor WhatsApp tidak valid. Masukkan nomor WhatsApp lengkap (contoh: 081234567890).',
            ]);
        }

        // Normalisasi awalan 08 vs 628
        $altPhone = str_starts_with($cleanPhone, '0') 
            ? '62' . substr($cleanPhone, 1) 
            : (str_starts_with($cleanPhone, '62') ? '0' . substr($cleanPhone, 2) : $cleanPhone);

        $donations = Donation::with(['program', 'bankAccount'])
            ->where(function ($q) use ($cleanPhone, $altPhone) {
                $q->where('donor_phone', $cleanPhone)
                  ->orWhere('donor_phone', $altPhone)
                  ->orWhere('donor_phone', 'like', "%{$cleanPhone}%");
            })
            ->latest()
            ->get();

        if ($donations->isEmpty()) {
            return back()->withInput()->withErrors([
                'search_query' => "Tidak ditemukan riwayat donasi dengan nomor WhatsApp '{$input}'. Pastikan nomor yang dimasukkan sama dengan saat mengisi formulir donasi.",
            ]);
        }

        // Jika hanya ada 1 transaksi, langsung buka detail transaksi tersebut
        if ($donations->count() === 1) {
            $donation = $donations->first();
            return view('public.donations.check-result', compact('donation'));
        }

        // Jika ada lebih dari 1 transaksi, tampilkan riwayat seluruh kebaikan donatur tersebut
        return view('public.donations.check-result-list', compact('donations', 'cleanPhone'));
    }

    /**
     * Halaman Detail Status Transaksi Spesifik dari Daftar Riwayat
     */
    public function checkStatusDetail($transactionNumber)
    {
        $donation = Donation::with(['program', 'bankAccount'])
            ->where('transaction_number', $transactionNumber)
            ->firstOrFail();

        $donation->checkAndExpire();

        return view('public.donations.check-result', compact('donation'));
    }

    /**
     * Tampilkan Kuitansi & Tanda Terima Sah Donasi Resmi Digital
     */
    public function receipt(Request $request, $transactionNumber)
    {
        $donation = Donation::with(['program', 'bankAccount', 'verifier'])
            ->where('transaction_number', $transactionNumber)
            ->firstOrFail();

        // Kuitansi resmi hanya diterbitkan jika donasi telah terverifikasi sah
        if ($donation->status !== Donation::STATUS_VERIFIED) {
            return redirect()->route('donation.check')
                ->withErrors(['transaction_number' => 'Kuitansi sah hanya dapat diterbitkan untuk transaksi donasi yang telah diverifikasi oleh Bendahara.']);
        }

        $terbilang = $this->terbilang($donation->amount) . ' Rupiah';

        return view('public.donations.receipt', compact('donation', 'terbilang'));
    }

    /**
     * Konversi bilangan angka ke ucapan terbilang bahasa Indonesia
     */
    private function terbilang($number): string
    {
        $number = abs($number);
        $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        $temp = '';

        if ($number < 12) {
            $temp = ' ' . $huruf[$number];
        } elseif ($number < 20) {
            $temp = $this->terbilang($number - 10) . ' Belas';
        } elseif ($number < 100) {
            $temp = $this->terbilang((int) ($number / 10)) . ' Puluh' . $this->terbilang($number % 10);
        } elseif ($number < 200) {
            $temp = ' Seratus' . $this->terbilang($number - 100);
        } elseif ($number < 1000) {
            $temp = $this->terbilang((int) ($number / 100)) . ' Ratus' . $this->terbilang($number % 100);
        } elseif ($number < 2000) {
            $temp = ' Seribu' . $this->terbilang($number - 1000);
        } elseif ($number < 1000000) {
            $temp = $this->terbilang((int) ($number / 1000)) . ' Ribu' . $this->terbilang($number % 1000);
        } elseif ($number < 1000000000) {
            $temp = $this->terbilang((int) ($number / 1000000)) . ' Juta' . $this->terbilang($number % 1000000);
        } elseif ($number < 1000000000000) {
            $temp = $this->terbilang((int) ($number / 1000000000)) . ' Miliar' . $this->terbilang(fmod($number, 1000000000));
        }

        return trim($temp);
    }
}
