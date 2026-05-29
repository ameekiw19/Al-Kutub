<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\History;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\User;

class ApiAccountController extends Controller
{
    /**
     * Tampilan web (tetap pakai view)
     */
    public function edit()
    {
        $user = Auth::user();

        $kitabDibaca = History::where('user_id', $user->id)->count();
        $bookmark = Bookmark::where('user_id', $user->id)->count();
        $komentar = Comment::where('user_id', $user->id)->count();

        return view('AccountUser', compact('user', 'kitabDibaca', 'bookmark', 'komentar'));
    }

    /**
     * API: Get data account user lengkap (profile + statistik + aktivitas)
     * GET /api/account
     */
    public function getAccount(Request $request)
    {
        $user = $request->user();

        // Hitung statistik
        $totalKitabDibaca = History::where('user_id', $user->id)
            ->distinct('kitab_id')
            ->count('kitab_id');
        
        $totalBookmark = Bookmark::where('user_id', $user->id)
            ->where('bookmark_type', 'kitab')
            ->count();
        
        $totalKomentar = Comment::where('user_id', $user->id)->count();

        // Ambil riwayat baca terbaru (5 terakhir)
        $historyTerbaru = History::where('user_id', $user->id)
            ->with(['kitab:id_kitab,judul,cover,penulis'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($history) {
                return [
                    'id_kitab' => (int) ($history->kitab->id_kitab ?? 0),
                    'judul' => (string) ($history->kitab->judul ?? ''),
                    'penulis' => (string) ($history->kitab->penulis ?? ''),
                    'cover' => ($history->kitab->cover && $history->kitab->cover !== '') ? (string) url('cover/' . $history->kitab->cover) : '',
                    'last_read_at' => $history->last_read_at ? (string) $history->last_read_at->toIso8601String() : ''
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data akun berhasil diambil',
            'data' => [
                'profile' => [
                    'id' => (int) ($user->id ?? 0),
                    'username' => (string) ($user->username ?? 'Unknown'),
                    'email' => (string) ($user->email ?? ''),
                    'deskripsi' => (string) ($user->deskripsi ?? ''),
                    'role' => (string) ($user->role ?? 'user'),
                    'bergabung_sejak' => $user->created_at ? (string) $user->created_at->format('d M Y') : '',
                    'profile_picture' => ($user->profile_picture && $user->profile_picture !== '') ? (string) url('profile_pictures/' . $user->profile_picture) : '',
                ],
                'statistik' => [
                    'kitab_dibaca' => (int) ($totalKitabDibaca ?? 0),
                    'bookmark' => (int) ($totalBookmark ?? 0),
                    'komentar' => (int) ($totalKomentar ?? 0),
                ],
                'aktivitas_terbaru' => $historyTerbaru
            ]
        ], 200);
    }

    /**
     * API: Get riwayat baca lengkap
     * GET /api/account/history
     */
    public function getHistory(Request $request)
    {
        $user = $request->user();

        $history = History::where('user_id', $user->id)
            ->with(['kitab:id_kitab,judul,cover,penulis'])
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->map(function($history) {
                return [
                    'id_history' => (int) ($history->id ?? 0),
                    'kitab_id' => (int) ($history->kitab_id ?? 0),
                    'last_read_at' => $history->last_read_at ? (string) $history->last_read_at->toIso8601String() : '',
                    'current_page' => (int) ($history->current_page ?? 0),
                    'total_pages' => (int) ($history->total_pages ?? 0),
                    'kitab' => $history->kitab ? [
                        'id_kitab' => (int) ($history->kitab->id_kitab ?? 0),
                        'judul' => (string) ($history->kitab->judul ?? ''),
                        'penulis' => (string) ($history->kitab->penulis ?? ''),
                        'cover' => ($history->kitab->cover && $history->kitab->cover !== '') ? (string) url('cover/' . $history->kitab->cover) : '',
                    ] : []
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Riwayat baca berhasil diambil',
            'data' => $history
        ], 200);
    }

    /**
     * API: Get daftar bookmark
     * GET /api/account/bookmarks
     */
    public function getBookmarks(Request $request)
    {
        $user = $request->user();

        $bookmarks = Bookmark::where('user_id', $user->id)
            ->where('bookmark_type', 'kitab')
            ->with(['kitab:id_kitab,judul,cover,penulis'])
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->map(function($bookmark) {
                return [
                    'id_bookmark' => (int) ($bookmark->id_bookmark ?? 0),
                    'kitab_id' => (int) ($bookmark->id_kitab ?? 0),
                    'created_at' => $bookmark->created_at ? (string) $bookmark->created_at->toIso8601String() : '',
                    'kitab' => $bookmark->kitab ? [
                        'id_kitab' => (int) ($bookmark->kitab->id_kitab ?? 0),
                        'judul' => (string) ($bookmark->kitab->judul ?? ''),
                        'penulis' => (string) ($bookmark->kitab->penulis ?? ''),
                        'cover' => ($bookmark->kitab->cover && $bookmark->kitab->cover !== '') ? (string) url('cover/' . $bookmark->kitab->cover) : '',
                    ] : []
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Bookmark berhasil diambil',
            'data' => $bookmarks
        ], 200);
    }

    /**
     * API: Get semua komentar user
     * GET /api/account/comments
     */
    public function getComments(Request $request)
    {
        $user = $request->user();

        $comments = Comment::where('user_id', $user->id)
            ->with(['kitab:id_kitab,judul', 'user:id,username,profile_picture'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($comment) {
                return [
                    'id' => (int) ($comment->id ?? 0),
                    'isi_comment' => (string) ($comment->isi_comment ?? ''),
                    'created_at' => $comment->created_at ? (string) $comment->created_at->toIso8601String() : '',
                    'profile_picture' => ($comment->user && $comment->user->profile_picture && $comment->user->profile_picture !== '') ? (string) url('profile_pictures/' . $comment->user->profile_picture) : '',
                    'username' => (string) ($comment->user->username ?? 'Unknown'),
                    'kitab' => [
                        'id_kitab' => (int) ($comment->kitab->id_kitab ?? 0),
                        'judul' => (string) ($comment->kitab->judul ?? ''),
                    ]
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil diambil',
            'data' => $comments
        ], 200);
    }

    /**
     * API: Update profile user
     * PUT /api/account
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'deskripsi' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'remove_profile_picture' => 'nullable|boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $validated['password'] = bcrypt($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            
            // Create directory if not exists
            $uploadPath = public_path('profile_pictures');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Generate unique filename
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            
            // Move file
            $file->move($uploadPath, $filename);
            
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path('profile_pictures/' . $user->profile_picture))) {
                unlink(public_path('profile_pictures/' . $user->profile_picture));
            }

            $validated['profile_picture'] = $filename;
        } elseif ($request->boolean('remove_profile_picture')) {
            if ($user->profile_picture && file_exists(public_path('profile_pictures/' . $user->profile_picture))) {
                @unlink(public_path('profile_pictures/' . $user->profile_picture));
            }
            $validated['profile_picture'] = null;
        }

        unset($validated['remove_profile_picture']);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => [
                'profile' => [
                    'id' => (int) ($user->id ?? 0),
                    'username' => (string) ($user->username ?? 'Unknown'),
                    'email' => (string) ($user->email ?? ''),
                    'deskripsi' => (string) ($user->deskripsi ?? ''),
                    'role' => (string) ($user->role ?? 'user'),
                    'bergabung_sejak' => $user->created_at ? (string) $user->created_at->format('d M Y') : '',
                    'profile_picture' => ($user->profile_picture && $user->profile_picture !== '') ? (string) url('profile_pictures/' . $user->profile_picture) : '',
                ],
            ]
        ], 200);
    }

    /**
     * API: Logout user
     * POST /api/account/logout
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }
}