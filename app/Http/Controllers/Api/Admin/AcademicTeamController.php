<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\AcademicTeam;
use Illuminate\Http\Request;

class AcademicTeamController extends BaseCrudController
{
    protected $model = AcademicTeam::class;

    // tell BaseCrudController which field(s) are files and where to store them (public disk)
    protected $fileFields = [
        'photo' => 'academic-teams'
    ];

    protected function validateData(Request $request, $id = null)
    {
        // if updating, allow nullable for photo
        return $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
            'visibility' => 'boolean',
        ]);
    }
}
