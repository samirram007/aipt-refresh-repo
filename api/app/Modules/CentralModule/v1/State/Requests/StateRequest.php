<?php

namespace App\Modules\CentralModule\v1\State\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:states,name'],
            'code' => ['required', 'string', 'max:255', 'unique:states,code'],
            'country_id' => ['required', 'uuid', 'exists:countries,id'],
            'gst_code' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('state');
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:states,name,'.$id];
            $rules['code'] = ['sometimes', 'required', 'string', 'max:255', 'unique:states,code,'.$id];
            $rules['country_id'] = ['sometimes', 'required', 'uuid', 'exists:countries,id'];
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
            'code.unique' => 'The code has already been taken.',
            'country_id.exists' => 'The country does not exist.',
        ];
    }
}
