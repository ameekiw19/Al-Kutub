<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    use HasFactory;

    protected $table = 'discussions';
    protected $primaryKey = 'id_discussion';

    protected $fillable = [
        'id_kitab',
        'user_id',
        'title',
        'content',
        'is_pinned'
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    protected $appends = ['participants_count'];

    public function kitab()
    {
        return $this->belongsTo(Kitab::class, 'id_kitab', 'id_kitab');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function replies()
    {
        return $this->hasMany(DiscussionReply::class, 'id_discussion', 'id_discussion');
    }

    public function getParticipantsCountAttribute()
    {
        $creatorId = $this->user_id;
        $replierIds = $this->replies()->distinct()->pluck('user_id')->toArray();
        
        return count(array_unique(array_merge([$creatorId], $replierIds)));
    }
}
