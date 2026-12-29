<?php

namespace App\Modules\CentralModule\v1\Company\Requests;

use App\Enums\ActiveInactive;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:255', Rule::unique('companies')],
            'status' => ['sometimes', 'required', 'string', Rule::in(ActiveInactive::getValues())],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('company');
            $rules['email'] = ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('companies')->ignore($id)];
        } else {
            $rules['email'][] = Rule::unique('companies');
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.string' => 'The email must be a string.',
            'email.email' => 'The email must be a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'email.unique' => 'The email has already been taken.',
        ];
    }
}
