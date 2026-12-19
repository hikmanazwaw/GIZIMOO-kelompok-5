<?php

namespace App\Http\Requests;

use App\Models\IbuHamil;
use App\Models\MaternalTetanusStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreMaternalTetanusStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ibuHamil = $this->route('ibu_hamil');

        if (! $ibuHamil instanceof IbuHamil) {
            $ibuHamil = IbuHamil::query()->find($ibuHamil);
        }

        return $ibuHamil !== null
            && ($this->user()?->can('create', [MaternalTetanusStatus::class, $ibuHamil]) ?? false);
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            't_status' => ['required', 'in:T1,T2,T3,T4,T5,Belum Diketahui'],
            'verified_dose_count' => ['nullable', 'integer', 'between:0,5'],
            'last_dose_date' => ['nullable', 'date', 'before_or_equal:screened_at'],
            'screened_at' => ['required', 'date', 'before_or_equal:today'],
            'recommended_next_dose_date' => ['nullable', 'date', 'after_or_equal:screened_at'],
            'verification_note' => ['nullable', 'string', 'max:2000'],
            'verified_bidan_id' => [
                'nullable',
                'integer',
                Rule::exists('bidans', 'id')->where('status_aktif', 'Aktif'),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('recommended_next_dose_date') && ! $this->filled('verified_bidan_id')) {
                    $validator->errors()->add(
                        'verified_bidan_id',
                        'Tanggal tindak lanjut hanya dapat dicatat setelah diverifikasi oleh bidan.',
                    );
                }
            },
        ];
    }
}
