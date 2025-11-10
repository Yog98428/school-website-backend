<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarouselItem extends Model
{
    protected $table = 'carousel_items';

    protected $fillable = [
        'title',
        'subtitle',
        'image_url',
        'link',
        'position',
        'active',
    ];
}
