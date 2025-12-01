<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery'; // keep this only if table is NOT "galleries"

    protected $fillable = [
        'title',
        'description',
        'image_url',
        'visibility',
    ];
}
