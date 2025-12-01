<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSchoolController extends Controller
{
    /**
     * Get About School Data
     */
    public function index()
    {
        $about = AboutSchool::first();
        return response()->json($about);
    }

    /**
     * Validate incoming request
     */
    private function validateData(Request $request)
    {
        return $request->validate([
            'hero_title'     => 'required|string|max:255',
            'hero_subtitle'  => 'nullable|string|max:500',
            'about_title'    => 'required|string|max:255',
            'about_text'     => 'required|string',

            // Arrays (coming from React)
            'vision'         => 'required',
            'mission'        => 'required',
            'objective'      => 'required',

            // Image upload
            'about_image'    => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',

            // Visibility
            'visibility'     => 'nullable|boolean',
        ]);
    }

    /**
     * Store or Update About School Data
     */
    public function update(Request $request)
    {
        $validated = $this->validateData($request);

        $about = AboutSchool::first();
        if (!$about) {
            $about = new AboutSchool();
        }

        // Assign basic fields
        $about->hero_title    = $validated['hero_title'];
        $about->hero_subtitle = $validated['hero_subtitle'] ?? null;
        $about->about_title   = $validated['about_title'];
        $about->about_text    = $validated['about_text'];
        $about->visibility    = $request->visibility ?? 1;

        // Convert arrays to JSON strings
        $about->vision    = json_encode($this->toArray($request->vision));
        $about->mission   = json_encode($this->toArray($request->mission));
        $about->objective = json_encode($this->toArray($request->objective));


        // Image upload
        if ($request->hasFile('about_image')) {

            if ($about->about_image && Storage::disk('public')->exists($about->about_image)) {
                Storage::disk('public')->delete($about->about_image);
            }

            $path = $request->file('about_image')->store('uploads/images', 'public');
            $about->about_image = $path;
        }

        $about->save();

        return response()->json([
            'message' => 'About School updated successfully!',
            'about'   => $about
        ]);
    }

    private function toArray($value)
    {
        if (is_array($value)) return $value;

        // Fix weird "{[ ... ]}" format → make it valid JSON
        $value = str_replace("{[", "[", $value);
        $value = str_replace("]}", "]", $value);

        // Try decoding JSON
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // Fallback: split by newlines or commas
        return array_filter(array_map('trim', preg_split('/[\n,]+/', $value)));
    }

}
