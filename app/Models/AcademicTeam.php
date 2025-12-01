<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicTeam extends Model
{
    protected $table = 'academic_teams';

    protected $fillable = [
        'name',
        'designation',
        'qualification',
        'photo',
        'phone',
        'email',
        'visibility'
    ];
}
