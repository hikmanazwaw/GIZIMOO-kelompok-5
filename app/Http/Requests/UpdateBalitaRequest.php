<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBalitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'nik_anak' => [
                'required',
                'digits:16',
                Rule::unique('balitas', 'nik_anak')->ignore($this->route('balita')),
            ],
            'nama_anak' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:today',
                'after_or_equal:'.now()->subYears(5)->toDateString(),
            ],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'posyandu_id' => ['nullable', 'exists:posyandus,id'],
            'is_public' => $this->user()?->isAdmin() ? ['sometimes', 'boolean'] : ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik_anak.required' => 'NIK anak wajib diisi.',
            'nik_anak.digits' => 'NIK anak harus terdiri dari tepat 16 angka.',
            'nik_anak.unique' => 'NIK anak ini sudah terdaftar.',
            'nama_anak.required' => 'Nama anak wajib diisi.',
            'nama_anak.string' => 'Nama anak harus berupa teks.',
            'nama_anak.max' => 'Nama anak maksimal 100 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'tanggal_lahir.after_or_equal' => 'Usia balita tidak boleh lebih dari 5 tahun.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
            'nama_ibu.string' => 'Nama ibu harus berupa teks.',
            'nama_ibu.max' => 'Nama ibu maksimal 100 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nik_anak' => 'NIK anak',
            'nama_anak' => 'nama anak',
            'jenis_kelamin' => 'jenis kelamin',
            'tanggal_lahir' => 'tanggal lahir',
            'nama_ibu' => 'nama ibu',
        ];
    }
}
