<?php

namespace App\Http\Requests\Team;

use App\Models\TeamMember;
use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', TeamMember::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'role' => 'required|string|max:200',
            'role_color' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5048',
            'experience' => 'nullable|string|max:50',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
            'social' => 'nullable|array',
            'social.*' => 'array',
            'social.*.platform' => 'required|string|max:50',
            'social.*.url' => 'required|url|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Team member name is required.',
            'name.max' => 'Name cannot exceed 200 characters.',
            'role.required' => 'Role is required.',
            'role.max' => 'Role cannot exceed 200 characters.',
            'image.file' => 'The image must be a file.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, GIF, or WebP file.',
            'image.max' => 'The image cannot exceed 5MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'skills' => $this->input('skills', []),
            'social' => $this->input('social', []),
        ]);
    }
}
