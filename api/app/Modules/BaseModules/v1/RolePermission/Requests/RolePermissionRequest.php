<?php

namespace App\Modules\BaseModules\v1\RolePermission\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'role_id' => ['required', 'uuid', 'exists:roles,id'],
            'app_module_feature_id' => ['required', 'uuid', 'exists:central.app_module_features,id'],
            'is_allowed' => ['required', 'boolean'],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // $id = $this->route('role_permission');
            $rules['role_id'] = ['sometimes', 'uuid', 'exists:roles,id'];
            $rules['app_module_feature_id'] = ['sometimes', 'uuid', 'exists:central.app_module_features,id'];
            $rules['is_allowed'] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'is_allowed.required' => 'The is_allowed field is required.',
            'is_allowed.boolean' => 'The is_allowed field must be true or false.',
            'role_id.required' => 'The role_id field is required.',
            'role_id.uuid' => 'The role_id field must be a valid UUID.',
            'role_id.exists' => 'The selected role_id is invalid.',
            'app_module_feature_id.required' => 'The app_module_feature_id field is required.',
            'app_module_feature_id.uuid' => 'The app_module_feature_id field must be a valid UUID.',
            'app_module_feature_id.exists' => 'The selected app_module_feature_id is invalid.',
        ];
    }
}
