<?php

namespace Tests\Feature;

use App\Models\TwoFactorAuth;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Tests\Feature\Concerns\ApiSchemaSetup;

class TwoFactorApiTest extends TestCase
{
    use ApiSchemaSetup;
    protected function setUp(): void
    {
        parent::setUp();

        $this->useSqliteMemoryOrSkip();
        $this->resetTables(['personal_access_tokens', 'two_factor_auths', 'audit_logs', 'users']);

        $this->createUsersTable();
        $this->createAuditLogsTable();
        $this->createTwoFactorTable();
        $this->createPersonalAccessTokensTable();
    }

    public function test_login_verify_2fa_accepts_valid_backup_code()
    {
        $user = $this->createUserWith2FA(['AB12CD34', 'EF56GH78']);

        $loginResponse = $this->postJson('/api/v1/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.requires_2fa', true);

        $tempToken = $loginResponse->json('data.temp_token');

        $verifyResponse = $this->postJson('/api/v1/login/verify-2fa', [
            'user_id' => $user->id,
            'code' => 'AB12CD34',
            'temp_token' => $tempToken,
        ]);

        $verifyResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.requires_2fa', false);

        $this->assertNotEmpty($verifyResponse->json('data.token'));

        $remainingCodes = $user->fresh()->twoFactorAuth->getBackupCodesArray();
        $this->assertSame(['EF56GH78'], $remainingCodes);
    }

    public function test_backup_code_can_only_be_used_once_for_login_verification()
    {
        $user = $this->createUserWith2FA(['AB12CD34', 'EF56GH78']);

        $firstLogin = $this->postJson('/api/v1/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);
        $firstToken = $firstLogin->json('data.temp_token');

        $firstVerify = $this->postJson('/api/v1/login/verify-2fa', [
            'user_id' => $user->id,
            'code' => 'AB12CD34',
            'temp_token' => $firstToken,
        ]);
        $firstVerify->assertStatus(200)->assertJsonPath('success', true);

        $secondLogin = $this->postJson('/api/v1/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);
        $secondToken = $secondLogin->json('data.temp_token');

        $secondVerify = $this->postJson('/api/v1/login/verify-2fa', [
            'user_id' => $user->id,
            'code' => 'AB12CD34',
            'temp_token' => $secondToken,
        ]);

        $secondVerify->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    public function test_status_returns_integer_backup_codes_count()
    {
        $user = $this->createUserWith2FA(['AB12CD34', 'EF56GH78', 'ZX90CV12']);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/2fa/status');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.backup_codes_count', 3);

        $this->assertIsInt($response->json('data.backup_codes_count'));
    }

    public function test_get_backup_codes_returns_expected_contract()
    {
        $user = $this->createUserWith2FA(['AB12CD34', 'EF56GH78']);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/2fa/backup-codes');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.remaining_count', 2)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'backup_codes',
                    'remaining_count',
                ],
            ]);

        $this->assertNotEmpty($response->json('message'));
    }

    public function test_verify_backup_code_accepts_alphanumeric_and_rejects_invalid_format()
    {
        $user = $this->createUserWith2FA(['AB12CD34', 'EF56GH78']);
        Sanctum::actingAs($user);

        $valid = $this->postJson('/api/v1/2fa/verify-backup-code', [
            'code' => 'AB12CD34',
        ]);

        $valid->assertStatus(200)
            ->assertJsonPath('success', true);

        $invalid = $this->postJson('/api/v1/2fa/verify-backup-code', [
            'code' => 'AB12-CD3',
        ]);

        $invalid->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    private function createUserWith2FA(array $backupCodes): User
    {
        $user = User::create([
            'username' => 'twofa-user-' . uniqid(),
            'email' => uniqid('twofa-', true) . '@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        TwoFactorAuth::create([
            'user_id' => $user->id,
            'secret_key' => TwoFactorAuth::generateSecretKey(),
            'backup_codes' => $backupCodes,
            'enabled_at' => now(),
            'is_enabled' => true,
        ]);

        return $user;
    }
}
