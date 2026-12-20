<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateIbuHamilRequest extends FormRequest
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
            'nik_ibu' => [
                'required',
                'digits:16',
                Rule::unique('ibu_hamils', 'nik_ibu')->ignore($this->route('ibu_hamil')),
            ],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:15'],
            'nama_suami' => ['nullable', 'string', 'max:100'],
            'kehamilan_ke' => ['required', 'integer', 'min:1', 'max:20'],
            'hpht' => ['required', 'date', 'before_or_equal:today'],
            'hpl' => ['required', 'date', 'after:hpht'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O'],
            'berat_badan_awal' => ['nullable', 'numeric', 'min:20', 'max:200'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:100', 'max:220'],
            'status_kehamilan' => ['required', 'in:Hamil,Melahirkan,Selesai'],
            'catatan' => ['nullable', 'string'],
            'posyandu_id' => ['nullable', 'exists:posyandus,id'],
            'is_public' => $this->user()?->isAdmin() ? ['sometimes', 'boolean'] : ['prohibited'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['tanggal_lahir', 'hpht'])) {
                    return;
                }

                $tanggalLahir = $this->date('tanggal_lahir');
                $hpht = $this->date('hpht');

                if ($tanggalLahir === null || $hpht === null) {
                    return;
                }

                if ($tanggalLahir->greaterThanOrEqualTo($hpht)) {
                    $validator->errors()->add('tanggal_lahir', 'Tanggal lahir ibu harus lebih awal daripada HPHT.');
                }

                $age = $tanggalLahir->diff($hpht);

                if ($age->y < 15 || $age->y > 55) {
                    $validator->errors()->add('tanggal_lahir', 'Usia ibu pada saat kehamilan harus berada pada rentang 15 sampai 55 tahun.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return (new StoreIbuHamilRequest)->messages();
    }
}
