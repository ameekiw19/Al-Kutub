<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Session;

class Register extends Controller
{
     public function register()
    {
        return view('Register');
    }
    
    public function actionregister(Request $request)
    {
        \Log::info('Registration attempt started', ['email' => $request->email]);

        $validated = $request->validate([
            'email' => 'required|string|email|max:255|unique:users,email',
            'username' => 'required|string|min:3|max:255|unique:users,username',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'description' => 'nullable|string|max:500',
        ]);

        \Log::info('Validation passed', ['email' => $validated['email']]);

        $user = User::create([
            'email' => $validated['email'],
            'username' => $validated['username'],
            'deskripsi' => $validated['description'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'email_verified_at' => null,
            'is_verified_by_admin' => false,
            'admin_verified_at' => null,
            'admin_verified_by' => null,
        ]);

        \Log::info('User created', ['user_id' => $user->id, 'email' => $user->email]);

        // Kirim email verifikasi otomatis dengan link
        try {
            $user->sendEmailVerificationNotification();
            \Log::info('Verification email sent', ['user_id' => $user->id, 'email' => $user->email]);
        } catch (\Exception $e) {
            \Log::error('Failed to send verification email', ['error' => $e->getMessage(), 'user_id' => $user->id]);
        }

        return redirect()->back()->with('success_registration', 'Registrasi berhasil! Silakan periksa kotak masuk Gmail Anda ('.$user->email.') dan klik link verifikasi untuk mengaktifkan akun.');
    }
}
