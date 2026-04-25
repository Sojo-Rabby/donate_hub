<?php

namespace App\Http\Requests;

use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSpecialTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    private function userCanViewAll(?object $user): bool
    {
        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $slugs = (array) call_user_func([$user, 'tyroRoleSlugs']);

        return in_array('admin', $slugs, true)
            || in_array('sub-admin', $slugs, true)
            || in_array('super-admin', $slugs, true);
    }

    public function rules(): array
    {
        $paymentMethodId = $this->input('payment_method_id');
        $paymentMethod = $paymentMethodId ? PaymentMethod::query()->find($paymentMethodId) : null;
        $requiresTransactionId = ! $paymentMethod || $paymentMethod->requiresTransactionId();
        $isAdmin = $this->userCanViewAll($this->user());

        return [
            'donor_user_id' => [
                Rule::requiredIf($isAdmin),
                $isAdmin ? 'integer' : 'prohibited',
                Rule::exists('users', 'id')->where(fn ($query) => $query->whereNull('suspended_at')),
            ],
            'donation_date' => ['required', 'date'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            'special_transaction_head_id' => [
                'required',
                'integer',
                Rule::exists('special_transaction_heads', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'transaction_id' => [$requiresTransactionId ? 'required' : 'nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->userCanViewAll($this->user()) || blank($this->input('donor_user_id'))) {
                return;
            }

            $donor = User::query()
                ->whereKey($this->input('donor_user_id'))
                ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                ->first();

            if (! $donor) {
                $validator->errors()->add('donor_user_id', 'Selected donor is invalid.');
            }
        });
    }

    public function donationPayload(): array
    {
        $validated = $this->validated();
        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);
        $transactionUserId = $this->userCanViewAll($this->user())
            ? (int) $validated['donor_user_id']
            : (int) $this->user()->id;

        return [
            'user_id' => $transactionUserId,
            'payment_method_id' => $paymentMethod->id,
            'donation_type' => Donation::TYPE_SPECIAL,
            'amount' => (float) $validated['amount'],
            'advance_payment' => 0,
            'special_transaction_head_id' => (int) $validated['special_transaction_head_id'],
            'donation_date' => $validated['donation_date'],
            'payment_month' => null,
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => $paymentMethod->requiresTransactionId() ? ($validated['transaction_id'] ?? null) : null,
            'note' => $validated['note'] ?? null,
            'status' => 'pending',
        ];
    }
}
