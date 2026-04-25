<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LoanService
{
    public function isAdmin(?User $user): bool
    {
        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $slugs = (array) $user->tyroRoleSlugs();

        return in_array('admin', $slugs, true)
            || in_array('sub-admin', $slugs, true)
            || in_array('super-admin', $slugs, true);
    }

    public function refreshLoanStatus(Loan $loan): Loan
    {
        $remaining = max(0, (float) $loan->remaining_amount);
        $status = Loan::STATUS_ACTIVE;

        if ($remaining <= 0) {
            $status = Loan::STATUS_COMPLETED;
        } elseif ($loan->last_payment_date && $loan->last_payment_date->isPast() && ! $loan->last_payment_date->isToday()) {
            $status = Loan::STATUS_OVERDUE;
        }

        if ($loan->status !== $status) {
            $loan->forceFill(['status' => $status])->save();
        }

        return $loan->refresh();
    }

    public function refreshOverdueLoans(): void
    {
        if (! Schema::hasTable('loans')) {
            return;
        }

        Loan::query()
            ->where('remaining_amount', '>', 0)
            ->whereDate('last_payment_date', '<', now()->toDateString())
            ->where('status', '!=', Loan::STATUS_OVERDUE)
            ->update(['status' => Loan::STATUS_OVERDUE, 'updated_at' => now()]);
    }

    public function closingBalance(): float
    {
        if (! Schema::hasTable('donations')) {
            return 0.0;
        }

        $approved = Donation::query()->where('status', 'approved');

        $monthlyDeposit = (float) (clone $approved)->where('donation_type', Donation::TYPE_MONTHLY)->sum('amount');
        $specialDeposit = (float) (clone $approved)->where('donation_type', Donation::TYPE_SPECIAL)->sum('amount');
        $income = (float) (clone $approved)->where('donation_type', Donation::TYPE_INCOME)->sum('amount');
        $expense = (float) (clone $approved)->where('donation_type', Donation::TYPE_EXPENSE)->sum('amount');
        $advance = (float) (clone $approved)->where('donation_type', Donation::TYPE_ADVANCE)->sum('advance_payment');
        $fromAdvance = (float) (clone $approved)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'))
            ->sum('amount');

        $baseClosingBalance = $monthlyDeposit + $specialDeposit + $income - $expense + max(0, $advance - $fromAdvance);

        return max(0, $baseClosingBalance - $this->outstandingLoanAmount());
    }

    public function outstandingLoanAmount(): float
    {
        if (! Schema::hasTable('loans')) {
            return 0.0;
        }

        return (float) Loan::query()
            ->where('status', '!=', Loan::STATUS_COMPLETED)
            ->sum('remaining_amount');
    }

    public function summary(): array
    {
        if (! Schema::hasTable('loans')) {
            return [
                'total_given' => 0.0,
                'total_recovered' => 0.0,
                'total_due' => 0.0,
                'overdue_count' => 0,
            ];
        }

        $this->refreshOverdueLoans();

        return [
            'total_given' => (float) Loan::query()->sum('loan_amount'),
            'total_recovered' => (float) Loan::query()->sum('paid_amount'),
            'total_due' => (float) Loan::query()->where('remaining_amount', '>', 0)->sum('remaining_amount'),
            'overdue_count' => (int) Loan::query()
                ->where('status', Loan::STATUS_OVERDUE)
                ->where('remaining_amount', '>', 0)
                ->count(),
        ];
    }

    public function approvePayment(LoanPayment $payment, User $admin): void
    {
        DB::transaction(function () use ($payment, $admin) {
            $payment = LoanPayment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === LoanPayment::STATUS_APPROVED) {
                return;
            }

            $loan = Loan::query()
                ->whereKey($payment->loan_id)
                ->lockForUpdate()
                ->firstOrFail();

            $approvedAmount = min((float) $payment->payment_amount, (float) $loan->remaining_amount);

            $loan->paid_amount = (float) $loan->paid_amount + $approvedAmount;
            $loan->remaining_amount = max(0, (float) $loan->remaining_amount - $approvedAmount);
            $loan->status = $loan->remaining_amount <= 0
                ? Loan::STATUS_COMPLETED
                : ($loan->last_payment_date->isPast() && ! $loan->last_payment_date->isToday() ? Loan::STATUS_OVERDUE : Loan::STATUS_ACTIVE);
            $loan->save();

            $payment->update([
                'payment_amount' => $approvedAmount,
                'status' => LoanPayment::STATUS_APPROVED,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);
        });
    }
}
