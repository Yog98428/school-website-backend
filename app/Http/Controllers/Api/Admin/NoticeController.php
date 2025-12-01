<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends BaseCrudController
{
    protected $model = Notice::class;

    protected $fileFields = [
        'file_url' => 'notices'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_url' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:20480',
            'popup' => 'nullable|string|max:3',
            'visibility' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
    }
}
