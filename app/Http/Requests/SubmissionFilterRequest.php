<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmissionFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['nullable', 'in:open,resolved'],
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'page' => ['sometimes', 'required', 'integer', 'min:1'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('submissions.index');
    }
}
