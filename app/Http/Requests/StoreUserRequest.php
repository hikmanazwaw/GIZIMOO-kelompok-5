<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,kader,keluarga,bidan'],
            'posyandu_id' => ['nullable', 'required_if:role,kader', 'exists:posyandus,id'],
            'bidan_id' => [
                'exclude_unless:role,bidan',
                'required_if:role,bidan',
                'integer',
                Rule::exists('bidans', 'id')->whereNull('user_id'),
            ],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'balita_ids' => ['nullable', 'array'],
            'balita_ids.*' => ['integer', 'distinct', 'exists:balitas,id'],
            'ibu_hamil_ids' => ['nullable', 'array'],
            'ibu_hamil_ids.*' => ['integer', 'distinct', 'exists:ibu_hamils,id'],
        ];
    }
}
