<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kitab;
use App\Models\Bookmark;
use App\Models\CategoryKatalog;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = CategoryKatalog::getKatalogFilterSlugs();

        $kitab = Kitab::latest()->paginate(12)->withQueryString();

        $bahasaList = Kitab::query()
            ->whereNotNull('bahasa')
            ->where('bahasa', '!=', '')
            ->distinct()
            ->orderBy('bahasa')
            ->pluck('bahasa');

        $bookmarkedIds = [];
        if (auth()->check()) {
            $bookmarkedIds = Bookmark::where('user_id', auth()->id())
                ->where('bookmark_type', 'kitab')
                ->pluck('id_kitab')
                ->toArray();
        }

        return view('Kategori', compact('kategori', 'kitab', 'bahasaList', 'bookmarkedIds'));
    }

    public function filter(Request $request)
    {
        $query = Kitab::query();

        $kategori = $request->input('kategori');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $bahasa = $request->input('bahasa');
        if ($bahasa) {
            $b = trim((string) $bahasa);
            $query->whereRaw('LOWER(TRIM(bahasa)) = ?', [strtolower($b)]);
        }

        $qSearch = trim((string) $request->input('q', ''));
        if ($qSearch !== '') {
            $query->where(function ($q) use ($qSearch) {
                $q->where('judul', 'like', '%'.$qSearch.'%')
                    ->orWhere('penulis', 'like', '%'.$qSearch.'%');
            });
        }

        $penulis = trim((string) $request->input('penulis', ''));
        if ($penulis !== '') {
            $query->where('penulis', 'like', '%'.$penulis.'%');
        }

        $sort = $request->input('sort', 'newest');
        switch ($sort) {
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

        $perPage = min(max((int) $request->input('per_page', 12), 6), 48);
        $kitabPaginator = $query->paginate($perPage)->appends(
            $request->only(['kategori', 'bahasa', 'q', 'penulis', 'sort', 'per_page'])
        );

        $bookmarkedIds = [];
        if (auth()->check()) {
            $bookmarkedIds = Bookmark::where('user_id', auth()->id())
                ->where('bookmark_type', 'kitab')
                ->pluck('id_kitab')
                ->toArray();
        }

        return response()->json([
            'kitab' => $kitabPaginator->items(),
            'bookmarkedIds' => $bookmarkedIds,
            'pagination_html' => $kitabPaginator->onEachSide(1)->links()->render(),
        ]);
    }

    public function toggleBookmark($id_kitab)
    {
        if (! Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = Auth::id();

        $existing = Bookmark::where('user_id', $userId)
            ->where('id_kitab', $id_kitab)
            ->where('bookmark_type', 'kitab')
            ->first();

        if ($existing) {
            $existing->delete();

            return response()->json(['status' => 'removed']);
        }

        Bookmark::create([
            'user_id' => $userId,
            'id_kitab' => $id_kitab,
            'bookmark_type' => 'kitab',
        ]);

        return response()->json(['status' => 'added']);
    }

    // 👁️ Increment view count
    public function incrementView($id_kitab)
    {
        $kitab = Kitab::where('id_kitab', $id_kitab)->firstOrFail();
        
        // Increment views
        $kitab->increment('views');
        
        // Track unique viewers jika user login
        if (Auth::check()) {
            $userId = Auth::id();
            $viewedBy = $kitab->viewed_by;
            if (is_string($viewedBy)) {
                $viewedBy = json_decode($viewedBy, true);
            }
            $viewedBy = is_array($viewedBy) ? $viewedBy : [];
            
            // Tambahkan user ID jika belum ada
            if (!in_array($userId, $viewedBy)) {
                $viewedBy[] = $userId;
                $kitab->viewed_by = $viewedBy;
                $kitab->save();
            }
        }
        
        return response()->json([
            'success' => true,
            'views' => $kitab->views
        ]);
    }
}