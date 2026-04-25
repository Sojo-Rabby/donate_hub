<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'order_number' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:255'],
        ];
    }
}
