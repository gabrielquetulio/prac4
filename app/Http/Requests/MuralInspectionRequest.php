<?php

namespace App\Http\Requests;

use App\Models\MuralInspection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MuralInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // routes are already protected by the auth middleware
    }

    public function rules(): array
    {
        // When editing, the current record may keep its own code + date.
        $current = $this->route('inspection');

        return [
            'mural_code' => [
                'required', 'string', 'max:50',
                // Reject the same mural code on the same inspection date.
                Rule::unique('mural_inspections', 'mural_code')
                    ->where('inspection_date', $this->input('inspection_date'))
                    ->ignore($current?->id),
            ],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => ['required', Rule::in(MuralInspection::SITE_TYPES)],
            'inspection_date' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', Rule::in(MuralInspection::CONDITIONS)],
            'affected_area_percent' => ['required', 'integer', 'between:0,100'],
            'inspection_notes' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'mural_code.unique' => 'This mural already has an inspection recorded on that date.',
            'inspection_date.before_or_equal' => 'The inspection date cannot be in the future.',
            'affected_area_percent.integer' => 'Affected area must be a whole number.',
            'affected_area_percent.between' => 'Affected area must be between 0 and 100.',
            'site_type.in' => 'Choose Park, School, Public Market, or Community Center.',
            'condition.in' => 'Choose Good, Faded, Peeling, or Damaged.',
        ];
    }
}