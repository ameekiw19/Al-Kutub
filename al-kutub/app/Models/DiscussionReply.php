<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscussionReply extends Model
{
    use HasFactory;

    protected $table = 'discussion_replies';
    protected $primaryKey = 'id_reply';

    protected $fillable = [
        'id_discussion',
        'user_id',
        'content'
    ];

    public function discussion()
    {
        return $this->belongsTo(Discussion::class, 'id_discussion', 'id_discussion');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
