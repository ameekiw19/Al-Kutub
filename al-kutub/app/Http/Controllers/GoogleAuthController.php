<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        // Debug: log the exact redirect URI being sent to Google
        $redirectUrl = config('services.google.redirect');
        \Log::info('Google OAuth redirect URI: ' . $redirectUrl);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user exists by google_id
            $user = User::where('google_id', $googleUser->id)->first();

            if (!$user) {
                // If not found by google_id, check by email
                $user = User::where('email', $googleUser->email)->first();

                if ($user) {
                    // Link existing account with Google
                    $user->google_id = $googleUser->id;
                    if (!$user->email_verified_at) {
                        $user->email_verified_at = now();
                    }
                    $user->save();
                } else {
                    // Create new user
                    $username = $this->generateUniqueUsername($googleUser->name);

                    $user = User::create([
                        'username'             => $username,
                        'email'                => $googleUser->email,
                        'google_id'            => $googleUser->id,
                        'password'             => Hash::make(Str::random(24)),
                        'role'                 => 'user',
                        'email_verified_at'    => now(),
                        'is_verified_by_admin' => false,
                    ]);

                    // Log registration
                    AuditLog::logAuth('register_via_google', $user->id, [
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);
                }
            }

            // Log the user in
            Auth::login($user, true);

            // Log login
            AuditLog::logAuth('login_via_google', $user->id, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                '2fa_required' => false,
            ]);

            // Redirect based on role
            if ($user->role === 'admin') {
                return redirect()->route('admin.home');
            }

            return redirect()->route('home');

        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            \Log::error('Google Login InvalidState: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Sesi login Google tidak valid. Silakan coba lagi.');
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            \Log::error('Google Login ClientException: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Gagal terhubung ke Google. Pastikan konfigurasi OAuth sudah benar.');
        } catch (\Exception $e) {
            \Log::error('Google Login Error: ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan saat login dengan Google: ' . $e->getMessage());
        }
    }

    /**
     * Generate a unique username based on the Google name.
     */
    private function generateUniqueUsername($name)
    {
        $baseUsername = Str::slug($name, '');
        if (empty($baseUsername)) {
            $baseUsername = 'user';
        }

        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
