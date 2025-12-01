<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrincipalMessage;
use Illuminate\Http\Request;

class PrincipalMessageController extends Controller
{
    public function showData()
    {
        $data = PrincipalMessage::first();

        if (!$data) {
            // Return empty structure if no data exists yet
            return [
                'id' => null,
                'name' => '',
                'designation' => '',
                'short_message' => '',
                'message' => '',
                'photo' => null,
                'hero_bg' => null,
                'visibility' => 1,
            ];
        }

        return $data;
    }

    public function saveData(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'designation'   => 'required|string|max:255',
            'short_message' => 'nullable|string|max:500',
            'message'       => 'nullable|string',
            'visibility'    => 'required|boolean',
            // 'photo'   => 'nullable|sometimes|file|image|mimes:jpg,jpeg,png,webp|max:4096',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data = PrincipalMessage::first() ?? new PrincipalMessage();

        $data->fill($validated);

        // Photo upload
        if ($request->hasFile('photo')) {
            $data->photo = $request->file('photo')->store('principal_messages', 'public');
        }

        $data->save();

        return response()->json([
            'message' => 'Saved successfully',
            'data' => $data
        ]);
    }
}
