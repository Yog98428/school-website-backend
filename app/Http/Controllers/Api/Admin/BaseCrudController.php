<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

abstract class BaseCrudController extends Controller
{
    protected $model;

    public function index()
    {
        return response()->json($this->model::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);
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
        $validated = $this->validateData($request, $item->id);
        $item->update($validated);
        return response()->json($item);
    }

    public function destroy($id)
    {
        $this->model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    // Override this in child class
    abstract protected function validateData(Request $request, $id = null);
}
