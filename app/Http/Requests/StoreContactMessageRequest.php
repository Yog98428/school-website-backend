<?php

// app/Http/Requests/StoreContactMessageRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // allow public
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:5',
            'status' => 'boolean',
        ];
    }
}

