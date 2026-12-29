<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Requests;

use App\Enums\ActiveInactive;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HsnSacCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'code' => ['required', 'string', 'max:255', 'unique:hsn_sac_codes,code'],
            'description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'required', 'string', Rule::in(ActiveInactive::getValues())],
            'type' => ['sometimes', 'required', 'string', Rule::in(['hsn', 'sac'])],
            'gst_slab_id' => ['sometimes', 'nullable', 'uuid'],
            'gst_category_id' => ['sometimes', 'nullable', 'uuid'],
            'gst_type' => ['sometimes', 'nullable', 'string', Rule::in(['cgst_sgst', 'igst'])],
            'is_gst_inclusive' => ['sometimes', 'boolean'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('hsn_sac_code');
            $rules['code'] = ['sometimes', 'required', 'string', 'max:255', 'unique:hsn_sac_codes,code,'.$id];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'code.required' => 'The code field is required.',
            'code.string' => 'The code must be a string.',
            'code.max' => 'The code may not be greater than 255 characters.',
            'code.unique' => 'The code has already been taken.',
            'type.in' => 'The type must be hsn or sac.',
            'gst_type.in' => 'The gst_type must be cgst_sgst or igst.',
        ];
    }
}
