<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WriterNotification extends Model
{
    use HasFactory;

    protected $table = 'writer_notifications';

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',      // 'approved', 'rejected', 'info'
        'action_url',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship to User (the writer who receives the notification).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Scope: only unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Helper: Create a notification when article is approved.
     */
    public static function notifyApproved($article)
    {
        return self::create([
            'user_id' => $article->author_id,
            'title' => '🎉 Artikel Anda Diterbitkan!',
            'message' => "Artikel \"{$article->title}\" telah disetujui dan diterbitkan oleh Admin. Sekarang sudah bisa dibaca oleh seluruh pengguna Al-Kutub!",
            'type' => 'approved',
            'action_url' => route('artikel.show', $article->slug),
        ]);
    }

    /**
     * Helper: Create a notification when article is rejected.
     */
    public static function notifyRejected($article, $reason)
    {
        return self::create([
            'user_id' => $article->author_id,
            'title' => '📝 Artikel Butuh Revisi',
            'message' => "Artikel \"{$article->title}\" memerlukan revisi sebelum bisa diterbitkan. Catatan dari Admin: \"{$reason}\"",
            'type' => 'rejected',
            'action_url' => route('penulis.artikel.edit', $article->id),
        ]);
    }

    /**
     * Helper: Create a notification when writer application is approved.
     */
    public static function notifyApplicationApproved($user)
    {
        return self::create([
            'user_id' => $user->id,
            'title' => '🎉 Pendaftaran Penulis Disetujui!',
            'message' => 'Selamat! Pendaftaran Anda sebagai Penulis Al-Kutub telah disetujui oleh Administrator. Anda sekarang dapat mulai berkontribusi menulis faedah kajian ilmiah.',
            'type' => 'approved',
            'action_url' => route('penulis.dashboard'),
        ]);
    }

    /**
     * Helper: Create a notification when writer application is rejected/revoked.
     */
    public static function notifyApplicationRejected($user)
    {
        return self::create([
            'user_id' => $user->id,
            'title' => '🔒 Akses Penulis Ditangguhkan',
            'message' => 'Maaf, permohonan kontributor Anda belum disetujui atau akses menulis Anda telah ditangguhkan oleh Administrator.',
            'type' => 'rejected',
            'action_url' => route('penulis.apply'),
        ]);
    }
}
