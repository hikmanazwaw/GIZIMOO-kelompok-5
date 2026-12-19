<?php

namespace App\Http\Requests;

use App\Models\ImmunizationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateImmunizationScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('immunization_schedule')) ?? false;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'immunization_type_id' => ['required', 'integer', 'exists:immunization_types,id'],
            'dose' => [
                'required',
                'string',
                'max:50',
                Rule::unique('immunization_schedules')->ignore($this->route('immunization_schedule'))
                    ->where(fn ($query) => $query
                        ->where('immunization_type_id', $this->integer('immunization_type_id'))
                        ->where('region', $this->input('region'))
                        ->where('guideline_version', $this->input('guideline_version'))),
            ],
            'record_name' => ['required', 'string', 'max:100'],
            'record_type' => ['required', 'string', 'max:50'],
            'age_value' => ['required', 'integer', 'min:0', 'max:240'],
            'age_unit' => ['required', 'in:jam,hari,minggu,bulan,tahun'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'region' => ['required', 'string', 'max:120'],
            'condition_note' => ['nullable', 'string', 'max:2000'],
            'guideline_version' => ['required', 'string', 'max:160'],
            'source_title' => ['required', 'string', 'max:255'],
            'source_url' => ['required', 'url', 'max:2048'],
            'source_checked_at' => ['required', 'date', 'before_or_equal:today'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('immunization_type_id')) {
                    return;
                }

                $type = ImmunizationType::query()->find($this->integer('immunization_type_id'));

                if ($type?->category !== 'balita') {
                    $validator->errors()->add(
                        'immunization_type_id',
                        'Jadwal otomatis hanya dapat dibuat untuk imunisasi balita; jadwal ibu harus diverifikasi tenaga kesehatan.',
                    );
                }
            },
        ];
    }
}
