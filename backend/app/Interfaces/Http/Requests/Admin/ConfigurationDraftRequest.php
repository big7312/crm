<?php

namespace App\Interfaces\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ConfigurationDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'definition_id' => ['required', 'uuid'],
            'payload' => ['required', 'array'],
            'change_summary' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
