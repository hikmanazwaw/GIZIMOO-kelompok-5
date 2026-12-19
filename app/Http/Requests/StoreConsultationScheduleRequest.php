<?php

namespace App\Http\Requests;

use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreConsultationScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $consultation = $this->route('consultation');

        return $consultation instanceof Consultation
            && ($this->user()?->can('requestSchedule', $consultation) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'availability_slot_id' => [
                'required',
                'integer',
                Rule::exists('consultation_availability_slots', 'id')
                    ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE),
            ],
            'method' => ['required', 'in:telepon,tatap_muka'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('availability_slot_id')) {
                    return;
                }

                $consultation = $this->route('consultation');
                $slot = ConsultationAvailabilitySlot::query()->find($this->integer('availability_slot_id'));

                if (
                    $consultation instanceof Consultation
                    && $slot !== null
                    && $slot->bidan_id !== $consultation->bidan_id
                ) {
                    $validator->errors()->add('availability_slot_id', 'Pilih slot dari bidan yang menangani konsultasi ini.');
                }
            },
        ];
    }
}
