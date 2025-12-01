<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'title',
        'description',
        'bg_picture',
        'visibility',
        'created',
        'updated'
    ];

    protected $casts = [
        'created' => 'datetime',
        'updated' => 'datetime',
    ];
}
