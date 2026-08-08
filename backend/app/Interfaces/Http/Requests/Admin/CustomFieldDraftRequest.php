<?php

namespace App\Interfaces\Http\Requests\Admin;

use App\Support\Configuration\CustomFieldTypeRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomFieldDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'module_id' => ['required', 'uuid'],
            'api_name' => ['required', 'string', 'max:160', 'regex:/^[a-z][a-z0-9_]*$/'],
            'label' => ['required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'field_type' => ['required', 'string', Rule::in(CustomFieldTypeRegistry::keys())],
            'is_required' => ['sometimes', 'boolean'],
            'searchable' => ['sometimes', 'boolean'],
            'filterable' => ['sometimes', 'boolean'],
            'sortable' => ['sometimes', 'boolean'],
            'unique_value' => ['sometimes', 'boolean'],
            'sensitivity_classification' => ['sometimes', 'string', Rule::in(['standard', 'personal', 'sensitive'])],
            'default_value' => ['sometimes', 'nullable', 'array'],
            'options' => ['sometimes', 'array', 'max:50'],
            'options.*.value' => ['required_with:options', 'string', 'max:160', 'regex:/^[a-z][a-z0-9_]*$/'],
            'options.*.label' => ['required_with:options', 'string', 'max:255'],
            'options.*.color' => ['sometimes', 'nullable', 'string', 'max:32'],
            'change_summary' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
