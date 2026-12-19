<?php

namespace App\Http\Requests;

use App\Models\Posyandu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePosyanduRequest extends FormRequest
{
    public function authorize(): bool
    {
        $posyandu = $this->route('posyandu');

        return $posyandu instanceof Posyandu && ($this->user()?->can('update', $posyandu) ?? false);
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('posyandus', 'code')->ignore($this->route('posyandu'))],
            'address' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
