<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Kitab;
use App\Models\Comment;
use App\Models\Bookmark;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;
use App\Models\DownloadedKitab;
use App\Models\History;
use App\Models\User;
use App\Models\CategoryKatalog;
use App\Models\Discussion;
use App\Services\KitabTranscriptService;

class UserController extends Controller
{
    // 🏠 Halaman Home User
   public function HomeUser(Request $request)
    {
        if ($request->filled('search')) {
            return redirect()->route('search.kitab', ['search' => trim((string) $request->input('search'))]);
        }

        $search = $request->input('search');
        $kategoriFilter = $request->input('kategori');
        $penulisFilter = $request->input('penulis');
        $bahasaFilter = $request->input('bahasa');
        $sortFilter = $request->input('sort', 'newest');

        $query = Kitab::query();

        // 📌 filter kategori
        if ($kategoriFilter) {
            $query->where('kategori', $kategoriFilter);
        }

        // 📌 filter penulis
        if ($penulisFilter) {
            $query->where('penulis', $penulisFilter);
        }

        // 📌 filter bahasa
        if ($bahasaFilter) {
            $query->where('bahasa', $bahasaFilter);
        }

        // 🔍 filter search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                ->orWhere('penulis', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // 🔄 Sorting
        switch ($sortFilter) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('judul', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('judul', 'desc');
                break;
            case 'views':
                $query->orderBy('views', 'desc');
                break;
            case 'downloads':
                $query->orderBy('downloads', 'desc');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        // 📚 hasil kitab (dengan pagination)
        $kitab = $query->paginate(12)->withQueryString();

        // 💥 kitab populer
        $populer = Kitab::all()
            ->filter(fn($k) => is_array($k->viewed_by) && count($k->viewed_by) >= 2)
            ->sortByDesc(fn($k) => count($k->viewed_by))
            ->take(10);

        // ⭐ bookmark user
        $bookmarkedIds = auth()->check()
            ? Bookmark::where('user_id', auth()->id())
                ->where('bookmark_type', 'kitab')
                ->pluck('id_kitab')->toArray()
            : [];

        // 📖 Lanjutkan Membaca (History terakhir)
        $history = [];
        $rekomendasi = collect();
        if (auth()->check()) {
            $history = History::where('user_id', auth()->id())
                ->with('kitab')
                ->latest('last_read_at')
                ->take(5)
                ->get();

            // 📌 Rekomendasi: kategori dari history → rating tertinggi → views tertinggi
            $historyIds = $history->pluck('kitab_id')->filter()->unique()->values()->all();
            $kategoriDariHistory = $history->pluck('kitab.kategori')->filter()->unique()->values()->all();

            $rekomendasi = Kitab::query()
                ->when(count($kategoriDariHistory) > 0, function ($q) use ($kategoriDariHistory) {
                    $q->whereIn('kategori', $kategoriDariHistory);
                })
                ->when(count($historyIds) > 0, function ($q) use ($historyIds) {
                    $q->whereNotIn('id_kitab', $historyIds);
                })
                ->inRandomOrder()
                ->take(4)
                ->get();

            if ($rekomendasi->count() < 8) {
                $need = 8 - $rekomendasi->count();
                $excludeIds = $rekomendasi->pluck('id_kitab')->merge($historyIds)->unique()->all();
                $subSelect = '(SELECT COALESCE(AVG(rating), 0) FROM ratings WHERE ratings.id_kitab = kitab.id_kitab)';
                $topRated = Kitab::query()
                    ->selectRaw("kitab.*, {$subSelect} as avg_rating")
                    ->when(count($excludeIds) > 0, fn($q) => $q->whereNotIn('kitab.id_kitab', $excludeIds))
                    ->orderByRaw("{$subSelect} DESC")
                    ->take($need)
                    ->get();

                $rekomendasi = $rekomendasi->merge($topRated);
            }

            if ($rekomendasi->count() < 8) {
                $excludeIds = $rekomendasi->pluck('id_kitab')->merge($historyIds)->unique()->all();
                $topViews = Kitab::whereNotIn('id_kitab', $excludeIds)
                    ->orderByDesc('views')
                    ->take(8 - $rekomendasi->count())
                    ->get();
                $rekomendasi = $rekomendasi->merge($topViews);
            }

            $rekomendasi = $rekomendasi->unique('id_kitab')->take(8);
        } else {
            // Guest: top rating + top views
            $subSelect = '(SELECT COALESCE(AVG(rating), 0) FROM ratings WHERE ratings.id_kitab = kitab.id_kitab)';
            $rekomendasi = Kitab::query()
                ->selectRaw("kitab.*, {$subSelect} as avg_rating")
                ->orderByRaw("{$subSelect} DESC")
                ->orderByDesc('kitab.views')
                ->take(8)
                ->get();
        }

        // 📊 Statistik Dashboard (Pindahkan dari Blade ke Controller)
        $totalBooks = Kitab::count();
        try {
            $totalCategories = CategoryKatalog::where('is_active', true)->count();
            if ($totalCategories === 0) {
                $totalCategories = Kitab::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori');
            }
        } catch (\Throwable $e) {
            $totalCategories = Kitab::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori');
        }
        // Gunakan total views sebagai "Pembaca" agar sesuai dengan tampilan 4K di screenshot
        $totalReaders = Kitab::sum('views') ?: 0;

        // ⭐ Kitab Favorit (Minimal 6 user sudah selesai baca 98% - 100%)
        // Logika: Kitab yang paling banyak diselesaikan oleh komunitas
        $kitabFavoritIds = History::select('kitab_id')
            ->where('total_pages', '>', 0)
            ->whereRaw('(current_page * 100.0 / total_pages) >= 98')
            ->groupBy('kitab_id')
            ->havingRaw('COUNT(DISTINCT user_id) >= 6')
            ->pluck('kitab_id');

        $kitabFavorit = Kitab::whereIn('id_kitab', $kitabFavoritIds)
            ->take(10)
            ->get();

        // 🌟 Kitab Unggulan (Minimal beberapa user telah membaca sampai 98% - 100%)
        // Logika: Kitab yang paling banyak diselesaikan (98% - 100%) oleh komunitas
        $featuredId = History::select('kitab_id')
            ->where('total_pages', '>', 0)
            ->whereRaw('(current_page * 100.0 / total_pages) >= 98')
            ->groupBy('kitab_id')
            ->orderByRaw('COUNT(DISTINCT user_id) DESC')
            ->value('kitab_id');

        $featuredKitab = null;
        if ($featuredId) {
            $featuredKitab = Kitab::find($featuredId);
        }

        // Fallback jika tidak ada kitab yang diselesaikan oleh user, ambil yang paling populer (views terbanyak)
        if (!$featuredKitab) {
            $featuredKitab = Kitab::published()->orderByDesc('views')->first();
            if (!$featuredKitab) {
                $featuredKitab = Kitab::orderByDesc('views')->first();
            }
        }

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html' => view('partials.kitab_list', compact('kitab', 'bookmarkedIds'))->render(),
                'pagination' => $kitab->links()->render(),
            ]);
        }

        return view('HomeUser', compact(
            'kitab',
            'populer',
            'bookmarkedIds',
            'kategoriFilter',
            'history',
            'rekomendasi',
            'totalBooks',
            'totalCategories',
            'totalReaders',
            'kitabFavorit',
            'featuredKitab'
        ));
    }


    public function searchAjax(Request $request)
    {
        $search = $request->get('query');

        $results = Kitab::where('judul', 'like', "%{$search}%")
            ->orWhere('penulis', 'like', "%{$search}%")
            ->take(5)
            ->get(['id_kitab', 'judul', 'penulis', 'cover'])
            ->map(function ($item) {
                return [
                    'id_kitab' => (int) ($item->id_kitab ?? 0),
                    'judul' => (string) ($item->judul ?? ''),
                    'penulis' => (string) ($item->penulis ?? ''),
                    'cover' => ($item->cover && $item->cover !== '') ? (string) url('cover/' . $item->cover) : ''
                ];
            });

        return response()->json($results);
    }


    // Filter kategori khusus
    public function FilterKategori($kategori)
    {
        $kitab = Kitab::where('kategori', $kategori)->latest()->paginate(12)->withQueryString();
        $kategoriList = Kitab::select('kategori')->distinct()->pluck('kategori');

        // 💥 ambil 10 kitab populer juga
        $populer = Kitab::all()
                    ->filter(fn($k) => is_array($k->viewed_by) && count($k->viewed_by) >= 2)
                    ->sortByDesc(fn($k) => count($k->viewed_by))
                    ->take(10);

        $bookmarkedIds = auth()->check()
            ? Bookmark::where('user_id', auth()->id())->where('bookmark_type', 'kitab')->pluck('id_kitab')->toArray()
            : [];
        $history = [];
        $rekomendasi = collect();
        if (auth()->check()) {
            $history = History::where('user_id', auth()->id())->with('kitab')->latest('last_read_at')->take(5)->get();
        }

        return view('HomeUser', [
            'kitab' => $kitab,
            'kategori' => $kategoriList,
            'selectedKategori' => $kategori,
            'populer' => $populer,
            'bookmarkedIds' => $bookmarkedIds,
            'history' => $history,
            'rekomendasi' => $rekomendasi,
        ]);
    }


    // 🧐 View kitab detail
    public function view(KitabTranscriptService $transcriptService, $id_kitab)
    {
        $kitab = Kitab::findOrFail($id_kitab);
        $user_id = Auth::id();

        // pastikan viewed_by adalah array
        $viewedBy = $kitab->viewed_by;
        if (is_string($viewedBy)) {
            $viewedBy = json_decode($viewedBy, true);
        }
        $viewedBy = is_array($viewedBy) ? $viewedBy : [];

        if (!in_array($user_id, $viewedBy)) {
            $viewedBy[] = $user_id;
            $kitab->viewed_by = $viewedBy;
            $kitab->increment('views'); // auto update DB 
            $kitab->save(); // simpan updated array viewed_by
        }

        // ✨ Simpan ke history bacaan
        $readingProgress = null;
        if ($user_id) {
            $readingProgress = \App\Models\History::updateOrCreate(
                [
                    'user_id' => $user_id,
                    'kitab_id' => $id_kitab
                ],
                [
                    'last_read_at' => now()
                ]
            );
        }

        $related = Kitab::where('kategori', $kitab->kategori)
                        ->where('id_kitab', '!=', $id_kitab)
                        ->take(3)
                        ->get();

        $komentar = Comment::where('id_kitab', $id_kitab)
                        ->with('user')
                        ->latest()
                        ->get();

        $ratingsByUser = Rating::where('id_kitab', $id_kitab)
            ->pluck('rating', 'user_id');

        $komentar->transform(function ($comment) use ($ratingsByUser) {
            $comment->setAttribute('user_rating', (int) ($ratingsByUser[$comment->user_id] ?? 0));
            return $comment;
        });

        $isBookmarked = false;
        $userRating = 0;

        if ($user_id) {
            $isBookmarked = Bookmark::where('user_id', $user_id)
                ->where('id_kitab', $id_kitab)
                ->exists();
            
            $rating = Rating::where('user_id', $user_id)
                ->where('id_kitab', $id_kitab)
                ->first();
            $userRating = $rating ? $rating->rating : 0;
        }

        $averageRating = $kitab->averageRating();
        $ratingsCount = $kitab->ratingsCount();
        $transcriptPayload = $transcriptService->buildPayload($kitab);

        $discussions = \App\Models\Discussion::where('id_kitab', $id_kitab)
            ->with(['user', 'replies.user'])
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->get();

        return view('ViewKitab', compact('kitab', 'related', 'komentar', 'isBookmarked', 'userRating', 'averageRating', 'ratingsCount', 'transcriptPayload', 'readingProgress', 'discussions'));
    }

    /**
     * Halaman khusus Halaqah diskusi per kitab (UI chat).
     */
    public function halaqah(Request $request, $id_kitab)
    {
        $kitab = Kitab::findOrFail($id_kitab);

        $discussions = Discussion::where('id_kitab', $id_kitab)
            ->with(['user', 'replies.user'])
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->get();

        $activeId = $request->query('t');
        if ($activeId && !$discussions->contains('id_discussion', (int) $activeId)) {
            $activeId = null;
        }
        if (!$activeId && $discussions->isNotEmpty()) {
            $activeId = $discussions->first()->id_discussion;
        }

        $activeDiscussion = $activeId
            ? $discussions->firstWhere('id_discussion', (int) $activeId)
            : null;

        return view('HalaqahKitab', compact('kitab', 'discussions', 'activeDiscussion'));
    }

    /**
     * Satu thread Halaqah sebagai JSON (ganti topik tanpa reload penuh).
     */
    public function halaqahThreadJson(Request $request, $id_kitab, $id_discussion)
    {
        Kitab::findOrFail($id_kitab);

        $d = Discussion::where('id_kitab', $id_kitab)
            ->where('id_discussion', (int) $id_discussion)
            ->with(['user', 'replies.user'])
            ->firstOrFail();

        $uid = (int) Auth::id();

        $userPayload = function ($user) {
            return [
                'username' => (string) ($user->username ?? ''),
                'profile_picture' => ($user->profile_picture && $user->profile_picture !== '') ? (string) url('profile_pictures/' . $user->profile_picture) : '',
            ];
        };

        return response()->json([
            'discussion' => [
                'id_discussion' => $d->id_discussion,
                'title' => $d->title,
                'content' => $d->content,
                'created_human' => $d->created_at->diffForHumans(),
                'created_display' => $d->created_at->format('d M Y, H:i'),
                'participants_count' => $d->participants_count,
                'user' => $userPayload($d->user),
            ],
            'replies' => $d->replies->map(function ($r) use ($userPayload, $uid) {
                return [
                    'id_reply' => $r->id_reply,
                    'content' => $r->content,
                    'created_human' => $r->created_at->diffForHumans(),
                    'user' => $userPayload($r->user),
                    'is_me' => (int) $r->user_id === $uid,
                ];
            })->values(),
        ]);
    }

    /**
     * Halaman hasil pencarian kitab (GET terpisah, tanpa filter beranda).
     */
    public function searchKitab(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        if ($search === '') {
            return redirect()->route('home');
        }

        $query = Kitab::query()->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
                ->orWhere('penulis', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
        });

        $kitab = $query->latest()->paginate(18)->withQueryString();

        $bookmarkedIds = Auth::check()
            ? Bookmark::where('user_id', Auth::id())
                ->where('bookmark_type', 'kitab')
                ->pluck('id_kitab')->toArray()
            : [];

        return view('SearchKitab', compact('kitab', 'bookmarkedIds', 'search'));
    }

    // Simpan komentar baru (AJAX)
    public function store(Request $request, $id_kitab)
    {
        $request->validate([
            'isi_komentar' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);
        $kitab = Kitab::findOrFail($id_kitab);

        $comment = Comment::create([
            'id_kitab' => $id_kitab,
            'user_id' => Auth::id(),
            'isi_comment' => $request->isi_komentar,
        ]);

        // Sinkronkan rating dari form komentar agar nilainya konsisten.
        $userRating = 0;
        $ratingValue = $request->filled('rating') ? (int) $request->input('rating') : null;
        if ($ratingValue !== null) {
            Rating::updateOrCreate(
                ['user_id' => Auth::id(), 'id_kitab' => $id_kitab],
                ['rating' => $ratingValue]
            );
            $userRating = $ratingValue;
        } else {
            $existingRating = Rating::where('user_id', Auth::id())
                ->where('id_kitab', $id_kitab)
                ->first();
            $userRating = $existingRating ? (int) $existingRating->rating : 0;
        }

        if (!($request->ajax() || $request->expectsJson())) {
            return redirect()
                ->route('kitab.view', $id_kitab)
                ->with('success', 'Ulasan berhasil dikirim.');
        }

        // Generate avatar HTML with profile picture or initial
        $avatarHtml = '';
        if ($comment->user && $comment->user->profile_picture && $comment->user->profile_picture !== '') {
            $avatarHtml = '<img src="' . (string) url('profile_pictures/' . $comment->user->profile_picture) . '" alt="' . ($comment->user->username ?? 'User') . '" class="comment-avatar-img">';
        } else {
            $username = $comment->user ? ($comment->user->username ?? 'U') : 'U';
            $avatarHtml = '<span class="comment-avatar-initial">' . (string) strtoupper(substr($username, 0, 1)) . '</span>';
        }

        return response()->json([
            'success' => true,
            'comment' => [
                'username' => (string) ($comment->user->username ?? 'Unknown'),
                'avatar' => $avatarHtml,
                'text' => (string) ($comment->isi_comment ?? ''),
                'date' => $comment->created_at ? (string) $comment->created_at->diffForHumans() : '',
                'rating' => (int) ($userRating ?? 0),
            ],
            'myRating' => (int) ($userRating ?? 0),
            'averageRating' => (float) ($kitab->averageRating() ?? 0),
            'ratingsCount' => (int) ($kitab->ratingsCount() ?? 0),
        ]);
    }

    // Fetch comments untuk real-time updates
    public function fetchComments($id_kitab)
    {
        $ratingsByUser = Rating::where('id_kitab', $id_kitab)
            ->pluck('rating', 'user_id');

        $comments = Comment::where('id_kitab', $id_kitab)
            ->with(['user', 'kitab'])
            ->latest()
            ->get()
            ->map(function ($comment) use ($ratingsByUser) {
                // Generate avatar HTML with profile picture or initial
                $avatarHtml = '';
                if ($comment->user && $comment->user->profile_picture && $comment->user->profile_picture !== '') {
                    $avatarHtml = '<img src="' . (string) url('profile_pictures/' . $comment->user->profile_picture) . '" alt="' . ($comment->user->username ?? 'User') . '" class="comment-avatar-img">';
                } else {
                    $username = $comment->user ? ($comment->user->username ?? 'U') : 'U';
                    $avatarHtml = '<span class="comment-avatar-initial">' . (string) strtoupper(substr($username, 0, 1)) . '</span>';
                }

                return [
                    'id' => (int) ($comment->id_comment ?? 0),
                    'username' => (string) ($comment->user->username ?? 'Unknown'),
                    'avatar' => $avatarHtml,
                    'text' => (string) ($comment->isi_comment ?? ''),
                    'date' => $comment->created_at ? (string) $comment->created_at->diffForHumans() : '',
                    'rating' => (int) ($ratingsByUser[$comment->user_id] ?? 0),
                    'created_at' => $comment->created_at ? (string) $comment->created_at->toISOString() : '',
                ];
            });

        return response()->json([
            'success' => true,
            'comments' => $comments,
            'total' => $comments->count(),
        ]);
    }

    public function download($id_kitab)
    {
        $kitab = Kitab::findOrFail($id_kitab);

        if (filter_var($kitab->file_pdf, FILTER_VALIDATE_URL)) {
            // 📥 Catat Download
            if (Auth::check()) {
                \App\Models\DownloadLog::create([
                    'kitab_id' => $id_kitab,
                    'user_id' => Auth::id(),
                ]);
            }

            // Increment download count di kitab
            $kitab->increment('downloads');

            return redirect()->away($kitab->file_pdf);
        }

        $path = public_path('pdf/' . $kitab->file_pdf);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // 📥 Catat Download
        if (Auth::check()) {
             \App\Models\DownloadedKitab::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'kitab_id' => $id_kitab
                ],
                [
                    'file_path' => 'pdf/' . $kitab->file_pdf,
                    'file_size' => filesize($path),
                    'downloaded_at' => now(),
                    'last_accessed_at' => now(),
                    'is_cached' => false,
                    'device_info' => json_encode(['agent' => request()->header('User-Agent')])
                ]
            );
        }

        // Increment download count di kitab
        $kitab->increment('downloads');
        
        \App\Models\DownloadLog::create([
            'kitab_id' => $id_kitab,
            'user_id' => Auth::id() ?: null,
        ]);

        return response()->download($path, $kitab->judul . '.pdf');
    }

    // ⭐ Rate Kitab (Web)
    public function rate(Request $request, $id_kitab)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $kitab = Kitab::findOrFail($id_kitab);
        
        // Update user rating
        $ratingValue = (int) $request->input('rating');
        $rating = Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'id_kitab' => $id_kitab],
            ['rating' => $ratingValue]
        );

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas penilaian Anda!',
            'myRating' => $rating->rating,
            'averageRating' => $kitab->averageRating(),
            'ratingsCount' => $kitab->ratingsCount(),
        ]);
    }

    // ⭐ Bantuan - FAQ
    public function faq()
    {
        return view('help.faq');
    }

    // ⭐ Bantuan - Kontak
    public function kontak()
    {
        return view('help.kontak');
    }

    // ⭐ Bantuan - Kebijakan Privasi
    public function kebijakanPrivasi()
    {
        return view('help.kebijakan');
    }
}
