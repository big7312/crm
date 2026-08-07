<?php

namespace App\Interfaces\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvitationRequest extends FormRequest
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
            'email' => ['required', 'email:rfc', 'max:255'],
            'role_ids' => ['sometimes', 'array'],
            'role_ids.*' => ['uuid'],
            'expires_in_days' => ['sometimes', 'integer', 'min:1', 'max:30'],
        ];
    }

    /**
     * @return list<string>
     */
    public function roleIds(): array
    {
        return $this->array('role_ids');
    }

    public function expiresInDays(): ?int
    {
        return $this->has('expires_in_days') ? (int) $this->integer('expires_in_days') : null;
    }
}
