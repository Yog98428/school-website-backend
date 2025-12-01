<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolInfoController extends Controller
{
    // Fetch school info (always returns 1 row)
    public function index()
    {
        $info = SchoolInfo::first();

        // If table is empty, create default row
        if (!$info) {
            $info = SchoolInfo::create([
                'school_name' => '',
                'contact_number' => '',
                'email' => '',
                'address' => '',
                'about_us' => '',
                'home_about_us1' => '',
                'home_about_us2' => '',
                'info_officer' => '',
                'info_phone' => '',
                'facebook' => '',
                'instagram' => '',
                'map_url' => '',
            ]);
        }

        return response()->json($info);
    }

    // Update school info
    public function update(Request $request)
    {
        $info = SchoolInfo::firstOrFail();

        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'about_us' => 'nullable|string',
            'home_about_us1' => 'nullable|string',
            'home_about_us2' => 'nullable|string',

            'info_officer' => 'nullable|string|max:255',
            'info_phone' => 'nullable|string|max:50',

            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'map_url' => 'nullable|string',

            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'info_photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'home_about_us_banner' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Uploads
        if ($request->hasFile('logo')) {
            if ($info->logo && Storage::disk('public')->exists($info->logo)) {
                Storage::disk('public')->delete($info->logo);
            }
            $validated['logo'] = $request->file('logo')->store('school/logo', 'public');
        }

        if ($request->hasFile('info_photo')) {
            if ($info->info_photo && Storage::disk('public')->exists($info->info_photo)) {
                Storage::disk('public')->delete($info->info_photo);
            }
            $validated['info_photo'] = $request->file('info_photo')->store('school/info_officer', 'public');
        }

        if ($request->hasFile('home_about_us_banner')) {
            if ($info->home_about_us_banner && Storage::disk('public')->exists($info->home_about_us_banner)) {
                Storage::disk('public')->delete($info->home_about_us_banner);
            }
            $validated['home_about_us_banner'] = $request->file('home_about_us_banner')->store('school/home_banner', 'public');
        }

        $info->update($validated);

        return response()->json([
            'message' => 'School information updated successfully.',
            'data' => $info
        ]);
    }
}
