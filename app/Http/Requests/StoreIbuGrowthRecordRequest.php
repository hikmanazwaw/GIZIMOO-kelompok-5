<?php

namespace App\Http\Requests;

use App\Models\IbuHamil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreIbuGrowthRecordRequest extends FormRequest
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
            'ibu_hamil_id' => ['required', 'integer', 'exists:ibu_hamils,id'],
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'usia_kehamilan' => ['nullable', 'string', 'max:50'],
            'berat_badan' => ['required', 'numeric', 'min:25', 'max:200'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:100', 'max:220'],
            'lingkar_lengan_atas' => ['required', 'numeric', 'min:10', 'max:60'],
            'tekanan_darah' => ['nullable', 'string', 'max:20'],
            'kadar_hb' => ['nullable', 'numeric', 'min:3', 'max:20'],
            'pemberian_ttd' => ['nullable', 'boolean'],
            'status_gizi' => ['required', 'in:Normal,Risiko KEK,KEK'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['ibu_hamil_id', 'tanggal_pemeriksaan'])) {
                    return;
                }

                $ibuHamil = IbuHamil::query()->find($this->integer('ibu_hamil_id'));
                $tanggalPemeriksaan = $this->date('tanggal_pemeriksaan');

                if ($ibuHamil === null || $tanggalPemeriksaan === null) {
                    return;
                }

                if ($tanggalPemeriksaan->lt(Carbon::parse($ibuHamil->hpht))) {
                    $validator->errors()->add(
                        'tanggal_pemeriksaan',
                        'Tanggal pemeriksaan tidak boleh lebih awal daripada HPHT ibu.',
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'ibu_hamil_id.required' => 'Ibu hamil wajib dipilih.',
            'ibu_hamil_id.integer' => 'Ibu hamil yang dipilih tidak valid.',
            'ibu_hamil_id.exists' => 'Ibu hamil yang dipilih tidak tersedia.',
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal_pemeriksaan.date' => 'Tanggal pemeriksaan harus berupa tanggal yang valid.',
            'tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh melebihi tanggal hari ini.',
            'usia_kehamilan.max' => 'Usia kehamilan maksimal 50 karakter.',
            'berat_badan.required' => 'Berat badan wajib diisi.',
            'berat_badan.numeric' => 'Berat badan harus berupa angka.',
            'berat_badan.min' => 'Berat badan minimal 25 kg.',
            'berat_badan.max' => 'Berat badan maksimal 200 kg.',
            'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
            'tinggi_badan.min' => 'Tinggi badan minimal 100 cm.',
            'tinggi_badan.max' => 'Tinggi badan maksimal 220 cm.',
            'lingkar_lengan_atas.required' => 'Lingkar lengan atas wajib diisi.',
            'lingkar_lengan_atas.numeric' => 'Lingkar lengan atas harus berupa angka.',
            'lingkar_lengan_atas.min' => 'Lingkar lengan atas minimal 10 cm.',
            'lingkar_lengan_atas.max' => 'Lingkar lengan atas maksimal 60 cm.',
            'tekanan_darah.max' => 'Tekanan darah maksimal 20 karakter.',
            'kadar_hb.numeric' => 'Kadar Hb harus berupa angka.',
            'kadar_hb.min' => 'Kadar Hb minimal 3 g/dL.',
            'kadar_hb.max' => 'Kadar Hb maksimal 20 g/dL.',
            'pemberian_ttd.boolean' => 'Status pemberian TTD tidak valid.',
            'status_gizi.required' => 'Status gizi wajib dipilih.',
            'status_gizi.in' => 'Status gizi tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
