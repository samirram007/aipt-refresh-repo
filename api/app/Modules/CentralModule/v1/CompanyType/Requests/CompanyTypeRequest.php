<?php

namespace App\Modules\CentralModule\v1\CompanyType\Requests;

use App\Enums\ActiveInactive;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('company_type');

        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:company_types,name'],
            'code' => ['sometimes', 'nullable', 'string', 'max:255', 'unique:company_types,code'],
            'description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'required', 'string', Rule::in(ActiveInactive::getValues())],
        ];

        if ($isUpdate) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:company_types,name,'.$id];
            $rules['code'] = ['sometimes', 'nullable', 'string', 'max:255', 'unique:company_types,code,'.$id];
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
            'code.unique' => 'The code has already been taken.',
            'status.in' => 'The status must be active or inactive.',
        ];
    }
}
