<?php

namespace App\Http\Requests\Portfolio;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('portfolio'));
    }

    public function rules(): array
    {
        $portfolioId = $this->route('portfolio')->id ?? null;
        
        return [
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200|unique:portfolios,slug,' . $portfolioId,
            'category' => 'required|in:web,shopify,seo,marketing',
            'type' => 'nullable|string|max:100',
            'type_color' => 'nullable|string|max:20',
            'subtitle' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'technology' => 'nullable|string|max:100',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5048',
            'link' => 'nullable|string|max:500',
            'features' => 'nullable|array',
            'features.*' => 'string|max:200',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Portfolio title is required.',
            'title.max' => 'Portfolio title cannot exceed 200 characters.',
            'category.required' => 'Category is required.',
            'category.in' => 'Invalid category selected.',
            'image.file' => 'The image must be a file.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, GIF, or WebP file.',
            'image.max' => 'The image cannot exceed 5MB.',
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