<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends BaseCrudController
{
    protected $model = Menu::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'position' => 'nullable|integer',
            'url' => 'nullable|string|max:255',
        ]);
    }
}
