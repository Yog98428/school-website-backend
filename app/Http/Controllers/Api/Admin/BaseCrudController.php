<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

abstract class BaseCrudController extends Controller
{
    protected $model;

    // Child classes declare file fields here: 
    // protected $fileFields = [ 'image_url' => 'news' ];
    protected $fileFields = [];

    public function index()
    {
        return response()->json($this->model::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        // Handle file uploads
        foreach ($this->fileFields as $field => $folder) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        $item = $this->model::create($validated);
        return response()->json($item, 201);
    }

    public function show($id)
    {
        $item = $this->model::findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $validated = $this->validateData($request, $id);

        // dd($request->file('file_url'));

        foreach ($this->fileFields as $field => $folder) {
            if ($request->hasFile($field)) {

                // Delete old file if it exists
                if ($item->$field && Storage::disk('public')->exists($item->$field)) {
                    Storage::disk('public')->delete($item->$field);
                }

                // Store new file
                $validated[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        $item->update($validated);
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);

        // Delete linked files
        foreach ($this->fileFields as $field => $folder) {
            if ($item->$field && Storage::disk('public')->exists($item->$field)) {
                Storage::disk('public')->delete($item->$field);
            }
        }

        $item->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    abstract protected function validateData(Request $request, $id = null);
}
