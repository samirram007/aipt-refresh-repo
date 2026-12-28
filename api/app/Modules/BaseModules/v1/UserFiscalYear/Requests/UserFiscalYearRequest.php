<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserFiscalYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'user_id' => ['sometimes', 'nullable', 'uuid', 'exists:users,id'],
            'fiscal_year_id' => ['sometimes', 'required', 'uuid', 'exists:fiscal_years,id'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', function (string $attribute, mixed $value, \Closure $fail): void {
                $start = $this->input('start_date');
                if (is_string($start) && is_string($value) && strtotime($value) < strtotime($start)) {
                    $fail('The end date must be on or after the start date.');
                }
            }],
            'current_date' => ['sometimes', 'date', function (string $attribute, mixed $value, \Closure $fail): void {
                $start = $this->input('start_date');
                $end = $this->input('end_date');
                if (is_string($start) && is_string($value) && strtotime($value) < strtotime($start)) {
                    $fail('The current date must be on or after the start date.');
                }
                if (is_string($end) && is_string($value) && strtotime($value) > strtotime($end)) {
                    $fail('The current date must be on or before the end date.');
                }
            }],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('user_fiscal_year');
            $rules['user_id'] = ['sometimes', 'nullable', 'uuid', 'unique:user_fiscal_years,user_id,'.$id];
            $rules['fiscal_year_id'] = ['sometimes', 'required', 'uuid', 'exists:fiscal_years,id'];

        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'The user ID is required.',
            'user_id.uuid' => 'The user ID must be a valid UUID.',
            'user_id.exists' => 'The selected user ID does not exist.',
            'fiscal_year_id.required' => 'The fiscal year ID is required.',
            'fiscal_year_id.uuid' => 'The fiscal year ID must be a valid UUID.',
            'fiscal_year_id.exists' => 'The selected fiscal year ID does not exist.',
        ];
    }
}
