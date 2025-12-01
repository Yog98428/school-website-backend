<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutiveTeam extends Model
{
    protected $table = 'executive_teams';

    protected $fillable = [
        'name',
        'position',
        'description',
        'image',
        'visibility'
    ];
}
