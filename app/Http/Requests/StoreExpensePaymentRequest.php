<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreExpensePaymentRequest extends FormRequest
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
            'paid_to_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'paid_to_non_user' => ['nullable', 'string', 'max:255'],
            'expense_payment_head_id' => ['required', 'integer', 'exists:expense_payment_heads,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $paidToDonorId = (int) $this->input('paid_to_user_id');
            $paidToNonUser = trim((string) $this->input('paid_to_non_user'));

            if ($paidToDonorId !== 0 && $paidToNonUser !== '') {
                $validator->errors()->add('paid_to_non_user', 'Use either "Paid To Donor" or "Paid To Non User", not both.');
            }

            if (
                $paidToDonorId !== 0
                && ! User::query()
                    ->whereKey($paidToDonorId)
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                    ->exists()
            ) {
                $validator->errors()->add('paid_to_user_id', 'Selected donor is invalid.');
            }

            if (
                $paidToNonUser !== ''
                && ! User::query()
                    ->where('name', $paidToNonUser)
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'non-user'))
                    ->exists()
            ) {
                $validator->errors()->add('paid_to_non_user', 'Selected non-user is invalid.');
            }
        });
    }
}
