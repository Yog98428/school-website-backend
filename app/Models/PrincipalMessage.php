<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrincipalMessage extends Model
{
    protected $table = 'principal_messages';

    protected $fillable = [
        'title',
        'message',
        'principal_name',
        'principal_photo',
    ];
}
