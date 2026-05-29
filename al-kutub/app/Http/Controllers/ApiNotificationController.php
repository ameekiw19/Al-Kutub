<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppNotification;

class ApiNotificationController extends Controller
{
    /**
     * Get recent notifications
     * GET /api/notifications
     */
    public function index()
    {
        try {
            $notifications = AppNotification::latest()
                ->take(20) // Batasi 20 notifikasi terakhir
                ->get()
                ->map(function ($notif) {
                    return [
                        'id' => (int) ($notif->id ?? 0),
                        'title' => (string) ($notif->title ?? ''),
                        'message' => (string) ($notif->message ?? ''),
                        'type' => (string) ($notif->type ?? ''),
                        'action_url' => (string) ($notif->action_url ?? ''),
                        'date' => $notif->created_at ? (string) $notif->created_at->diffForHumans() : '',
                        'timestamp' => $notif->created_at ? (string) $notif->created_at->toIso8601String() : ''
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $notifications
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil notifikasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Get LATEST notification for polling
     * GET /api/notifications/latest
     */
    public function latest()
    {
        $notification = AppNotification::latest()->first();

        if (!$notification) {
            return response()->json(['success' => true, 'data' => []]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => (int) ($notification->id ?? 0),
                'title' => (string) ($notification->title ?? ''),
                'message' => (string) ($notification->message ?? ''),
                'type' => (string) ($notification->type ?? ''),
                'action_url' => (string) ($notification->action_url ?? ''),
                'timestamp' => $notification->created_at ? (string) $notification->created_at->toIso8601String() : ''
            ]
        ]);
    }
}
