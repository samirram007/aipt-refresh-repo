<?php

namespace App\Modules\CentralModule\v1\Tenant\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('tenant');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:central.tenants,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['sometimes', 'string', 'in:admin,user'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];

        if ($isUpdate) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
            $rules['email'] = ['sometimes', 'required', 'string', 'email', 'max:255', 'unique:central.tenants,email,'.$id];
            $rules['password'] = ['sometimes', 'required', 'string', 'min:6'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'The email has already been taken.',
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must have at least 6 characters.',
            'role.in' => 'The role must be admin or user.',
        ];
    }
}
