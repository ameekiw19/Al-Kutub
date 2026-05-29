<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\ApiAuth;
use App\Http\Controllers\ApiKatalogController;
use App\Http\Controllers\ApiHistoryController;
use App\Http\Controllers\ApiBookmarkController;
use App\Http\Controllers\ApiAccountController;
use App\Http\Controllers\ApiFcmController;
use App\Http\Controllers\ApiNotificationController;
use App\Http\Controllers\ApiTwoFactorController;
use App\Http\Controllers\ApiAuditController;

use App\Http\Controllers\ApiPageBookmarkController;
use App\Http\Controllers\ApiEmailVerificationController;
use App\Http\Controllers\ApiPasswordResetController;

use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\DiscussionController;


/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
| Semua route API dibungkus dengan prefix v1 untuk versioning.
| Android/klien harus memakai base URL: /api/v1/...
*/

Route::prefix('v1')->group(function () {

// ===== AUTHENTICATION ROUTES (Public) =====
// Apply security middleware to monitor and block suspicious IPs
Route::middleware('security')->group(function () {
    Route::post('/login', [ApiAuth::class, 'login']);
    Route::post('/login/verify-2fa', [ApiAuth::class, 'verify2FA']);
    Route::post('/register', [ApiAuth::class, 'register']);
    Route::post('/email/verification/resend', [ApiEmailVerificationController::class, 'resend']);
    Route::post('/email/verification/status', [ApiEmailVerificationController::class, 'status']);
    Route::post('/password/forgot', [ApiPasswordResetController::class, 'forgotPassword']);
});

// ===== PUBLIC KITAB ROUTES (No Auth Required) =====
Route::get('/kitab/recommendations', [ApiController::class, 'getRecommendations']); // 💡 Recommendations
Route::get('/kitab', [ApiController::class, 'index']); // Get all kitab
Route::get('/kitab/search', [ApiController::class, 'search']); // 🔍 Search kitab
Route::get('/search/suggestions', [SearchController::class, 'suggestions']); // 🔎 Search suggestions
Route::get('/kitab/{id_kitab}', [ApiController::class, 'show']); // Get kitab detail

Route::get('/kitab/{id_kitab}/related', [ApiController::class, 'getRelated']); // Get related kitab
Route::get('/kitab/{id_kitab}/comments', [ApiController::class, 'getComments']); // Get comments (public)

// ===== DISCUSSION ROUTES (Public) =====
Route::get('/kitab/{id_kitab}/discussions', [DiscussionController::class, 'index']); // 💬 List discussions
Route::get('/discussions/{id_discussion}', [DiscussionController::class, 'show']); // 💬 Discussion details & replies

// ===== PUBLIC KATALOG ROUTES =====
Route::get('/katalog', [ApiKatalogController::class, 'index']);
Route::get('/katalog/filter', [ApiKatalogController::class, 'filter']);

// ===== PUBLIC ARTICLE ROUTES =====
Route::get('/articles', [\App\Http\Controllers\Api\ArticleController::class, 'index']);
Route::get('/articles/{idOrSlug}', [\App\Http\Controllers\Api\ArticleController::class, 'show']);
Route::get('/articles/{id}/comments', [ApiController::class, 'getArticleComments']);

// ===== PUBLIC MUTIARA HIKMAH ROUTES =====
Route::get('/mutiara-hikmah', [\App\Http\Controllers\Api\MutiaraController::class, 'index']);

// ===== PROTECTED ROUTES (Requires Authentication) =====
Route::middleware('auth:sanctum')->group(function () {
    

    // User Profile (Legacy)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [ApiAuth::class, 'logout']);
    Route::get('/me', [ApiAuth::class, 'me']);
    Route::post('/logout-all-devices', [ApiAuth::class, 'logoutAllDevices']);
    Route::get('/sessions', [ApiAuth::class, 'listSessions']);
    Route::get('/sessions/current', [ApiAuth::class, 'currentSession']);
    Route::post('/sessions/current/revoke', [ApiAuth::class, 'revokeCurrentSessionByRefreshToken']);
    Route::delete('/sessions/{sessionId}', [ApiAuth::class, 'revokeSession']);

    // ===== ACCOUNT MANAGEMENT (NEW) =====
    Route::prefix('account')->group(function () {
        Route::get('/', [ApiAccountController::class, 'getAccount']);
        Route::match(['post', 'put'], '/', [ApiAccountController::class, 'updateProfile']);
        Route::get('/history', [ApiAccountController::class, 'getHistory']);
        Route::get('/bookmarks', [ApiAccountController::class, 'getBookmarks']);
        Route::get('/comments', [ApiAccountController::class, 'getComments']);
        Route::post('/logout', [ApiAccountController::class, 'logout']);
    });

    // Kitab Actions
    Route::post('/kitab/{id_kitab}/view', [ApiController::class, 'incrementView']);
    Route::get('/kitab/{id_kitab}/download', [ApiController::class, 'download']);
    
    // Comments
    Route::post('/kitab/{id_kitab}/comment', [ApiController::class, 'storeComment']);
    Route::delete('/comment/{id}', [ApiController::class, 'destroyComment']);
    
    // Article Comments
    Route::post('/articles/{id}/comment', [ApiController::class, 'storeArticleComment']);
    Route::delete('/articles/comment/{id}', [ApiController::class, 'destroyArticleComment']);
    
    // Discussions (Protected)
    Route::post('/discussions', [DiscussionController::class, 'store']); // 💬 Create discussion
    Route::post('/discussions/{id_discussion}/reply', [DiscussionController::class, 'reply']); // 💬 Reply to discussion
    
    // Ratings
    Route::post('/kitab/{id_kitab}/rate', [ApiController::class, 'rateKitab']);
    Route::get('/kitab/{id_kitab}/my-rating', [ApiController::class, 'getMyRating']);
    
    // History
    Route::get('/history/stats/summary', [ApiHistoryController::class, 'statistics']);
    Route::get('/history', [ApiHistoryController::class, 'index']);
    Route::post('/history', [ApiHistoryController::class, 'store']);
    Route::delete('/historyclearall', [ApiHistoryController::class, 'clearAll']);

    // Search History
    Route::get('/search/history', [SearchController::class, 'history']);
    Route::post('/search/history', [SearchController::class, 'storeHistory']);
    Route::delete('/search/history', [SearchController::class, 'clearHistory']);
    Route::delete('/search/history/{id}', [SearchController::class, 'destroyHistory']);
    
    // ===== FCM NOTIFICATION ROUTES =====
    Route::prefix('fcm')->group(function () {
        Route::post('/token', [ApiFcmController::class, 'saveToken']); // Save FCM token
        Route::delete('/token', [ApiFcmController::class, 'removeToken']); // Remove FCM token (logout)
        Route::get('/status', [ApiFcmController::class, 'integrationStatus']); // Integration health
        Route::post('/test', [ApiFcmController::class, 'testNotification']); // Test notification
        Route::get('/tokens', [ApiFcmController::class, 'getUserTokens']); // Get user's tokens
    });

    // ⬇️ ROUTE DINAMIS PALING BAWAH
    Route::get('/history/{id}', [ApiHistoryController::class, 'show']);
    Route::delete('/history/{id}', [ApiHistoryController::class, 'destroy']);

    // Bookmarks
    Route::get('/bookmarks/stats', [ApiBookmarkController::class, 'stats']);
    Route::get('/bookmarks/check/{id_kitab}', [ApiBookmarkController::class, 'check']);
    Route::get('/bookmarks', [ApiBookmarkController::class, 'index']);
    Route::post('/bookmarks', [ApiBookmarkController::class, 'store']);
    Route::post('/bookmarks/{id_kitab}/toggle', [ApiBookmarkController::class, 'toggle']);
    Route::delete('/bookmarks/clear-all', [ApiBookmarkController::class, 'destroyAll']);
    Route::delete('/bookmarks/{id_kitab}', [ApiBookmarkController::class, 'destroy']);

    // Page Markers (Bookmark Halaman)
    Route::get('/page-bookmarks', [ApiPageBookmarkController::class, 'index']);
    Route::post('/page-bookmarks', [ApiPageBookmarkController::class, 'store']);
    Route::delete('/page-bookmarks/{kitab_id}/{page_number}', [ApiPageBookmarkController::class, 'destroy']);

    // ===== TWO-FACTOR AUTHENTICATION ROUTES =====
    Route::prefix('2fa')->group(function () {
        Route::get('/status', [ApiTwoFactorController::class, 'status']); // Get 2FA status
        Route::post('/setup', [ApiTwoFactorController::class, 'setup']); // Setup 2FA
        Route::post('/enable', [ApiTwoFactorController::class, 'enable']); // Enable 2FA
        Route::post('/disable', [ApiTwoFactorController::class, 'disable']); // Disable 2FA
        Route::post('/verify', [ApiTwoFactorController::class, 'verify']); // Verify 2FA code
        Route::get('/backup-codes', [ApiTwoFactorController::class, 'getBackupCodes']); // Get backup codes
        Route::post('/regenerate-backup-codes', [ApiTwoFactorController::class, 'regenerateBackupCodes']); // Regenerate backup codes
        Route::post('/verify-backup-code', [ApiTwoFactorController::class, 'verifyBackupCode']); // Verify backup code
    });

    // ===== AUDIT LOGGING ROUTES =====
    Route::prefix('audit')->group(function () {
        Route::get('/', [ApiAuditController::class, 'index']); // Get user's audit logs
        Route::get('/security', [ApiAuditController::class, 'securityLogs']); // Get security logs
        Route::get('/stats', [ApiAuditController::class, 'stats']); // Get audit statistics
    });


    // ===== READING GOALS & STREAKS ROUTES =====
    Route::prefix('reading-goals')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\ReadingGoalsController::class, 'getGoals']); // Get user's goals
        Route::post('/update-progress', [App\Http\Controllers\Api\ReadingGoalsController::class, 'updateProgress']); // Update progress
        Route::get('/settings', [App\Http\Controllers\Api\ReadingGoalsController::class, 'getGoals']); // Get goals settings
        Route::put('/settings', [App\Http\Controllers\Api\ReadingGoalsController::class, 'updateSettings']); // Update goals settings
        Route::get('/achievements', [App\Http\Controllers\Api\ReadingGoalsController::class, 'getAchievements']); // Get achievements
    });

    Route::prefix('reading-streak')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\ReadingGoalsController::class, 'getStreak']); // Get user's streak
        Route::get('/leaderboard', [App\Http\Controllers\Api\ReadingGoalsController::class, 'getLeaderboard']); // Get leaderboard
    });

    // ===== READING NOTES ROUTES =====
    Route::post('/reading-notes', [App\Http\Controllers\ApiReadingNoteController::class, 'store']); // Create reading note

}); // end auth:sanctum middleware

