<?php

namespace App\Modules\CentralModule\v1\Tenant\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenantRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:central.tenants,email'],
            'password' => ['required', 'string', 'min:6', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required', 'string'],
            'tenantName' => ['nullable', 'string', 'max:255'],
            'tenantSlug' => ['nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/'],
            'fiscalYear' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'domain' => ['nullable', 'string', 'max:253'],
            'plan' => ['nullable', 'string', 'max:50'],
        ];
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
            'password.same' => 'The password and confirm password must match.',
            'passwordConfirmation.required' => 'The confirm password field is required.',
        ];
    }
}
