<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Fetch list of published articles.
     */
    public function index(Request $request)
    {
        $query = Article::published()
            ->with([
                'author' => function ($q) {
                    $q->select('id', 'username', 'pendidikan_terakhir', 'biografi_singkat', 'profile_picture');
                },
                'kitab' => function ($q) {
                    $q->select('id_kitab', 'judul', 'penulis', 'cover');
                }
            ]);

        // Filter by category if provided
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // Search by title or content
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar artikel berhasil diambil',
            'data' => $articles
        ], 200);
    }

    /**
     * Fetch single published article by ID or Slug.
     */
    public function show($idOrSlug)
    {
        $query = Article::published()
            ->with([
                'author' => function ($q) {
                    $q->select('id', 'username', 'pendidikan_terakhir', 'biografi_singkat', 'profile_picture');
                },
                'kitab' => function ($q) {
                    $q->select('id_kitab', 'judul', 'penulis', 'cover');
                }
            ]);

        if (is_numeric($idOrSlug)) {
            $article = $query->where('id', $idOrSlug)->first();
        } else {
            $article = $query->where('slug', $idOrSlug)->first();
        }

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ], 404);
        }

        // Increment views count securely
        $article->increment('views');

        return response()->json([
            'success' => true,
            'message' => 'Detail artikel berhasil diambil',
            'data' => $article
        ], 200);
    }
}
