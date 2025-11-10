<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends BaseCrudController
{
    protected $model = Notice::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_url' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);
    }
}
