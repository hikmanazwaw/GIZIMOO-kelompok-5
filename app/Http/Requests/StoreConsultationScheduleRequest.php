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

        if (! $consultation instanceof Consultation) {
            return false;
        }

        if ($this->user() !== null) {
            return $this->user()->can('requestSchedule', $consultation);
        }

        return in_array(
            (int) $consultation->getKey(),
            array_map('intval', $this->session()->get(Consultation::VISITOR_SESSION_KEY, [])),
            true,
        )
            && in_array($consultation->status, [
                Consultation::STATUS_PENDING,
                Consultation::STATUS_ACCEPTED,
            ], true)
            && ! $consultation->schedules()->whereIn('status', ['pending', 'confirmed'])->exists();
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
