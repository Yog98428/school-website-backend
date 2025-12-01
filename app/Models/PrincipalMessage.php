<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrincipalMessage extends Model
{
    protected $table = 'principal_messages';

    protected $fillable = ['name', 'designation', 'photo', 'message', 'short_message', 'hero_bg', 'visibility'];
}
