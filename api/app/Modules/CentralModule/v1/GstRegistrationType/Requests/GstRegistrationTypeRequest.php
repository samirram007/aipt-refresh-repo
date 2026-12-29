<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Requests;

use App\Enums\ActiveInactive;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GstRegistrationTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:gst_registration_types,name'],
            'status' => ['sometimes', 'required', 'string', Rule::in(ActiveInactive::getValues())],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('gst_registration_type');
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:gst_registration_types,name,'.$id];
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
            'status.in' => 'The status must be active or inactive.',
        ];
    }
}
