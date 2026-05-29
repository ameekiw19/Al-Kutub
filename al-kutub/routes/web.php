<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminKitabController;
use App\Http\Controllers\Register;
use App\Http\Controllers\Login;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\KitabReaderController;
use App\Http\Controllers\ReadingInsightsController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\AdminDiscussionController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

if (app()->environment('local')) {
    Route::get('/phpinfo', function () {
        phpinfo();
    });
}

// ================= API Documentation =================
Route::get('/api/documentation', function () {
    return view('api-docs');
})->name('api.documentation');

// Root URL → Landing Page
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return redirect($user->role === 'admin' ? '/admin/home' : '/home');
    }
    
    // Fetch popular books from database
    $popularBooks = \App\Models\Kitab::published()
        ->orderBy('views', 'desc')
        ->limit(4)
        ->get(['id_kitab', 'judul', 'penulis', 'kategori', 'cover']);
    
    // Get statistics from database
    $stats = [
        'total_books' => \App\Models\Kitab::published()->count(),
        'total_users' => \App\Models\User::count(),
        'total_categories' => \App\Models\Kitab::published()->distinct('kategori')->count('kategori'),
        'total_languages' => \App\Models\Kitab::published()->distinct('bahasa')->count('bahasa'),
    ];
    
    return view('LandingPage', compact('popularBooks', 'stats'));
});

