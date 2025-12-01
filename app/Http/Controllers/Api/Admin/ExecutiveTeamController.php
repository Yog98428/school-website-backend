<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ExecutiveTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExecutiveTeamController extends BaseCrudController
{
    protected $model = ExecutiveTeam::class;

    protected $fileFields = [
        'image' => 'executive-teams'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'visibility' => 'boolean',
        ]);
    }
}
