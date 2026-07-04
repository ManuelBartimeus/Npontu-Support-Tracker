<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category'    => ['required', 'string', 'max:100'],
            'priority'    => ['required', 'in:low,medium,high,critical'],
            'active'      => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Activity title is required.',
            'category.required' => 'Please select a category.',
            'priority.required' => 'Please select a priority level.',
            'priority.in'       => 'Priority must be low, medium, high, or critical.',
        ];
    }
}
