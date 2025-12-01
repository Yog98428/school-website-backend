<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'event_date_nepali',
        'event_time',
        'duration',
        'photo',
        'location',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
