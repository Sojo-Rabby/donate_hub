<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmailSetupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'mail_mailer' => ['required', 'string', Rule::in(['smtp', 'sendmail', 'log', 'array'])],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_scheme' => ['nullable', 'string', Rule::in(['tls', 'ssl'])],
            'mail_from_address' => ['nullable', 'email:rfc,dns', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $mailer = (string) $this->input('mail_mailer');

            if ($mailer !== 'smtp') {
                return;
            }

            if (blank($this->input('mail_host'))) {
                $validator->errors()->add('mail_host', 'Mail host is required for SMTP.');
            }

            if (blank($this->input('mail_port'))) {
                $validator->errors()->add('mail_port', 'Mail port is required for SMTP.');
            }

            if (blank($this->input('mail_from_address'))) {
                $validator->errors()->add('mail_from_address', 'From address is required for SMTP.');
            }
        });
    }
}
