<?php

namespace App\Http\Requests;

use App\Models\Balita;
use App\Models\GrowthRecord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateGrowthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'exists:balitas,id'],
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'berat_badan' => ['required', 'numeric', 'min:0.5', 'max:40'],
            'tinggi_badan' => ['required', 'numeric', 'min:20', 'max:150'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:20', 'max:60'],
            'status_gizi' => ['required', 'string', Rule::in(GrowthRecord::STATUS_OPTIONS)],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['balita_id', 'tanggal_pemeriksaan'])) {
                    return;
                }

                $balita = Balita::query()->find($this->input('balita_id'));

                if ($balita !== null && Carbon::parse($this->input('tanggal_pemeriksaan'))->lt($balita->tanggal_lahir)) {
                    $validator->errors()->add(
                        'tanggal_pemeriksaan',
                        'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir balita.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists' => 'Balita yang dipilih tidak ditemukan.',
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal_pemeriksaan.date' => 'Tanggal pemeriksaan harus berupa tanggal yang valid.',
            'tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh melebihi hari ini.',
            'berat_badan.required' => 'Berat badan wajib diisi.',
            'berat_badan.numeric' => 'Berat badan harus berupa angka.',
            'berat_badan.min' => 'Berat badan minimal 0,5 kg.',
            'berat_badan.max' => 'Berat badan maksimal 40 kg.',
            'tinggi_badan.required' => 'Tinggi badan wajib diisi.',
            'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
            'tinggi_badan.min' => 'Tinggi badan minimal 20 cm.',
            'tinggi_badan.max' => 'Tinggi badan maksimal 150 cm.',
            'lingkar_kepala.numeric' => 'Lingkar kepala harus berupa angka.',
            'lingkar_kepala.min' => 'Lingkar kepala minimal 20 cm.',
            'lingkar_kepala.max' => 'Lingkar kepala maksimal 60 cm.',
            'status_gizi.required' => 'Status gizi wajib diisi.',
            'status_gizi.string' => 'Status gizi harus berupa teks.',
            'status_gizi.in' => 'Status gizi harus dipilih dari kategori yang tersedia.',
            'catatan.string' => 'Catatan pemeriksaan harus berupa teks.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'balita_id' => 'balita',
            'tanggal_pemeriksaan' => 'tanggal pemeriksaan',
            'berat_badan' => 'berat badan',
            'tinggi_badan' => 'tinggi badan',
            'lingkar_kepala' => 'lingkar kepala',
            'status_gizi' => 'status gizi',
            'catatan' => 'catatan',
        ];
    }
}
