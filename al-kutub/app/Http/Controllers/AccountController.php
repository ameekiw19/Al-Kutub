<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\History;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\AuditLog;

class AccountController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Hitung statistik berdasarkan user
        $kitabDibaca = History::where('user_id', $user->id)->count();
        $bookmark = Bookmark::where('user_id', $user->id)->count();
        $komentar = Comment::where('user_id', $user->id)->count();

        // Kirim ke view
        return view('AccountUser', compact('user', 'kitabDibaca', 'bookmark', 'komentar'));
    }

    public function update(Request $request)
    {
        \Log::info('Profile update attempt', ['user_id' => Auth::id(), 'request_data' => $request->all()]);
        
        $user = Auth::user();

        try {
            $validated = $request->validate([
                'username'        => 'required|string|max:255|unique:users,username,' . $user->id,
                'email'           => 'required|email|max:255|unique:users,email,' . $user->id,
                'phone'           => 'nullable|string|max:20',
                'bio'             => 'nullable|string|max:500',
                'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            ]);

            \Log::info('Validation passed', ['validated' => $validated]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        // Password change (optional)
        $passwordChanged = false;
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $validated['password'] = bcrypt($request->password);
            $passwordChanged = true;
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $uploadPath = public_path('profile_pictures');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move($uploadPath, $filename);
            \Log::info('Profile picture uploaded', ['filename' => $filename]);
            // Delete old picture
            if ($user->profile_picture && file_exists(public_path('profile_pictures/' . $user->profile_picture))) {
                @unlink(public_path('profile_pictures/' . $user->profile_picture));
            }
            $validated['profile_picture'] = $filename;
        } elseif ($request->input('remove_profile_picture') == '1') {
            if ($user->profile_picture && file_exists(public_path('profile_pictures/' . $user->profile_picture))) {
                @unlink(public_path('profile_pictures/' . $user->profile_picture));
            }
            $validated['profile_picture'] = null;
            \Log::info('Profile picture removed');
        } else {
            // Keep existing picture — remove from validated so it doesn't overwrite
            unset($validated['profile_picture']);
        }

        // Map bio → deskripsi
        if (array_key_exists('bio', $validated)) {
            $validated['deskripsi'] = $validated['bio'];
            unset($validated['bio']);
        }

        // Store old values for audit
        $oldValues = [
            'username'        => $user->username,
            'email'           => $user->email,
            'phone'           => $user->phone,
            'deskripsi'       => $user->deskripsi,
            'profile_picture' => $user->profile_picture,
        ];

        $emailChanged = isset($validated['email']) && $validated['email'] !== $user->email;

        // Save changes
        $user->fill($validated);
        $user->save();
        
        \Log::info('Profile updated successfully', ['user_id' => $user->id]);

        // Audit logs
        if ($passwordChanged) {
            AuditLog::logAuth('password_changed', $user->id, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
        AuditLog::log('profile_updated', $user, $user->id, $oldValues, $validated);

        // Email changed → require re-verification
        if ($emailChanged && $user->requiresEmailVerification()) {
            $user->email_verified_at = null;
            $user->is_verified_by_admin = false;
            $user->admin_verified_at = null;
            $user->admin_verified_by = null;
            $user->save();

            AuditLog::logAuth('email_changed_admin_reapproval_required', $user->id, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'status',
                'Email berubah. Akun menunggu verifikasi admin sebelum bisa login kembali.'
            );
        }

        return redirect()->route('account.edit')->with('success', 'Profil berhasil diperbarui!');
    }
}
