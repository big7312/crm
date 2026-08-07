<?php

namespace App\Interfaces\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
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
            'permission_set_ids' => ['sometimes', 'array'],
            'permission_set_ids.*' => ['uuid'],
            'status' => ['prohibited'],
            'tenant_id' => ['prohibited'],
            'is_system_managed' => ['prohibited'],
        ];
    }

    /**
     * @return array{key: string, name: string, description?: string|null, permission_set_ids?: list<string>}
     */
    public function roleAttributes(): array
    {
        return [
            'key' => $this->string('key')->toString(),
            'name' => $this->string('name')->toString(),
            'description' => $this->filled('description') ? $this->string('description')->toString() : null,
            'permission_set_ids' => $this->array('permission_set_ids'),
        ];
    }
}
