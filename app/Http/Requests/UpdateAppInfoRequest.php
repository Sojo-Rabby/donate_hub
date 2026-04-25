<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'app_name' => ['required', 'string', 'max:255'],
            'app_footer' => ['nullable', 'string', 'max:500'],
            'app_logo' => ['nullable', 'image', 'mimes:png', 'max:5120'],
            'auto_txn_mode' => ['required', 'in:monthly,daily'],
            'auto_txn_day' => ['required', 'integer', 'min:1', 'max:28'],
            'auto_txn_time' => ['required', 'date_format:H:i'],
        ];
    }
}
