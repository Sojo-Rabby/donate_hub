<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNecessaryFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $fileRules = ['nullable'];

        if ($this->isMethod('post')) {
            $fileRules[0] = 'required';
        }

        $fileRules = array_merge($fileRules, [
            'file',
            'mimes:pdf,jpg,jpeg,png,webp,gif',
            'max:10240',
        ]);

        return [
            'order_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'external_link' => ['nullable', 'url', 'max:2048'],
            'upload_file' => $fileRules,
            'file_type' => ['nullable', Rule::in(['pdf', 'image'])],
        ];
    }
}
