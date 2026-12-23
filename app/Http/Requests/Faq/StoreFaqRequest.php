<?php

namespace App\Http\Requests\Faq;

use App\Models\Faq;
use Illuminate\Foundation\Http\FormRequest;

class StoreFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Faq::class);
    }

    public function rules(): array
    {
        return [
            'question' => 'required|string',
            'answer' => 'required|string',
            'page' => 'required|string|max:50',
            'icon' => 'nullable|string|max:50',
            'icon_color' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'Question is required.',
            'answer.required' => 'Answer is required.',
            'page.required' => 'Page is required.',
            'page.max' => 'Page cannot exceed 50 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
