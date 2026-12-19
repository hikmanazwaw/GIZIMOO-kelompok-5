<?php

namespace App\Http\Requests;

use App\Models\ConsultationAvailabilitySlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreConsultationAvailabilitySlotRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', ConsultationAvailabilitySlot::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bidan_id' => $this->user()?->isAdmin()
                ? [
                    'required',
                    'integer',
                    Rule::exists('bidans', 'id')->where('status_aktif', 'Aktif'),
                ]
                : ['prohibited'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['starts_at', 'ends_at', 'bidan_id'])) {
                    return;
                }

                $bidanId = $this->user()?->isAdmin()
                    ? $this->integer('bidan_id')
                    : $this->user()?->bidan?->getKey();

                if ($bidanId === null) {
                    return;
                }

                $overlaps = ConsultationAvailabilitySlot::query()
                    ->where('bidan_id', $bidanId)
                    ->where('starts_at', '<', $this->date('ends_at'))
                    ->where('ends_at', '>', $this->date('starts_at'))
                    ->exists();

                if ($overlaps) {
                    $validator->errors()->add('starts_at', 'Waktu ini bertumpang tindih dengan slot bidan yang sudah tersimpan.');
                }
            },
        ];
    }
}