// ================= Password Reset (Web) =================
Route::get('/forgot-password', [App\Http\Controllers\PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [App\Http\Controllers\PasswordResetController::class, 'resetPassword'])->name('password.update');

//AUTH

// ================= Register =================
Route::get('register', [Register::class, 'register'])->name('register');
Route::post('register/action', [Register::class, 'actionregister'])->name('register.action');

// ================= Login =================
Route::get('login', [Login::class, 'login'])->name('login');
Route::post('login/action', [Login::class, 'actionlogin'])->name('login.action');

    // Logout
Route::get('/logout', [Login::class, 'actionlogout'])->middleware('auth')->name('logout');

// ================= 2FA Routes =================
Route::middleware(['auth'])->group(function () {
    Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('2fa.setup');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::get('/2fa/manage', [TwoFactorController::class, 'showManage'])->name('2fa.manage');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
    Route::post('/2fa/regenerate-backup-codes', [TwoFactorController::class, 'regenerateBackupCodes'])->name('2fa.regenerate-backup-codes');

    // ================== WRITER/PENULIS ROUTES ==================
    Route::prefix('penulis')->group(function () {
        Route::get('/daftar', [\App\Http\Controllers\PenulisDashboardController::class, 'apply'])->name('penulis.apply');
        Route::post('/daftar', [\App\Http\Controllers\PenulisDashboardController::class, 'submitApplication'])->name('penulis.apply.submit');
        Route::get('/dashboard', [\App\Http\Controllers\PenulisDashboardController::class, 'index'])->name('penulis.dashboard');
        Route::get('/artikel/tambah', [\App\Http\Controllers\PenulisDashboardController::class, 'create'])->name('penulis.artikel.create');
        Route::post('/artikel/tambah', [\App\Http\Controllers\PenulisDashboardController::class, 'store'])->name('penulis.artikel.store');
        Route::get('/artikel/{id}/edit', [\App\Http\Controllers\PenulisDashboardController::class, 'edit'])->name('penulis.artikel.edit');
        Route::post('/artikel/{id}/edit', [\App\Http\Controllers\PenulisDashboardController::class, 'update'])->name('penulis.artikel.update');
        Route::delete('/artikel/{id}', [\App\Http\Controllers\PenulisDashboardController::class, 'destroy'])->name('penulis.artikel.destroy');
        
        // Writer Notifications
        Route::post('/notifications/read-all', function () {
            \App\Models\WriterNotification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
            return redirect()->back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
        })->name('penulis.notifications.read');
    });
});

Route::get('/2fa/verify', [TwoFactorController::class, 'showVerification'])->name('2fa.verify');
Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify.post');

// ================= Google OAuth Routes =================
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// ================= Email Verification Routes =================
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify.public');
Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

// ================== ADMIN ROUTE ==================
Route::middleware(['auth', 'role:admin', 'audit'])->prefix('admin')->group(function () {
    Route::get('home', [AdminController::class, 'HomeAdmin'])->name('admin.home');
    
    // AJAX Kitab Form
    Route::get('tambah-kitab-ajax', function() {
        return view('TambahKitabAjax');
    })->name('admin.tambah-kitab-ajax');
    
    // Dashboard Analytics
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('dashboard/stats/overview', [DashboardController::class, 'getOverviewStats']);
    Route::get('dashboard/stats/user-registration', [DashboardController::class, 'getUserRegistrationData']);
    Route::get('dashboard/stats/kitab-views', [DashboardController::class, 'getKitabViewsData']);
    Route::get('dashboard/stats/popular-kitabs', [DashboardController::class, 'getPopularKitabs']);
    Route::get('dashboard/stats/category-distribution', [DashboardController::class, 'getCategoryDistribution']);
    Route::get('dashboard/stats/user-activity', [DashboardController::class, 'getUserActivityData']);
    Route::get('dashboard/stats/reading-stats', [DashboardController::class, 'getReadingStats']);
    Route::get('dashboard/stats/top-downloads', [DashboardController::class, 'getTopDownloadedKitabs']);
    Route::get('dashboard/stats/downloads-trend', [DashboardController::class, 'getDownloadsTrend']);
    Route::get('dashboard/stats/engagement', [DashboardController::class, 'getEngagementMetrics']);
    Route::get('dashboard/export', [DashboardController::class, 'exportData']);
    Route::post('dashboard/clear-cache', [DashboardController::class, 'clearCache']);

    // Manajemen Kategori
    Route::get('categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('categories/{id}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('categories/{id}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Manajemen Kitab (canonical routes)
    Route::get('kitab', [AdminKitabController::class, 'CRUDAdmin'])->name('admin.kitab.index');
    Route::get('kitab/create', [AdminKitabController::class, 'TambahKitab'])->name('admin.kitab.create');
    Route::post('kitab', [AdminKitabController::class, 'AddKitab'])->name('admin.kitab.store');
    Route::get('kitab/{id_kitab}/edit', [AdminKitabController::class, 'EditKitab'])->name('admin.kitab.edit');
    Route::post('kitab/{id_kitab}', [AdminKitabController::class, 'UpdateKitab'])->name('admin.kitab.update');
    Route::delete('kitab/{id_kitab}', [AdminKitabController::class, 'DeleteKitab'])->name('admin.kitab.destroy');
    Route::post('kitab/bulk-delete', [AdminKitabController::class, 'bulkDelete'])->name('admin.kitab.bulk-delete');
    Route::get('kitab/bulk-export', [AdminKitabController::class, 'bulkExport'])->name('admin.kitab.bulk-export');
    Route::post('kitab/{id_kitab}/import-transcript', [AdminKitabController::class, 'importTranscript'])->name('admin.kitab.import-transcript');
    Route::post('kitab/bulk-import-transcripts', [AdminKitabController::class, 'bulkImportTranscripts'])->name('admin.kitab.bulk-import-transcripts');

    // Manajemen Kitab (legacy routes kept for backward compatibility)
    Route::get('manejemenkitab', [AdminKitabController::class, 'CRUDAdmin'])->name('admin.kitab.legacy-index');
    Route::get('tambahkitab', [AdminKitabController::class, 'TambahKitab'])->name('admin.kitab.legacy-create');
    Route::post('addkitab', [AdminKitabController::class, 'AddKitab'])->name('admin.kitab.addkitab');
    Route::get('editkitab/{id_kitab}', [AdminKitabController::class, 'EditKitab'])->name('admin.kitab.legacy-edit');
    Route::post('updatekitab/{id_kitab}', [AdminKitabController::class, 'UpdateKitab'])->name('admin.updatekitab');
    Route::delete('deletekitab/{id_kitab}', [AdminKitabController::class, 'DeleteKitab'])->name('admin.deletekitab');

    // Detail Kitab
    Route::get('kitab/{id_kitab}', [AdminController::class, 'Kitab'])->name('admin.kitab.show');

    // Manajemen User (canonical + legacy)
    Route::get('users', [AdminController::class, 'manajemenUser'])->name('admin.users.index');
    Route::get('manejemenuser', [AdminController::class, 'manajemenUser'])->name('admin.users.legacy-index');
    Route::delete('delete-user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
    Route::post('update-user-role/{id}', [AdminController::class, 'updateUserRole'])->name('admin.update-user-role');

    // Notifikasi Manual (Broadcast)
    Route::get('notifications', [AdminController::class, 'NotificationForm'])->name('admin.notifications');
    Route::post('notifications/send', [AdminController::class, 'sendBroadcast'])->name('admin.notifications.send');

    // Manajemen Komentar & Saran
    Route::get('comments', [AdminController::class, 'comments'])->name('admin.comments');
    Route::delete('delete-comment/{id}', [AdminController::class, 'deleteComment'])->name('admin.comments.delete');

    // Manajemen Diskusi (Halaqah)
    Route::get('discussions', [AdminDiscussionController::class, 'index'])->name('admin.discussions.index');
    Route::get('discussions/{id}', [AdminDiscussionController::class, 'show'])->name('admin.discussions.show');
    Route::post('discussions/{id}/toggle-pin', [AdminDiscussionController::class, 'togglePin'])->name('admin.discussions.toggle-pin');
    Route::delete('discussions/{id}', [AdminDiscussionController::class, 'destroy'])->name('admin.discussions.destroy');
    Route::delete('discussions/reply/{id}', [AdminDiscussionController::class, 'destroyReply'])->name('admin.discussions.reply.destroy');

    // Audit Logs
    Route::get('audit', [AuditController::class, 'index'])->name('admin.audit.index');
    Route::get('audit/{id}', [AuditController::class, 'show'])->name('admin.audit.show');
    Route::get('audit/security', [AuditController::class, 'securityLogs'])->name('admin.audit.security');
    Route::get('audit/admin-actions', [AuditController::class, 'adminActionLogs'])->name('admin.audit.admin');
    Route::get('audit/statistics', [AuditController::class, 'statistics'])->name('admin.audit.statistics');
    Route::get('audit/export', [AuditController::class, 'export'])->name('admin.audit.export');

    // Manajemen Persetujuan Penulis & Artikel
    Route::get('review/penulis', [\App\Http\Controllers\AdminArticleController::class, 'reviewAuthors'])->name('admin.review.penulis');
    Route::post('review/penulis/{id}/approve', [\App\Http\Controllers\AdminArticleController::class, 'approveAuthor'])->name('admin.review.penulis.approve');
    Route::post('review/penulis/{id}/reject', [\App\Http\Controllers\AdminArticleController::class, 'rejectAuthor'])->name('admin.review.penulis.reject');
    Route::get('review/artikel', [\App\Http\Controllers\AdminArticleController::class, 'reviewArticles'])->name('admin.review.artikel');
    Route::get('review/artikel/{id}', [\App\Http\Controllers\AdminArticleController::class, 'showReviewArticle'])->name('admin.review.artikel.show');
    Route::post('review/artikel/{id}/approve', [\App\Http\Controllers\AdminArticleController::class, 'approveArticle'])->name('admin.review.artikel.approve');
    Route::post('review/artikel/{id}/reject', [\App\Http\Controllers\AdminArticleController::class, 'rejectArticle'])->name('admin.review.artikel.reject');
    
    // Upload Artikel oleh Admin
    Route::get('artikel/tambah', [\App\Http\Controllers\AdminArticleController::class, 'createArticle'])->name('admin.artikel.create');
    Route::post('artikel/tambah', [\App\Http\Controllers\AdminArticleController::class, 'storeArticle'])->name('admin.artikel.store');
    Route::delete('artikel/{id}', [\App\Http\Controllers\AdminArticleController::class, 'destroy'])->name('admin.artikel.destroy');

    // Manajemen Mutiara Hikmah (Dynamic Quotes)
    Route::get('mutiara', [\App\Http\Controllers\AdminMutiaraController::class, 'index'])->name('admin.mutiara.index');
    Route::post('mutiara', [\App\Http\Controllers\AdminMutiaraController::class, 'store'])->name('admin.mutiara.store');
    Route::put('mutiara/{id}', [\App\Http\Controllers\AdminMutiaraController::class, 'update'])->name('admin.mutiara.update');
    Route::delete('mutiara/{id}', [\App\Http\Controllers\AdminMutiaraController::class, 'destroy'])->name('admin.mutiara.destroy');
});

// ================== USER ROUTE ==================

Route::middleware(['auth', 'role:user'])->group(function () {
    // HOME langsung tanpa prefix
    Route::get('/home', [UserController::class, 'HomeUser'])->name('home');
    Route::get('/cari-kitab', [UserController::class, 'searchKitab'])->name('search.kitab');
    Route::get('/search-kitabs', [UserController::class, 'searchAjax'])->name('search.ajax');
    
    // ⭐ Bantuan Routes
    Route::get('/faq', [UserController::class, 'faq'])->name('help.faq');
    Route::get('/kontak', [UserController::class, 'kontak'])->name('help.kontak');
    Route::get('/kebijakan-privasi', [UserController::class, 'kebijakanPrivasi'])->name('help.kebijakan');

    Route::get('/kitab/view/{id_kitab}', [UserController::class, 'view'])->name('kitab.view');
    Route::get('/kitab/{id_kitab}/halaqah', [UserController::class, 'halaqah'])->name('kitab.halaqah');
    Route::get('/kitab/{id_kitab}/halaqah/thread/{id_discussion}', [UserController::class, 'halaqahThreadJson'])->name('kitab.halaqah.thread');
    Route::get('/kitab/read/{id_kitab}', [KitabReaderController::class, 'show'])->name('kitab.read');
    Route::get('/kitab/read/{id_kitab}/pdf', [KitabReaderController::class, 'streamPdf'])->name('kitab.read.pdf');
    Route::post('/kitab/read/{id_kitab}/progress', [KitabReaderController::class, 'saveProgress'])->name('kitab.read.progress');
    Route::get('/kitab/read/{id_kitab}/markers', [KitabReaderController::class, 'indexMarkers'])->name('kitab.read.markers.index');
    Route::post('/kitab/read/{id_kitab}/markers', [KitabReaderController::class, 'storeMarker'])->name('kitab.read.markers.store');
    Route::put('/kitab/read/{id_kitab}/markers/{bookmarkId}', [KitabReaderController::class, 'updateMarker'])->name('kitab.read.markers.update');
    Route::delete('/kitab/read/{id_kitab}/markers/{bookmarkId}', [KitabReaderController::class, 'destroyMarker'])->name('kitab.read.markers.destroy');
    Route::get('/kitab/download/{id_kitab}', [UserController::class, 'download'])->name('kitab.download');
    Route::post('/kitab/{id_kitab}/comment', [UserController::class, 'store'])->name('kitab.comment');
    Route::get('/kitab/{id_kitab}/comments/fetch', [UserController::class, 'fetchComments'])->name('kitab.comments.fetch');
    Route::delete('/comment/{id}', [UserController::class, 'destroy'])->name('comment.destroy');
    
    // Rating System
    Route::post('/kitab/{id_kitab}/rate', [UserController::class, 'rate'])->name('kitab.rate');
    
    Route::post('/kitab/{id_kitab}/view', [KategoriController::class, 'incrementView'])->name('kitab.incrementView');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/filter', [KategoriController::class, 'filter'])->name('kategori.filter');
    Route::post('/bookmark/{id_kitab}', [KategoriController::class, 'toggleBookmark'])->name('bookmark.toggle');

   // === BOOKMARK ===
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/kitab/bookmark/{id_kitab}', [BookmarkController::class, 'store'])->name('kitab.bookmark');
    Route::delete('/kitab/bookmark/delete/{id_kitab}', [BookmarkController::class, 'destroy'])->name('kitab.bookmark.delete');
    Route::delete('/bookmarks/clear', [BookmarkController::class, 'destroyAll'])->name('bookmarks.clear');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::delete('/history/clear', [HistoryController::class, 'clear'])->name('history.clear');

    // === NOTIFICATIONS ===
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // === ARTIKEL ===
    Route::get('/artikel', [\App\Http\Controllers\ArticleController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/{slug}', [\App\Http\Controllers\ArticleController::class, 'show'])->name('artikel.show');
    Route::post('/artikel/{id}/comment', [\App\Http\Controllers\ArticleController::class, 'storeComment'])->name('artikel.comment.store')->middleware('auth');
    Route::delete('/artikel/comment/{id}', [\App\Http\Controllers\ArticleController::class, 'destroyComment'])->name('artikel.comment.destroy')->middleware('auth');

    // Reading Goals & Statistics
    Route::get('/reading-goals', [ReadingInsightsController::class, 'goals'])->name('reading-goals.index');
    Route::put('/reading-goals', [ReadingInsightsController::class, 'updateGoals'])->name('reading-goals.update');
    Route::get('/reading-statistics', [ReadingInsightsController::class, 'statistics'])->name('reading-statistics.index');
    Route::get('/reading-leaderboard', [ReadingInsightsController::class, 'leaderboard'])->name('reading-leaderboard.index');

    // My Account
    Route::get('/my-account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/my-account/update', [AccountController::class, 'update'])->name('user.update');

    // Discussion Routes (Halaqah)
    Route::post('/discussion/store', [\App\Http\Controllers\DiscussionController::class, 'store'])->name('discussion.store');
    Route::post('/discussion/{id}/reply', [\App\Http\Controllers\DiscussionController::class, 'reply'])->name('discussion.reply');
});
