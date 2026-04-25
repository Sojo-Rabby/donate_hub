<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDonorBasicInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'ssc_batch_year' => ['required', 'integer', 'digits:4', 'min:1950', 'max:'.(date('Y') + 1)],
            'occupation' => ['required', 'string', 'max:255'],
            'ssc_school_name' => ['required', 'string', 'max:255'],
            'hsc_college_name' => ['required', 'string', 'max:255'],
            'present_address' => ['required', 'string', 'max:1000'],
            'permanent_address' => ['required', 'string', 'max:1000'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$userId],
            'phone_number' => ['required', 'string', 'max:30'],
            'monthly_subscription_amount' => ['required', 'numeric', 'min:0'],
        ];
    }
}
