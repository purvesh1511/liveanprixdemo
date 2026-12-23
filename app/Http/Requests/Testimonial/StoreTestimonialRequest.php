<?php

namespace App\Http\Requests\Testimonial;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Testimonial::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'role' => 'nullable|string|max:200',
            'initials' => 'nullable|string|max:5',
            'message' => 'required|string',
            'stars' => 'required|integer|min:1|max:5',
            'color' => 'nullable|string|max:100',
            'star_color' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Client name is required.',
            'name.max' => 'Name cannot exceed 200 characters.',
            'message.required' => 'Testimonial message is required.',
            'stars.required' => 'Star rating is required.',
            'stars.min' => 'Rating must be at least 1 star.',
            'stars.max' => 'Rating cannot exceed 5 stars.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
