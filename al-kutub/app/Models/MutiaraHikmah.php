<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutiaraHikmah extends Model
{
    use HasFactory;

    protected $table = 'mutiara_hikmahs';

    protected $fillable = [
        'quote',
        'author',
    ];
}
