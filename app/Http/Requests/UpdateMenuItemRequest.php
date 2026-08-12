<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'category' => ['sometimes', 'required', 'string', 'max:80'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999.99'],
            'is_available' => ['sometimes', 'boolean'],
            'preparation_time_minutes' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:240'],
            'image_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
        ];
    }
}
