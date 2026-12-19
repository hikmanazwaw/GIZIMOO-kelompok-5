<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');

        return $user instanceof User && ($this->user()?->can('update', $user) ?? false);
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'role' => ['required', 'in:admin,kader,keluarga'],
            'posyandu_id' => ['nullable', 'required_if:role,kader', 'exists:posyandus,id'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'balita_ids' => ['nullable', 'array'],
            'balita_ids.*' => ['integer', 'distinct', 'exists:balitas,id'],
            'ibu_hamil_ids' => ['nullable', 'array'],
            'ibu_hamil_ids.*' => ['integer', 'distinct', 'exists:ibu_hamils,id'],
        ];
    }
}
