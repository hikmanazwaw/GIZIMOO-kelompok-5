<?php

namespace App\Http\Requests;

use App\Models\Posyandu;
use Illuminate\Foundation\Http\FormRequest;

class StorePosyanduRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Posyandu::class) ?? false;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', 'alpha_dash', 'unique:posyandus,code'],
            'address' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
