<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends BaseCrudController
{
    protected $model = News::class;

    protected $fileFields = [
        'image_url' => 'news'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'nullable|string',
            'image_url' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date',
            'visibility' => 'boolean',
        ]);
    }
}
