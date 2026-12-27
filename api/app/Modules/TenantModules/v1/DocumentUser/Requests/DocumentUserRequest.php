<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                'accessLevel' => ['required', Rule::in(['view', 'edit', 'manage'])],
            ];
        }

        return [
            'userId' => ['required', 'uuid'],
            'accessLevel' => ['sometimes', Rule::in(['view', 'edit', 'manage'])],
        ];
    }
}
