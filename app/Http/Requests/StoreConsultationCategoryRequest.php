<?php

namespace App\Http\Requests;

use App\Models\ConsultationCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $category = $this->route('consultation_category');

        return $this->user()?->can(
            $category instanceof ConsultationCategory ? 'update' : 'create',
            $category instanceof ConsultationCategory ? $category : ConsultationCategory::class,
        ) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $category = $this->route('consultation_category');

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('consultation_categories', 'name')->ignore($category),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'between:0,1000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
