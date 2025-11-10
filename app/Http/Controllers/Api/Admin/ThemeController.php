<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ThemeSetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ThemeController extends Controller
{
    public function index()
    {
        return response()->json(ThemeSetting::pluck('value', 'key'));
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            ThemeSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return response()->json(['message' => 'Theme updated successfully']);
    }
}
