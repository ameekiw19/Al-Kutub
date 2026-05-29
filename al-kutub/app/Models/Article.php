<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'author_id',
        'custom_author',
        'kitab_id',
        'referensi_halaman',
        'kategori',
        'thumbnail',
        'views',
        'status',
        'reject_reason',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    public function kitab()
    {
        return $this->belongsTo(Kitab::class, 'kitab_id', 'id_kitab');
    }

    public function comments()
    {
        return $this->hasMany(ArticleComment::class, 'article_id', 'id')->orderBy('created_at', 'desc');
    }

    /**
     * Scope a query to only include published articles.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
