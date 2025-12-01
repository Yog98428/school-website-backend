<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends BaseCrudController
{
    protected $model = Download::class;

    protected $fileFields = [
        'file_url' => 'downloads'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'file_url' => 'file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
            'description' => 'nullable|string',
            'visibility' => 'boolean',
        ]);

    }
}
