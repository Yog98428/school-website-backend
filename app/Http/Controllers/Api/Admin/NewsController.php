<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends BaseCrudController
{
    protected $model = News::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'nullable|string',
            'image_url' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);
    }
}
