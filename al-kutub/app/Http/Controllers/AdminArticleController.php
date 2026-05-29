<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\Request;

class AdminArticleController extends Controller
{
    /**
     * Apply admin authentication and audit middleware.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin', 'audit']);
    }

    /**
     * Show list of pending writer applications.
     */
    public function reviewAuthors()
    {
        $pendingAuthors = User::where('status_pengajuan', 'pending')
            ->orderBy('updated_at', 'asc')
            ->get();

        $approvedAuthors = User::where('is_penulis', true)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.review_penulis', compact('pendingAuthors', 'approvedAuthors'));
    }

    /**
     * Approve writer role application.
     */
    public function approveAuthor(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_penulis' => true,
            'status_pengajuan' => 'approved',
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('writer_application_approved', auth()->user(), auth()->user()->id, null, [
                'user_id' => $user->id,
                'username' => $user->username
            ]);
        }

        // Notify the user using WriterNotification
        try {
            \App\Models\WriterNotification::notifyApplicationApproved($user);
        } catch (\Exception $e) {
            \Log::warning('Failed to send writer application approval notification: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Permohonan penulis {$user->username} berhasil disetujui!",
                'user' => $user
            ]);
        }

        return redirect()->back()->with('success', "Permohonan penulis {$user->username} berhasil disetujui!");
    }

    /**
     * Reject writer role application.
     */
    public function rejectAuthor(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_penulis' => false,
            'status_pengajuan' => 'rejected',
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('writer_application_rejected', auth()->user(), auth()->user()->id, null, [
                'user_id' => $user->id,
                'username' => $user->username
            ]);
        }

        // Notify the user using WriterNotification
        try {
            \App\Models\WriterNotification::notifyApplicationRejected($user);
        } catch (\Exception $e) {
            \Log::warning('Failed to send writer application rejection notification: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Permohonan penulis {$user->username} berhasil ditolak/dinonaktifkan."
            ]);
        }

        return redirect()->back()->with('success', "Permohonan penulis {$user->username} berhasil ditolak.");
    }

    /**
     * Show list of pending article submissions.
     */
    public function reviewArticles()
    {
        $pendingArticles = Article::where('status', 'pending')
            ->with(['author', 'kitab'])
            ->orderBy('created_at', 'asc')
            ->get();

        $publishedArticles = Article::where('status', 'published')
            ->with(['author', 'kitab'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.review_artikel', compact('pendingArticles', 'publishedArticles'));
    }

    /**
     * Show dedicated preview page for a single article review.
     */
    public function showReviewArticle(Request $request, $id)
    {
        $article = Article::with(['author', 'kitab'])->findOrFail($id);
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'article' => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'kategori' => $article->kategori,
                    'content' => $article->content,
                    'custom_author' => $article->custom_author,
                    'author_username' => $article->author->username,
                    'author_pendidikan' => $article->author->pendidikan_terakhir ?: 'Santri / Kontributor',
                    'author_biografi' => $article->author->biografi_singkat ?: 'Kajian ilmiah eksternal yang diunggah dan dirujuk langsung dari literatur ulama terpercaya.',
                    'created_at_formatted' => $article->created_at->locale('id')->isoFormat('dddd, D MMMM Y - H:i'),
                    'reject_reason' => $article->reject_reason,
                    'kitab' => $article->kitab ? [
                        'id' => $article->kitab->id_kitab,
                        'judul' => $article->kitab->judul,
                        'penulis' => $article->kitab->penulis,
                        'referensi_halaman' => $article->referensi_halaman,
                        'read_url' => route('kitab.read', ['id_kitab' => $article->kitab->id_kitab]) . '#page=' . ($article->referensi_halaman ?? 1)
                    ] : null
                ]
            ]);
        }
        
        return view('admin.show_review_artikel', compact('article'));
    }

    /**
     * Approve article and publish it.
     */
    public function approveArticle(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->update([
            'status' => 'published',
            'reject_reason' => null
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_approved', auth()->user(), auth()->user()->id, null, [
                'article_id' => $article->id,
                'title' => $article->title
            ]);
        }

        // Send notification to the writer
        try {
            \App\Models\WriterNotification::notifyApproved($article);
        } catch (\Exception $e) {
            \Log::warning('Failed to send writer notification: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Artikel '{$article->title}' berhasil disetujui dan diterbitkan!"
            ]);
        }

        return redirect()->back()->with('success', "Artikel '{$article->title}' berhasil disetujui dan diterbitkan!");
    }

    /**
     * Reject article submission with a reason.
     */
    public function rejectArticle(Request $request, $id)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:1000',
        ], [
            'reject_reason.required' => 'Alasan penolakan artikel wajib diisi agar penulis tahu apa yang harus diperbaiki.',
        ]);

        $article = Article::findOrFail($id);

        $article->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_rejected', auth()->user(), auth()->user()->id, null, [
                'article_id' => $article->id,
                'title' => $article->title,
                'reason' => $request->reject_reason
            ]);
        }

        // Send notification to the writer
        try {
            \App\Models\WriterNotification::notifyRejected($article, $request->reject_reason);
        } catch (\Exception $e) {
            \Log::warning('Failed to send writer notification: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Artikel '{$article->title}' ditolak dengan alasan revisi."
            ]);
        }

        return redirect()->back()->with('success', "Artikel '{$article->title}' ditolak dengan alasan revisi.");
    }

    /**
     * Show form for admin to upload their own article.
     */
    public function createArticle()
    {
        $kitabs = \App\Models\Kitab::orderBy('judul', 'asc')
            ->get(['id_kitab', 'judul', 'penulis']);

        return view('admin.create_artikel', compact('kitabs'));
    }

    /**
     * Store admin's custom uploaded article.
     */
    public function storeArticle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:20',
            'kategori' => 'required|string|max:100',
            'custom_author' => 'nullable|string|max:255',
            'kitab_id' => 'nullable|integer|exists:kitab,id_kitab',
            'referensi_halaman' => 'nullable|integer|min:1',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Konten artikel wajib ditulis.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'content.min' => 'Isi artikel minimal berisi 20 karakter.',
            'thumbnail.max' => 'Gambar sampul maksimal berukuran 2MB.',
        ]);

        // Generate unique slug
        $slug = \Illuminate\Support\Str::slug($request->title);
        $count = Article::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . \Illuminate\Support\Str::random(5);
        }

        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/articles'), $fileName);
            $thumbnailPath = 'uploads/articles/' . $fileName;
        }

        // Excerpt generator
        $excerpt = \Illuminate\Support\Str::limit(strip_tags($request->content), 180);

        // Admin uploads are published directly!
        $article = Article::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $excerpt,
            'author_id' => auth()->id(),
            'custom_author' => $request->custom_author,
            'kitab_id' => $request->kitab_id,
            'referensi_halaman' => $request->referensi_halaman,
            'kategori' => $request->kategori,
            'thumbnail' => $thumbnailPath,
            'status' => 'published', // Directly published
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('admin_article_created', auth()->user(), auth()->id(), null, [
                'article_id' => $article->id,
                'title' => $article->title
            ]);
        }

        return redirect()->route('admin.review.artikel')->with('success', 'Artikel berhasil diunggah dan langsung diterbitkan!');
    }

    /**
     * Delete an article.
     */
    public function destroy(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        // Delete thumbnail if exists
        if ($article->thumbnail && file_exists(public_path($article->thumbnail))) {
            unlink(public_path($article->thumbnail));
        }

        $articleTitle = $article->title;
        $article->delete();

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_deleted', auth()->user(), auth()->user()->id, null, [
                'article_id' => $article->id,
                'title' => $articleTitle
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Artikel '{$articleTitle}' berhasil dihapus!"
            ]);
        }

        return redirect()->back()->with('success', "Artikel '{$articleTitle}' berhasil dihapus!");
    }
}
