<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends BaseCrudController
{
    protected $model = Course::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bg_picture' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'visibility' => 'boolean',
        ]);
    }

    protected function handleFileUpload(Request $request, $course)
    {
        if ($request->hasFile('bg_picture')) {
            if ($course->bg_picture && Storage::disk('public')->exists($course->bg_picture)) {
                Storage::disk('public')->delete($course->bg_picture);
            }

            $path = $request->file('bg_picture')->store('uploads/courses', 'public');
            $course->bg_picture = $path;
        }
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);
        $course = new Course($validated);
        $this->handleFileUpload($request, $course);
        $course->save();

        return response()->json(['message' => 'Course created successfully!', 'course' => $course]);
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validateData($request, $id);
        $course = Course::findOrFail($id);
        $course->fill($validated);
        $this->handleFileUpload($request, $course);
        $course->save();

        return response()->json(['message' => 'Course updated successfully!', 'course' => $course]);
    }
}
