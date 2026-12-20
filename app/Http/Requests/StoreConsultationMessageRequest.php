<?php

namespace App\Http\Requests;

use App\Models\Consultation;
use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationMessageRequest extends FormRequest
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
            return $this->user()->can('sendMessage', $consultation);
        }

        return $consultation->status !== Consultation::STATUS_COMPLETED
            && $consultation->status !== Consultation::STATUS_DECLINED
            && in_array(
                (int) $consultation->getKey(),
                array_map('intval', $this->session()->get(Consultation::VISITOR_SESSION_KEY, [])),
                true,
            );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Isi pesan wajib ditulis.',
            'body.max' => 'Pesan maksimal 3000 karakter.',
        ];
    }
}
