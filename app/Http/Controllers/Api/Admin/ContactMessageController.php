<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    protected function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'status' => 'boolean',
        ]);
    }

    public function index()
    {
        return ContactMessage::orderBy('created_at', 'desc')->get();
    }

    public function show($id)
    {
        return ContactMessage::findOrFail($id);
    }

    public function updateStatus(Request $request, $id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->status = $request->status; // 0 = unread, 1 = read
        $msg->save();

        return response()->json(['message' => 'Status updated']);
    }

    public function destroy($id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->delete();

        return response()->json(['message' => 'Message deleted']);
    }
}
