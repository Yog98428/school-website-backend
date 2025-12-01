<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'title',
        'summary',
        'content',
        'image_url',
        'published_at',
        'visibility',
        'is_trending',
        'is_featured',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
