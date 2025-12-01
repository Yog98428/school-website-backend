<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends BaseCrudController
{
    protected $model = Gallery::class;

    // Tell BaseCrudController which fields are file uploads
    protected $fileFields = [
        'image_url' => 'gallery'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => $id 
                ? 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096'
                : 'required|file|mimes:jpg,jpeg,png,webp|max:4096',
            'visibility' => 'boolean',
        ]);
    }
}
