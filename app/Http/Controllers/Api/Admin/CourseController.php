<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends BaseCrudController
{
    protected $model = Course::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bg_picture' => 'nullable|string',
            'created' => 'nullable|date',
            'updated' => 'nullable|date',
        ]);
    }
}
