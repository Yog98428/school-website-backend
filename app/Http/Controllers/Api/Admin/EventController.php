<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends BaseCrudController
{
    protected $model = Event::class;

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ]);
    }
}
