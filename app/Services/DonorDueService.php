<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Carbon;

class DonorDueService
{
    public function calculateUserDueSummary(User $user): array
    {
        $monthlySubscription = (float) ($user->monthly_subscription_amount ?? 0);
        $dueMonths = $this->getDueMonths($user);
        $lastPaymentMonthDate = $this->getLastApprovedPaymentMonth($user);

        return [
            'last_payment_month' => $lastPaymentMonthDate,
            'monthly_subscription' => $monthlySubscription,
            'due_month_count' => count($dueMonths),
            'due_total' => count($dueMonths) * $monthlySubscription,
            'due_months' => $dueMonths,
        ];
    }

    public function getLastApprovedPaymentMonth(User $user): ?Carbon
    {
        $lastPaymentMonth = Donation::query()
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereNotNull('payment_month')
            ->max('payment_month');

        return $lastPaymentMonth ? Carbon::parse($lastPaymentMonth)->startOfMonth() : null;
    }

    public function getDueMonths(User $user): array
    {
        $monthlySubscription = (float) ($user->monthly_subscription_amount ?? 0);
        if ($monthlySubscription <= 0) {
            return [];
        }

        $currentMonth = now()->startOfMonth();
        $firstTrackedMonth = Donation::query()
            ->where('user_id', $user->id)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereNotNull('payment_month')
            ->min('payment_month');

        $startMonth = $firstTrackedMonth
            ? Carbon::parse($firstTrackedMonth)->startOfMonth()
            : ($user->created_at ? $user->created_at->copy()->startOfMonth() : $currentMonth->copy());

        if ($startMonth->gt($currentMonth)) {
            return [];
        }

        $monthlyTransactionStatuses = Donation::query()
            ->where('user_id', $user->id)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereNotNull('payment_month')
            ->get(['payment_month', 'status'])
            ->groupBy(fn (Donation $donation) => Carbon::parse($donation->payment_month)->format('Y-m'));

        $dueMonths = [];
        $cursor = $startMonth->copy();
        while ($cursor->lte($currentMonth)) {
            $monthKey = $cursor->format('Y-m');
            $monthTransactions = $monthlyTransactionStatuses->get($monthKey, collect());
            $hasApprovedPayment = $monthTransactions->contains(function (Donation $donation) {
                return $donation->status === 'approved';
            });

            if (! $hasApprovedPayment) {
                $dueMonths[] = [
                    'value' => $monthKey,
                    'label' => $cursor->format('F Y'),
                ];
            }

            $cursor->addMonth();
        }

        return $dueMonths;
    }
}
