<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSchool extends Model
{
    protected $table = 'about_schools';

    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'about_title',
        'about_text',
        'about_image',
        'vision',
        'mission',
        'objective',
        'visibility'
    ];
}
