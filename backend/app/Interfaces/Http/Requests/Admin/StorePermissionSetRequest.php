<?php

namespace App\Interfaces\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePermissionSetRequest extends FormRequest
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
            'key' => ['required', 'string', 'max:96', 'regex:/^[a-z0-9][a-z0-9-]*$/'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'permission_keys' => ['sometimes', 'array'],
            'permission_keys.*' => ['string', 'max:160'],
            'status' => ['prohibited'],
            'tenant_id' => ['prohibited'],
            'is_system_managed' => ['prohibited'],
        ];
    }

    /**
     * @return array{key: string, name: string, description?: string|null, permission_keys?: list<string>}
     */
    public function permissionSetAttributes(): array
    {
        return [
            'key' => $this->string('key')->toString(),
            'name' => $this->string('name')->toString(),
            'description' => $this->filled('description') ? $this->string('description')->toString() : null,
            'permission_keys' => $this->array('permission_keys'),
        ];
    }
}
