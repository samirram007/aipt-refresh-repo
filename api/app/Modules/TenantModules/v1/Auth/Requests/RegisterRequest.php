<?php

namespace App\Modules\TenantModules\v1\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|same:passwordConfirmation',
            'passwordConfirmation' => 'required|string',
            'organizationName' => 'required|string|max:255',
            'organizationSlug' => 'required|string|max:63|regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/',
            'fiscalYear' => 'nullable|integer|min:2000|max:2100',
            'domain' => ['nullable', 'string', 'max:253', 'regex:/^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/'],
            'plan' => 'nullable|string|max:50',
        ];
    }
}
