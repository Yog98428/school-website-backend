<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends BaseCrudController
{
    protected $model = Event::class;

    // File fields processed by BaseCrudController
    protected $fileFields = [
        'photo' => 'events'
    ];

    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_date_nepali' => 'required|string|max:50',
            'event_time' => 'required|string|max:20',
            'duration' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
