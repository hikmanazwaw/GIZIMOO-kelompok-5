<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Database\Query\Builder as QueryBuilder;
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
            'role' => ['required', 'in:admin,kader,keluarga,bidan'],
            'posyandu_id' => ['nullable', 'required_if:role,kader', 'exists:posyandus,id'],
            'bidan_id' => [
                'exclude_unless:role,bidan',
                'required_if:role,bidan',
                'integer',
                Rule::exists('bidans', 'id')->where(function (QueryBuilder $query): void {
                    $query->whereNull('user_id')
                        ->orWhere('user_id', $this->route('user')->getKey());
                }),
            ],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'balita_ids' => ['nullable', 'array'],
            'balita_ids.*' => ['integer', 'distinct', 'exists:balitas,id'],
            'ibu_hamil_ids' => ['nullable', 'array'],
            'ibu_hamil_ids.*' => ['integer', 'distinct', 'exists:ibu_hamils,id'],
        ];
    }
}
