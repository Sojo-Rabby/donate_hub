<?php

namespace App\Http\Requests;

use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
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
            'donation_type' => ['required', Rule::in([Donation::TYPE_MONTHLY, Donation::TYPE_ADVANCE])],
            'donation_date' => ['required', 'date'],
            'payment_month' => [$this->input('donation_type') === Donation::TYPE_MONTHLY ? 'required' : 'nullable', 'date_format:Y-m'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            'transaction_id' => [$requiresTransactionId ? 'required' : 'nullable', 'string', 'max:255'],
            'amount' => [$this->input('donation_type') === Donation::TYPE_MONTHLY ? 'required' : 'nullable', 'numeric', 'min:0'],
            'advance_payment' => [$this->input('donation_type') === Donation::TYPE_ADVANCE ? 'required' : 'nullable', 'numeric', 'min:0'],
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
}
