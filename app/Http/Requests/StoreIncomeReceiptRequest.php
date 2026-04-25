<?php

namespace App\Http\Requests;

use App\Models\IncomeReceiptHead;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreIncomeReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'donation_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_from_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'paid_from_non_user' => ['nullable', 'string', 'max:255'],
            'income_receipt_head_id' => ['required', 'integer', 'exists:income_receipt_heads,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $paidFromDonorId = (int) $this->input('paid_from_user_id');
            $paidFromNonUser = trim((string) $this->input('paid_from_non_user'));

            if ($paidFromDonorId !== 0 && $paidFromNonUser !== '') {
                $validator->errors()->add('paid_from_non_user', 'Use either "Paid From Donor" or "Paid From Non User", not both.');
            }

            if (
                $paidFromDonorId !== 0
                && ! User::query()
                    ->whereKey($paidFromDonorId)
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                    ->exists()
            ) {
                $validator->errors()->add('paid_from_user_id', 'Selected donor is invalid.');
            }

            if (
                $paidFromNonUser !== ''
                && ! User::query()
                    ->where('name', $paidFromNonUser)
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'non-user'))
                    ->exists()
            ) {
                $validator->errors()->add('paid_from_non_user', 'Selected non-user is invalid.');
            }
        });
    }
}
