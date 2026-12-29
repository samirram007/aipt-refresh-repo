<?php

namespace App\Modules\BaseModules\v1\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'email' => ['required', 'string', 'email', 'max:255', 'exists:central.tenants,email'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.exists' => 'The provided email does not exist.',
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must have at least 6 characters.',
        ];
    }
}
