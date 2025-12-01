<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\CarouselItem;
use Illuminate\Http\Request;

class CarouselController extends BaseCrudController
{
    protected $model = CarouselItem::class;

    protected $fileFields = [
        'image_url' => 'carousel'
    ];

    protected function validateData(Request $request, $id = null)
    {
        $data = $request->all();

        // Convert empty strings to null
        foreach (['title', 'subtitle', 'link'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = '';
            }
        }

        return validator($data, [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'position' => 'integer',
            'active' => 'boolean',
            'image_url' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:20480',
        ])->validate();
    }

}
