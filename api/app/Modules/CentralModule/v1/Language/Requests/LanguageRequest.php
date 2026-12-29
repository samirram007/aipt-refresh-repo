<?php

namespace App\Modules\CentralModule\v1\Language\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LanguageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:languages,code'],
            'locale' => ['required', 'string', 'max:20', 'unique:languages,locale'],
            'direction' => ['sometimes', 'required', 'string', 'in:ltr,rtl'],
            'flag' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_default' => ['sometimes', 'boolean'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('language');
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
            $rules['code'] = ['sometimes', 'required', 'string', 'max:20', 'unique:languages,code,'.$id];
            $rules['locale'] = ['sometimes', 'required', 'string', 'max:20', 'unique:languages,locale,'.$id];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'code.required' => 'The code field is required.',
            'code.unique' => 'The code has already been taken.',
            'locale.required' => 'The locale field is required.',
            'locale.unique' => 'The locale has already been taken.',
            'direction.in' => 'The direction must be ltr or rtl.',
        ];
    }
}
