<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Kitab;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenulisDashboardController extends Controller
{
    /**
     * Constructor to apply authentication and Penulis role checks.
     */
    public function __construct()
    {
        $this->middleware('auth');
        
        // Custom middleware in constructor to protect writer-only endpoints
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            
            // Allow apply and submit-application for all authenticated users
            $allowedRoutes = [
                'penulis.apply',
                'penulis.apply.submit'
            ];
            
            if (in_array($request->route()->getName(), $allowedRoutes)) {
                return $next($request);
            }
            
            // Block non-writers for other endpoints
            if (!$user->is_penulis) {
                return redirect()->route('penulis.apply')
                    ->with('info', 'Anda harus terdaftar dan disetujui sebagai Penulis terlebih dahulu.');
            }
            
            return $next($request);
        });
    }

    /**
     * Show form for regular users to apply for the Penulis role.
     */
    public function apply()
    {
        $user = Auth::user();
        
        if ($user->is_penulis) {
            return redirect()->route('penulis.dashboard');
        }
        
        return view('penulis.apply', compact('user'));
    }

    /**
     * Process writer role application.
     */
    public function submitApplication(Request $request)
    {
        $user = Auth::user();
        
        if ($user->is_penulis) {
            return redirect()->route('penulis.dashboard');
        }

        $request->validate([
            'pendidikan_terakhir' => 'required|string|max:255',
            'biografi_singkat' => 'required|string|max:1000',
        ], [
            'pendidikan_terakhir.required' => 'Latar belakang pendidikan wajib diisi.',
            'biografi_singkat.required' => 'Biografi singkat wajib diisi untuk kredibilitas tulisan.',
        ]);

        $user->update([
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'biografi_singkat' => $request->biografi_singkat,
            'status_pengajuan' => 'pending',
        ]);

        // Log action in audit logs
        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('writer_application_submitted', $user, $user->id, null, [
                'pendidikan' => $request->pendidikan_terakhir
            ]);
        }

        return redirect()->route('penulis.apply')
            ->with('success', 'Permohonan Anda berhasil dikirim! Mohon tunggu persetujuan dari Administrator.');
    }

    /**
     * Show Penulis personal dashboard workspace.
     */
    public function index()
    {
        $user = Auth::user();
        
        $articles = Article::where('author_id', $user->id)
            ->with('kitab')
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch recent writer notifications
        $writerNotifications = \App\Models\WriterNotification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $unreadNotifCount = \App\Models\WriterNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('penulis.dashboard', compact('user', 'articles', 'writerNotifications', 'unreadNotifCount'));
    }

    /**
     * Show article editor workspace.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Fetch published kitabs so the writer can reference them
        $kitabs = Kitab::published()
            ->orderBy('judul', 'asc')
            ->get(['id_kitab', 'judul', 'penulis']);

        return view('penulis.editor', compact('user', 'kitabs'));
    }

    /**
     * Store new article.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:20',
            'kategori' => 'required|string|max:100',
            'kitab_id' => 'nullable|integer|exists:kitab,id_kitab',
            'referensi_halaman' => 'nullable|integer|min:1',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'action' => 'required|in:draft,submit',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Konten artikel wajib ditulis.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'content.min' => 'Isi artikel minimal berisi 20 karakter.',
        ]);

        // Generate unique slug
        $slug = Str::slug($request->title);
        $count = Article::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . Str::random(5);
        }

        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/articles'), $fileName);
            $thumbnailPath = 'uploads/articles/' . $fileName;
        }

        // Excerpt generator
        $excerpt = Str::limit(strip_tags($request->content), 180);

        $status = $request->action === 'submit' ? 'pending' : 'draft';

        $article = Article::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $excerpt,
            'author_id' => $user->id,
            'kitab_id' => $request->kitab_id,
            'referensi_halaman' => $request->referensi_halaman,
            'kategori' => $request->kategori,
            'thumbnail' => $thumbnailPath,
            'status' => $status,
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_created', $user, $user->id, null, [
                'article_id' => $article->id,
                'status' => $status
            ]);
        }

        $message = $status === 'pending' 
            ? 'Artikel Anda berhasil dikirim untuk tinjauan Admin!' 
            : 'Artikel berhasil disimpan sebagai draf.';

        return redirect()->route('penulis.dashboard')->with('success', $message);
    }

    /**
     * Show editor to edit an existing draft or rejected article.
     */
    public function edit($id)
    {
        $user = Auth::user();
        
        $article = Article::where('author_id', $user->id)
            ->whereIn('status', ['draft', 'rejected', 'pending']) // Allow edit if not published
            ->findOrFail($id);

        $kitabs = Kitab::published()
            ->orderBy('judul', 'asc')
            ->get(['id_kitab', 'judul', 'penulis']);

        return view('penulis.editor', compact('user', 'article', 'kitabs'));
    }

    /**
     * Update an existing article.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        
        $article = Article::where('author_id', $user->id)
            ->whereIn('status', ['draft', 'rejected', 'pending'])
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:20',
            'kategori' => 'required|string|max:100',
            'kitab_id' => 'nullable|integer|exists:kitab,id_kitab',
            'referensi_halaman' => 'nullable|integer|min:1',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'action' => 'required|in:draft,submit',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Konten artikel wajib ditulis.',
            'kategori.required' => 'Kategori wajib dipilih.',
        ]);

        // Generate unique slug if title changed
        $slug = $article->slug;
        if ($article->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = Article::where('slug', 'like', $slug . '%')->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . Str::random(5);
            }
        }

        // Handle thumbnail upload
        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            // Delete old file if exists
            if ($thumbnailPath && file_exists(public_path($thumbnailPath))) {
                @unlink(public_path($thumbnailPath));
            }
            
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/articles'), $fileName);
            $thumbnailPath = 'uploads/articles/' . $fileName;
        }

        $excerpt = Str::limit(strip_tags($request->content), 180);
        $status = $request->action === 'submit' ? 'pending' : 'draft';

        $article->update([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $excerpt,
            'kitab_id' => $request->kitab_id,
            'referensi_halaman' => $request->referensi_halaman,
            'kategori' => $request->kategori,
            'thumbnail' => $thumbnailPath,
            'status' => $status,
            // Keep reject reason on resubmit to let admin know it is a revised article and read previous feedback
            'reject_reason' => $article->reject_reason,
        ]);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_updated', $user, $user->id, null, [
                'article_id' => $article->id,
                'status' => $status
            ]);
        }

        $message = $status === 'pending' 
            ? 'Artikel Anda berhasil diperbarui dan dikirim untuk tinjauan Admin!' 
            : 'Artikel draf berhasil diperbarui.';

        return redirect()->route('penulis.dashboard')->with('success', $message);
    }

    /**
     * Delete an article.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $article = Article::where('author_id', $user->id)
            ->whereIn('status', ['draft', 'rejected', 'pending']) // Can delete if not published yet
            ->findOrFail($id);

        // Delete thumbnail file
        if ($article->thumbnail && file_exists(public_path($article->thumbnail))) {
            @unlink(public_path($article->thumbnail));
        }

        $article->delete();

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('article_deleted', $user, $user->id, null, [
                'article_title' => $article->title
            ]);
        }

        return redirect()->route('penulis.dashboard')->with('success', 'Artikel berhasil dihapus.');
    }
}