// ===== Admin Kitab AJAX Routes (simple version for testing)
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/kitab')->group(function () {
    Route::post('/store', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'store']);
    Route::get('/stats', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'getStats']);
    Route::post('/{id_kitab}/submit-review', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'submitReview']);
    Route::post('/{id_kitab}/publish', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'publish']);
    Route::post('/{id_kitab}/return-draft', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'returnDraft']);
    Route::get('/{id_kitab}/revisions', [App\Http\Controllers\Api\AdminKitabControllerSimple::class, 'revisions']);
});

// ===== NOTIFICATION ROUTES (Public for polling) =====
Route::prefix('notifications')->group(function () {
    Route::get('/latest', [App\Http\Controllers\Api\NotificationController::class, 'latest']);
    Route::get('/new-kitabs', [App\Http\Controllers\Api\NotificationController::class, 'newKitabs']);
});

// ===== NOTIFICATION ROUTES (Protected) =====
Route::middleware('auth:sanctum')->prefix('notifications')->group(function () {
    Route::get('/', [App\Http\Controllers\Api\NotificationController::class, 'index']);
    Route::get('/unread-count', [App\Http\Controllers\Api\NotificationController::class, 'unreadCount']);
    Route::post('/{id}/read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
    Route::post('/read-all', [App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
});

}); // end Route::prefix('v1')

/*
|--------------------------------------------------------------------------
| LEGACY ROUTES (Backward compatibility)
|--------------------------------------------------------------------------
| /api/login, /api/kitab, dll tetap berfungsi untuk Android/klien lama.
| Deprecated: update ke /api/v1/...
*/
Route::post('/login', [ApiAuth::class, 'login']);
Route::post('/login/verify-2fa', [ApiAuth::class, 'verify2FA']);
Route::post('/register', [ApiAuth::class, 'register']);

Route::get('/kitab', [ApiController::class, 'index']);
Route::get('/kitab/search', [ApiController::class, 'search']);
Route::get('/kitab/{id_kitab}', [ApiController::class, 'show']);
Route::get('/kitab/{id_kitab}/related', [ApiController::class, 'getRelated']);
Route::get('/kitab/{id_kitab}/comments', [ApiController::class, 'getComments']);
Route::get('/katalog', [ApiKatalogController::class, 'index']);
Route::get('/katalog/filter', [ApiKatalogController::class, 'filter']);
