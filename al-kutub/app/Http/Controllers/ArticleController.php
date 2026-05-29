<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of all published articles.
     */
    public function index(Request $request)
    {
        $query = Article::published()->with(['author', 'kitab']);

        // Optional category filtering
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Optional search filtering
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->orderBy('created_at', 'desc')->paginate(9);

        // Fetch distinct categories for filter buttons
        $categories = Article::published()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        $user = Auth::user();

        return view('artikel_index', compact('articles', 'categories', 'user'));
    }

    /**
     * Display the specified article.
     */
    public function show($slug)
    {
        $article = Article::published()
            ->with(['author', 'kitab', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views safely without triggering timestamp updates
        $article->timestamps = false;
        $article->increment('views');
        $article->timestamps = true;

        // Fetch related articles (same category, excluding current) - Limit 5 (3-5 articles)
        $relatedArticles = Article::published()
            ->where('kategori', $article->kategori)
            ->where('id', '!=', $article->id)
            ->limit(5)
            ->get();

        return view('artikel_show', compact('article', 'relatedArticles'));
    }

    /**
     * Store a comment for the article.
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ], [
            'content.required' => 'Isi komentar tidak boleh kosong.',
            'content.min' => 'Komentar minimal berisi 3 karakter.',
            'content.max' => 'Komentar maksimal berisi 1000 karakter.',
        ]);

        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda harus masuk log terlebih dahulu untuk menulis komentar.'], 401);
            }
            return redirect()->back()->with('error', 'Anda harus masuk log terlebih dahulu untuk menulis komentar.');
        }

        $comment = \App\Models\ArticleComment::create([
            'article_id' => $id,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        // Load the user relationship
        $comment->load('user');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar Anda berhasil ditambahkan!',
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created_at_human' => $comment->created_at->diffForHumans(),
                    'user' => [
                        'id' => $comment->user->id,
                        'username' => $comment->user->username,
                        'profile_picture_url' => $comment->user->profile_picture ? url('profile_pictures/' . $comment->user->profile_picture) : null,
                        'initial' => strtoupper(substr($comment->user->username, 0, 1)),
                    ],
                    'is_owner' => true,
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Komentar Anda berhasil ditambahkan!');
    }

    /**
     * Delete a comment for the article.
     */
    public function destroyComment(Request $request, $id)
    {
        $comment = \App\Models\ArticleComment::findOrFail($id);

        if (!auth()->check() || (auth()->id() !== $comment->user_id && strtolower((string) auth()->user()->role) !== 'admin')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus komentar ini.'], 403);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk menghapus komentar ini.');
        }

        $comment->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dihapus.'
            ]);
        }

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
