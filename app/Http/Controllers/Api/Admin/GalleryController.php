<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends BaseCrudController
{
    protected $model = Gallery::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'nullable|string|max:255',
            'image_url' => 'required|string|max:255',
        ]);
    }
}
