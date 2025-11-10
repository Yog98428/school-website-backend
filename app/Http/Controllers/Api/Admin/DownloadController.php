<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends BaseCrudController
{
    protected $model = Download::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'file_url' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
    }
}
