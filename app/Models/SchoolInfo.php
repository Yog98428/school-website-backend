<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolInfo extends Model
{

    protected $table = 'school_info';

    protected $fillable = [
        'school_name', 
        'contact_number', 
        'email', 
        'address', 
        'logo', 
        'about_us', 
        'home_about_us1', 
        'home_about_us2', 
        'home_about_us_banner', 
        'info_officer', 
        'info_phone', 
        'info_photo',
        'facebook',
        'map_url',
        'instagram'
    ];
}
