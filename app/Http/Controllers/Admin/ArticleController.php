<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendDistributionUpdateWaJob;
use App\Models\Article;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Tampilkan daftar kabar penyaluran / artikel di panel admin.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $category = $request->query('category');
        $status = $request->query('status');

        $query = Article::with('program')->latest('published_at')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        $articles = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Article::count(),
            'published' => Article::where('is_published', true)->count(),
            'draft' => Article::where('is_published', false)->count(),
        ];

        $categories = Article::select('category')->distinct()->pluck('category')->filter()->values();

        $pendingQueueCount = DB::table('jobs')
            ->where('queue', SendDistributionUpdateWaJob::QUEUE_NAME)
            ->count();

        return view('admin.articles.index', compact(
            'articles',
            'stats',
            'categories',
            'search',
            'category',
            'status',
            'pendingQueueCount'
        ));
    }

    /**
     * Tampilkan formulir tambah kabar penyaluran baru.
     */
    public function create()
    {
        $programs = Program::orderBy('title')->get();
        $existingCategories = Article::select('category')->distinct()->pluck('category')->filter()->values();

        return view('admin.articles.form', [
            'article' => new Article([
                'location' => 'Cilacap',
                'category' => 'Pendidikan',
                'author' => Auth::user()->name ?? 'Relawan GSC',
                'is_published' => true,
            ]),
            'programs' => $programs,
            'existingCategories' => $existingCategories,
            'isEdit' => false,
        ]);
    }

    /**
     * Simpan kabar penyaluran baru ke database.
     */
    public function store(Request $request)
    {
        // Jika memilih kategori kustom
        if ($request->input('category') === '__custom__' && $request->filled('custom_category')) {
            $request->merge(['category' => trim($request->input('custom_category'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'category' => ['required', 'string', 'max:100', 'not_in:__custom__'],
            'location' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'title.required' => 'Judul kabar penyaluran wajib diisi.',
            'category.required' => 'Kategori penyaluran wajib dipilih.',
            'category.not_in' => 'Silakan ketikkan nama kategori baru yang Anda inginkan.',
            'location.required' => 'Lokasi kegiatan penyaluran wajib diisi.',
            'content.required' => 'Isi cerita dokumentasi penyaluran wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar maksimal 3 MB.',
        ]);

        // Generate slug unik
        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase;
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$counter}";
            $counter++;
        }

        // Upload thumbnail jika ada
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $isPublished = $request->boolean('is_published', true);

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'program_id' => $validated['program_id'] ?: null,
            'category' => $validated['category'],
            'location' => $validated['location'],
            'author' => $validated['author'] ?: (Auth::user()->name ?? 'Relawan GSC'),
            'excerpt' => $validated['excerpt'] ?: Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'views_count' => 0,
        ]);

        $waMessage = '';
        if ($isPublished && $request->boolean('auto_notify_wa', true) && $article->program_id) {
            $queuedCount = $this->autoDispatchWaNotification($article);
            if ($queuedCount > 0) {
                $waMessage = " Notifikasi WA untuk {$queuedCount} donatur ({$article->wa_notified_period}) otomatis masuk ke antrean global.";
            }
        }

        return redirect()->route('admin.articles.index')
            ->with('success', "Kabar penyaluran '{$validated['title']}' berhasil " . ($isPublished ? 'diterbitkan.' : 'disimpan sebagai draf.') . $waMessage);
    }

    /**
     * Tampilkan formulir edit kabar penyaluran.
     */
    public function edit(Article $article)
    {
        $programs = Program::orderBy('title')->get();
        $existingCategories = Article::select('category')->distinct()->pluck('category')->filter()->values();

        return view('admin.articles.form', [
            'article' => $article,
            'programs' => $programs,
            'existingCategories' => $existingCategories,
            'isEdit' => true,
        ]);
    }

    /**
     * Perbarui kabar penyaluran yang sudah ada.
     */
    public function update(Request $request, Article $article)
    {
        // Jika memilih kategori kustom
        if ($request->input('category') === '__custom__' && $request->filled('custom_category')) {
            $request->merge(['category' => trim($request->input('custom_category'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'category' => ['required', 'string', 'max:100', 'not_in:__custom__'],
            'location' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'title.required' => 'Judul kabar penyaluran wajib diisi.',
            'category.required' => 'Kategori penyaluran wajib dipilih.',
            'category.not_in' => 'Silakan ketikkan nama kategori baru yang Anda inginkan.',
            'location.required' => 'Lokasi kegiatan penyaluran wajib diisi.',
            'content.required' => 'Isi cerita dokumentasi penyaluran wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar maksimal 3 MB.',
        ]);

        // Cek apakah judul berubah untuk update slug
        $slug = $article->slug;
        if ($article->title !== $validated['title']) {
            $slugBase = Str::slug($validated['title']);
            $slug = $slugBase;
            $counter = 1;
            while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = "{$slugBase}-{$counter}";
                $counter++;
            }
        }

        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            // Hapus file lama jika disimpan di storage lokal public
            if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $wasPublished = $article->is_published;
        $isPublished = $request->boolean('is_published');
        $publishedAt = $article->published_at;

        if ($isPublished && !$wasPublished) {
            $publishedAt = now();
        }

        $article->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'program_id' => $validated['program_id'] ?: null,
            'category' => $validated['category'],
            'location' => $validated['location'],
            'author' => $validated['author'] ?: $article->author,
            'excerpt' => $validated['excerpt'] ?: Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        $waMessage = '';
        if ($isPublished && $request->boolean('auto_notify_wa') && ! $article->isWaNotified() && $article->program_id) {
            $queuedCount = $this->autoDispatchWaNotification($article);
            if ($queuedCount > 0) {
                $waMessage = " Notifikasi WA untuk {$queuedCount} donatur ({$article->wa_notified_period}) otomatis masuk ke antrean global.";
            }
        }

        return redirect()->route('admin.articles.index')
            ->with('success', "Kabar penyaluran '{$article->title}' berhasil diperbarui." . $waMessage);
    }

    /**
     * Beralih status publikasi (terbitkan / arsipkan).
     */
    public function toggleStatus(Article $article)
    {
        $wasPublished = $article->is_published;
        $article->is_published = ! $article->is_published;
        if ($article->is_published && ! $article->published_at) {
            $article->published_at = now();
        }
        $article->save();

        $waMessage = '';
        if (! $wasPublished && $article->is_published && ! $article->isWaNotified() && $article->program_id) {
            $queuedCount = $this->autoDispatchWaNotification($article);
            if ($queuedCount > 0) {
                $waMessage = " Notifikasi WA untuk {$queuedCount} donatur ({$article->wa_notified_period}) otomatis masuk ke antrean global.";
            }
        }

        $status = $article->is_published ? 'diterbitkan ke publik' : 'diarsipkan (draf)';

        return redirect()->back()->with('success', "Status kabar penyaluran '{$article->title}' berhasil {$status}." . $waMessage);
    }

    /**
     * Deteksi periode donatur secara otomatis dan masukkan notifikasi WA ke 1 jalur antrean global.
     * - Kasus A: Jika program punya jadwal tayang (start_date / end_date), otomatis ambil donatur pada rentang jadwal tersebut.
     * - Kasus B: Jika program rutin tanpa tanggal berakhir, otomatis ambil donatur baru sejak kabar penyaluran terakhir.
     */
    private function autoDispatchWaNotification(Article $article): int
    {
        if (! $article->is_published || ! $article->program_id || $article->isWaNotified()) {
            return 0;
        }

        [$recipients, $periodLabel] = $this->resolveAutoRecipients($article);

        if ($recipients->isEmpty()) {
            return 0;
        }

        $result = SendDistributionUpdateWaJob::dispatchBatch($article, $recipients);

        $article->update([
            'wa_notified_at' => now(),
            'wa_notified_count' => $result['queued'],
            'wa_sent_count' => 0,
            'wa_notified_period' => $periodLabel,
        ]);

        return $result['queued'];
    }

    /**
     * Ambil daftar donatur unik terverifikasi secara otomatis berdasarkan jadwal program atau penyaluran terakhir.
     *
     * @return array{0: Collection<int, array{phone: string, name: string}>, 1: string}
     */
    private function resolveAutoRecipients(Article $article): array
    {
        $article->loadMissing('program');
        $program = $article->program;

        if (! $program) {
            return [collect(), '-'];
        }

        $query = Donation::query()
            ->where('status', Donation::STATUS_VERIFIED)
            ->whereNotNull('donor_phone')
            ->where('donor_phone', '!=', '');

        if ($program->is_general) {
            $query->where(function ($q) use ($program) {
                $q->where('program_id', $program->id)
                    ->orWhereNull('program_id');
            });
        } else {
            $query->where('program_id', $program->id);
        }

        // Kasus A: Program memiliki jadwal tayang (start_date dan/atau end_date)
        if ($program->start_date || $program->end_date) {
            if ($program->start_date) {
                $query->whereDate('created_at', '>=', $program->start_date->toDateString());
            }
            if ($program->end_date) {
                $query->whereDate('created_at', '<=', $program->end_date->toDateString());
            }

            if ($program->start_date && $program->end_date) {
                $periodLabel = 'Periode Program ' . $program->start_date->format('d/m/Y') . ' - ' . $program->end_date->format('d/m/Y');
            } elseif ($program->start_date) {
                $periodLabel = 'Sejak ' . $program->start_date->format('d/m/Y');
            } else {
                $periodLabel = 's/d ' . $program->end_date->format('d/m/Y');
            }
        } else {
            // Kasus B: Program rutin tanpa tanggal berakhir -> deteksi otomatis sejak kabar penyaluran terakhir
            $lastNotifiedArticle = Article::where('program_id', $program->id)
                ->where('id', '!=', $article->id)
                ->whereNotNull('wa_notified_at')
                ->latest('wa_notified_at')
                ->first();

            if ($lastNotifiedArticle) {
                $query->where('created_at', '>', $lastNotifiedArticle->wa_notified_at);
                $periodLabel = 'Donatur baru sejak ' . $lastNotifiedArticle->wa_notified_at->format('d/m/Y');
            } else {
                $periodLabel = 'Donatur program s/d ' . now()->format('d/m/Y');
            }
        }

        $donations = $query->orderByDesc('id')->get(['donor_phone', 'donor_name']);

        $unique = [];
        foreach ($donations as $donation) {
            $digits = preg_replace('/[^0-9]/', '', (string) $donation->donor_phone);
            if (strlen($digits) < 9) {
                continue;
            }
            $normalized = str_starts_with($digits, '0')
                ? '62' . substr($digits, 1)
                : $digits;

            if (! isset($unique[$normalized])) {
                $unique[$normalized] = [
                    'phone' => $normalized,
                    'name' => $donation->donor_name ?: 'Sahabat Kebaikan',
                ];
            }
        }

        return [collect(array_values($unique)), $periodLabel];
    }

    /**
     * Hapus kabar penyaluran dari database.
     */
    public function destroy(Article $article)
    {
        $title = $article->title;

        // Hapus file foto jika ada di disk public
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', "Kabar penyaluran '{$title}' berhasil dihapus.");
    }
}
