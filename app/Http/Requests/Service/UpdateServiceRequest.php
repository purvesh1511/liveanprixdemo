<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('service'));
    }

    public function rules(): array
    {
        $serviceId = $this->route('service')->id ?? null;
        
        return [
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200|unique:services,slug,' . $serviceId,
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:300',
            'features' => 'nullable|array',
            'features.*' => 'string|max:200',
            'category' => 'required|in:development,seo,marketing,branding',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Service title is required.',
            'title.max' => 'Service title cannot exceed 200 characters.',
            'category.required' => 'Category is required.',
            'category.in' => 'Invalid category selected.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->slug)) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->title),
            ]);
        }
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'features' => $this->input('features', []),
        ]);
    }
}