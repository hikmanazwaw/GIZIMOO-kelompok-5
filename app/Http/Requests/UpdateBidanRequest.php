<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBidanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_bidan' => ['required', 'string', 'max:100'],
            'nomor_str' => ['nullable', 'string', 'max:30', Rule::unique('bidans')->ignore($this->route('bidan'))],
            'nomor_sipb' => ['nullable', 'string', 'max:30', Rule::unique('bidans')->ignore($this->route('bidan'))],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100', Rule::unique('bidans')->ignore($this->route('bidan'))],
            'tempat_praktik' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'jadwal_praktik' => ['nullable', 'string', 'max:150'],
            'status_aktif' => ['required', 'in:Aktif,Nonaktif,Cuti'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreBidanRequest)->messages();
    }
}
