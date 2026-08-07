<?php

namespace App\Interfaces\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:96', 'regex:/^[a-z0-9][a-z0-9-]*$/'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'parent_team_id' => ['nullable', 'uuid'],
            'status' => ['prohibited'],
            'tenant_id' => ['prohibited'],
        ];
    }

    /**
     * @return array{key: string, name: string, description?: string|null, parent_team_id?: string|null}
     */
    public function teamAttributes(): array
    {
        return [
            'key' => $this->string('key')->toString(),
            'name' => $this->string('name')->toString(),
            'description' => $this->filled('description') ? $this->string('description')->toString() : null,
            'parent_team_id' => $this->filled('parent_team_id') ? $this->string('parent_team_id')->toString() : null,
        ];
    }
}
