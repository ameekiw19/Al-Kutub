<?php

namespace App\Console\Commands;

use App\Services\FcmService;
use Illuminate\Console\Command;

class VerifyFirebaseIntegration extends Command
{
    protected $signature = 'fcm:verify';

    protected $description = 'Verifikasi firebase-auth.json, project_id, dan kesiapan FCM HTTP v1';

    public function handle(FcmService $fcmService): int
    {
        $authFile = config('integration.firebase_auth_file');
        $expected = config('integration.firebase_project_id');
        $appUrl = config('app.url');

        $this->info('APP_URL: ' . $appUrl);
        $this->info('Expected Firebase project: ' . $expected);

        if (!is_string($authFile) || !file_exists($authFile)) {
            $this->error('firebase-auth.json tidak ditemukan: ' . $authFile);
            $this->line('Letakkan service account JSON dari Firebase Console.');
            return self::FAILURE;
        }

        $authData = json_decode(file_get_contents($authFile), true);
        $projectId = $authData['project_id'] ?? null;

        if (!$projectId) {
            $this->error('project_id tidak ada di firebase-auth.json');
            return self::FAILURE;
        }

        $this->info('Service account project_id: ' . $projectId);

        if ($projectId !== $expected) {
            $this->error("Project ID tidak cocok. Set FIREBASE_PROJECT_ID={$projectId} di .env");
            return self::FAILURE;
        }

        if (!$fcmService->canSendNotifications()) {
            $this->error('FCM tidak siap — gagal memperoleh access token OAuth');
            return self::FAILURE;
        }

        $this->info('FCM HTTP v1 siap mengirim notifikasi.');
        $this->line('');
        $this->line('Sinkronkan URL ke Android:');
        $this->line('  ./scripts/sync-mobile-from-laravel.sh');
        $this->line('');
        $this->line('Uji broadcast: login di app → Admin → Kirim notifikasi broadcast');

        return self::SUCCESS;
    }
}
