<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Requests;

use App\Enums\QuantityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UniqueQuantityCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:unique_quantity_codes,name'],
            'code' => ['required', 'string', 'max:255', 'unique:unique_quantity_codes,code'],
            'quantity_type' => ['sometimes', 'required', 'string', Rule::in(QuantityType::getValues())],
            'description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'required', 'string', 'max:255'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('unique_quantity_code');
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:unique_quantity_codes,name,'.$id];
            $rules['code'] = ['sometimes', 'required', 'string', 'max:255', 'unique:unique_quantity_codes,code,'.$id];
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
            'quantity_type.in' => 'The quantity type is not valid.',
        ];
    }
}
