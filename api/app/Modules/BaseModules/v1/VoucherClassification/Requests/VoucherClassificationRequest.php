<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherClassificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:voucher_classifications,name'],
            'code' => ['sometimes', 'required', 'string', 'max:255', 'unique:voucher_classifications,code'],
            'description' => ['sometimes', 'required', 'string', 'max:255'],
            'status' => ['sometimes', 'required', 'string', 'max:255'],
            'voucher_type_id' => ['required', 'uuid', 'exists:voucher_types,id'],
            'rules' => ['sometimes', 'nullable', 'array'],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:voucher_classifications,name,'.$this->route('voucher_classification')];
            $rules['code'] = ['sometimes', 'required', 'string', 'max:255', 'unique:voucher_classifications,code,'.$this->route('voucher_classification')];
            $rules['voucher_type_id'] = ['sometimes', 'required', 'uuid', 'exists:voucher_types,id'];

        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'name.unique' => 'The name has already been taken.',
            'code.required' => 'The code field is required.',
            'code.string' => 'The code must be a string.',
            'code.max' => 'The code may not be greater than 255 characters.',
            'code.unique' => 'The code has already been taken.',
            'description.required   ' => 'The description field is required.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 255 characters.',
            'status.required' => 'The status field is required.',
            'status.string' => 'The status must be a string.',
        ];
    }
}
