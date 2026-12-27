<?php

namespace App\Modules\BaseModules\v1\Document\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', ...DocumentRequest::FILE_RULES],
        ];
    }
}
