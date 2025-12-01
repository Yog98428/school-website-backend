<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $table = 'notices';

    protected $fillable = [
        'title',
        'description',
        'file_url',
        'popup',
        'published_at',
        'visibility'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
