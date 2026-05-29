<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmailVerificationCode extends Model
{
    use HasFactory;

    protected $table = 'email_verification_codes';
    protected $fillable = ['user_id', 'code', 'expires_at', 'verified_at'];
    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Generate a new verification code for a user
     */
    public static function generateForUser($userId)
    {
        // Delete any existing unverified codes for this user
        self::where('user_id', $userId)
            ->where('verified_at', null)
            ->where('expires_at', '>', now())
            ->delete();

        // Generate a 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        return self::create([
            'user_id' => $userId,
            'code' => $code,
            'expires_at' => now()->addMinutes(15), // Code expires in 15 minutes
        ]);
    }

    /**
     * Check if the code is valid
     */
    public function isValid()
    {
        return $this->expires_at > now() && is_null($this->verified_at);
    }

    /**
     * Mark the code as verified
     */
    public function markAsVerified()
    {
        $this->verified_at = now();
        $this->save();
    }

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
