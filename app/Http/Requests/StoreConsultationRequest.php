<?php

namespace App\Http\Requests;

use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreConsultationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Consultation::class) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'consultation_category_id' => [
                'required',
                'integer',
                Rule::exists('consultation_categories', 'id')->where('is_active', true),
            ],
            'bidan_id' => [
                'required',
                'integer',
                Rule::exists('bidans', 'id')->where(fn ($query) => $query
                    ->where('status_aktif', 'Aktif')
                    ->whereNotNull('user_id')),
            ],
            'family_name' => $this->user() === null
                ? ['required', 'string', 'max:100']
                : ['prohibited'],
            'family_contact' => $this->user() === null
                ? ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/']
                : ['prohibited'],
            'balita_id' => ['nullable', 'integer', 'exists:balitas,id'],
            'ibu_hamil_id' => ['nullable', 'integer', 'exists:ibu_hamils,id'],
            'topic' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'method' => ['required', 'in:pesan,telepon,tatap_muka'],
            'availability_slot_id' => [
                'exclude_if:method,pesan',
                'required',
                'integer',
                Rule::exists('consultation_availability_slots', 'id')
                    ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->filled('balita_id') && $this->filled('ibu_hamil_id')) {
                    $validator->errors()->add('balita_id', 'Pilih satu anggota keluarga sebagai subjek konsultasi.');

                    return;
                }

                $family = $this->user();

                if ($family instanceof User) {
                    if (
                        $this->filled('balita_id')
                        && ! $family->balitas()->whereKey($this->integer('balita_id'))->exists()
                    ) {
                        $validator->errors()->add('balita_id', 'Balita tersebut tidak tertaut ke akun keluarga ini.');
                    }

                    if (
                        $this->filled('ibu_hamil_id')
                        && ! $family->ibuHamils()->whereKey($this->integer('ibu_hamil_id'))->exists()
                    ) {
                        $validator->errors()->add('ibu_hamil_id', 'Profil ibu tersebut tidak tertaut ke akun keluarga ini.');
                    }
                } else {
                    if (
                        $this->filled('balita_id')
                        && ! \App\Models\Balita::query()
                            ->where('is_public', true)
                            ->whereKey($this->integer('balita_id'))
                            ->exists()
                    ) {
                        $validator->errors()->add('balita_id', 'Profil balita ini tidak tersedia untuk pemilihan publik.');
                    }

                    if (
                        $this->filled('ibu_hamil_id')
                        && ! \App\Models\IbuHamil::query()
                            ->where('is_public', true)
                            ->whereKey($this->integer('ibu_hamil_id'))
                            ->exists()
                    ) {
                        $validator->errors()->add('ibu_hamil_id', 'Profil ibu ini tidak tersedia untuk pemilihan publik.');
                    }
                }

                if ($this->filled('availability_slot_id')) {
                    $slot = ConsultationAvailabilitySlot::query()->find($this->integer('availability_slot_id'));

                    if ($slot !== null && $slot->bidan_id !== $this->integer('bidan_id')) {
                        $validator->errors()->add('availability_slot_id', 'Pilih waktu yang tersedia dari bidan tujuan.');
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'consultation_category_id.required' => 'Kategori konsultasi wajib dipilih.',
            'bidan_id.required' => 'Bidan tujuan wajib dipilih.',
            'topic.required' => 'Topik konsultasi wajib diisi.',
            'description.required' => 'Pertanyaan atau keluhan wajib diisi.',
            'method.required' => 'Metode konsultasi wajib dipilih.',
            'availability_slot_id.required' => 'Pilih slot waktu yang tersedia untuk konsultasi terjadwal.',
        ];
    }
}
