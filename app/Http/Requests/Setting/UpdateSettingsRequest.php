<?php

namespace App\Http\Requests\Setting;

use App\Services\Setting\SettingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()->is_admin;
    }

    public function rules(): array
    {
        $group = $this->input('group', 'general');
        $keys = SettingService::GROUPS[$group] ?? [];

        $rules = [
            'group' => ['required', Rule::in(array_keys(SettingService::GROUPS))],
        ];

        foreach ($keys as $key) {
            $rules[$key] = 'nullable|string|max:5000';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'group.required' => 'Settings group is required.',
            'group.in' => 'Invalid settings group.',
        ];
    }
}
