<?php

namespace App\Console\Commands;

use App\Models\AppSetting;
use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class GenerateMonthlySubscriptionsFromAdvance extends Command
{
    public const AUTO_NOTE = 'Automated Generated Transaction';
    private const AUTOMATION_TIMEZONE = 'Asia/Dhaka';

    protected $signature = 'subscriptions:generate-from-advance
        {--month= : Month to generate in Y-m format. Defaults to current month.}
        {--date= : Date to generate in Y-m-d format. Defaults to today.}
        {--force : Ignore App Info scheduler mode/date checks.}
        {--dry-run : Check eligible donors without creating transactions.}';

    protected $description = 'Create pending monthly subscription transactions from donors approved advance balance.';

    public function handle(): int
    {
        $runDate = $this->resolveRunDate();
        $paymentMonth = $this->resolvePaymentMonth($runDate);
        $settings = $this->automationSettings();
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        $currentAt = $this->automationNow();

        if (! $force && ! $this->shouldRunNow($settings, $runDate, $currentAt)) {
            $this->components->info(sprintf(
                'Auto subscriptions skipped. Mode: %s, configured day: %d, configured time: %s, current: %s.',
                $settings['mode'],
                $settings['day'],
                $settings['time'],
                $currentAt->format('Y-m-d H:i')
            ));

            Log::info('Auto monthly subscription generation skipped by settings.', [
                'settings' => $settings,
                'run_date' => $runDate->toDateString(),
                'timezone' => self::AUTOMATION_TIMEZONE,
                'current_time' => $currentAt->format('H:i'),
            ]);

            return self::SUCCESS;
        }

        $fromAdvance = $dryRun
            ? PaymentMethod::query()->whereRaw('LOWER(TRIM(name)) = ?', ['from advance'])->first()
            : PaymentMethod::query()->firstOrCreate(
                ['name' => 'From Advance'],
                ['number' => 'From Advance', 'order_number' => 999]
            );

        if (! $fromAdvance) {
            $this->components->error('The "From Advance" payment method does not exist.');

            return self::FAILURE;
        }

        $stats = [
            'checked' => 0,
            'created' => 0,
            'created_due' => 0,
            'created_current' => 0,
            'skipped_duplicate' => 0,
            'skipped_insufficient' => 0,
            'skipped_no_subscription' => 0,
            'total_amount' => 0.0,
        ];

        Log::info('Auto monthly subscription generation started.', [
            'mode' => $settings['mode'],
            'timezone' => self::AUTOMATION_TIMEZONE,
            'run_date' => $runDate->toDateString(),
            'payment_month' => $paymentMonth->toDateString(),
            'dry_run' => $dryRun,
        ]);

        User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->whereNotNull('basic_information_completed_at')
            ->when(Schema::hasColumn('users', 'suspended_at'), fn ($query) => $query->whereNull('suspended_at'))
            ->orderBy('id')
            ->chunkById(100, function ($donors) use ($fromAdvance, $paymentMonth, $runDate, $settings, $dryRun, &$stats) {
                foreach ($donors as $donor) {
                    $stats['checked']++;
                    $monthlySubscription = (float) ($donor->monthly_subscription_amount ?? 0);

                    if ($monthlySubscription <= 0) {
                        $stats['skipped_no_subscription']++;
                        continue;
                    }

                    DB::transaction(function () use ($donor, $fromAdvance, $paymentMonth, $runDate, $settings, $monthlySubscription, $dryRun, &$stats) {
                        User::query()->whereKey($donor->id)->lockForUpdate()->first();

                        $availableAdvanceBalance = $this->availableAdvanceBalance((int) $donor->id, (int) $fromAdvance->id);

                        if ($availableAdvanceBalance < $monthlySubscription) {
                            $stats['skipped_insufficient']++;
                            return;
                        }

                        $dueMonths = $this->dueMonthsBefore((int) $donor->id, $donor->created_at, $paymentMonth);
                        $remainingAdvanceBalance = $availableAdvanceBalance;
                        $createdForDonor = 0;
                        $stoppedForInsufficientDueBalance = false;

                        foreach ($dueMonths as $dueMonth) {
                            if ($remainingAdvanceBalance < $monthlySubscription) {
                                $stoppedForInsufficientDueBalance = true;
                                break;
                            }

                            $this->createMonthlySubscriptionFromAdvance(
                                donor: $donor,
                                paymentMethod: $fromAdvance,
                                runDate: $runDate,
                                paymentMonth: $dueMonth,
                                note: $this->duePaymentNote($dueMonth),
                                dryRun: $dryRun
                            );

                            $remainingAdvanceBalance -= $monthlySubscription;
                            $createdForDonor++;
                            $stats['created_due']++;
                            $stats['total_amount'] += $monthlySubscription;
                        }

                        $currentMonthAlreadyCovered = $this->hasMonthlyTransactionForMonth((int) $donor->id, $paymentMonth);

                        if ($stoppedForInsufficientDueBalance) {
                            $stats['skipped_insufficient']++;
                        } elseif (
                            ! $currentMonthAlreadyCovered
                            && $remainingAdvanceBalance >= $monthlySubscription
                        ) {
                            $this->createMonthlySubscriptionFromAdvance(
                                donor: $donor,
                                paymentMethod: $fromAdvance,
                                runDate: $runDate,
                                paymentMonth: $paymentMonth,
                                note: $this->currentMonthNote(),
                                dryRun: $dryRun
                            );

                            $createdForDonor++;
                            $stats['created_current']++;
                            $stats['total_amount'] += $monthlySubscription;
                        } elseif ($currentMonthAlreadyCovered) {
                            $stats['skipped_duplicate']++;
                        }

                        $stats['created'] += $createdForDonor;
                    });
                }
            });

        Log::info('Auto monthly subscription generation finished.', [
            'mode' => $settings['mode'],
            'timezone' => self::AUTOMATION_TIMEZONE,
            'run_date' => $runDate->toDateString(),
            'payment_month' => $paymentMonth->toDateString(),
            'dry_run' => $dryRun,
            'stats' => $stats,
        ]);

        if (! $dryRun) {
            AppSetting::setValue('auto_txn_last_run_at', $currentAt->toDateTimeString());
        }

        $this->components->info(sprintf(
            'Auto subscriptions %s: %d %s, Tk %s reserved from advance.',
            $dryRun ? 'dry run complete' : 'complete',
            $stats['created'],
            $dryRun ? 'eligible' : 'created',
            number_format($stats['total_amount'], 2)
        ));

        $this->line(sprintf(
            'Checked: %d | Due created: %d | Current created: %d | Duplicate: %d | Insufficient: %d | No subscription: %d',
            $stats['checked'],
            $stats['created_due'],
            $stats['created_current'],
            $stats['skipped_duplicate'],
            $stats['skipped_insufficient'],
            $stats['skipped_no_subscription']
        ));

        return self::SUCCESS;
    }

    private function automationSettings(): array
    {
        $mode = AppSetting::getValue('auto_txn_mode', 'monthly');
        $mode = in_array($mode, ['monthly', 'daily'], true) ? $mode : 'monthly';

        return [
            'mode' => $mode,
            'day' => max(1, min(28, (int) AppSetting::getValue('auto_txn_day', '1'))),
            'time' => AppSetting::getValue('auto_txn_time', '00:05') ?: '00:05',
        ];
    }

    private function shouldRunNow(array $settings, Carbon $runDate, Carbon $currentAt): bool
    {
        if ($currentAt->format('H:i') !== $settings['time']) {
            return false;
        }

        if ($settings['mode'] === 'daily') {
            return true;
        }

        return (int) $runDate->day === (int) $settings['day'];
    }

    private function automationNow(): Carbon
    {
        return now(self::AUTOMATION_TIMEZONE);
    }

    private function resolveRunDate(): Carbon
    {
        $date = $this->option('date');

        if (filled($date)) {
            return Carbon::createFromFormat('Y-m-d', (string) $date)->startOfDay();
        }

        return $this->automationNow()->startOfDay();
    }

    private function resolvePaymentMonth(Carbon $runDate): Carbon
    {
        $month = $this->option('month');

        if (filled($month)) {
            return Carbon::createFromFormat('Y-m', (string) $month)->startOfMonth();
        }

        return $runDate->copy()->startOfMonth();
    }

    private function availableAdvanceBalance(int $userId, int $fromAdvancePaymentMethodId): float
    {
        $approvedCredits = (float) Donation::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('donation_type', Donation::TYPE_ADVANCE)
            ->sum('advance_payment');

        $approvedDebits = (float) Donation::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->where('payment_method_id', $fromAdvancePaymentMethodId)
            ->sum('amount');

        $pendingAdvanceReservations = (float) Donation::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->where('payment_method_id', $fromAdvancePaymentMethodId)
            ->sum('amount');

        return max(0, $approvedCredits - $approvedDebits - $pendingAdvanceReservations);
    }

    /**
     * Returns unpaid historical months before the scheduler's target month, oldest first.
     */
    private function dueMonthsBefore(int $userId, ?Carbon $donorCreatedAt, Carbon $paymentMonth): array
    {
        $targetMonth = $paymentMonth->copy()->startOfMonth();
        $firstTrackedMonth = Donation::query()
            ->where('user_id', $userId)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereNotNull('payment_month')
            ->min('payment_month');

        $startMonth = $firstTrackedMonth
            ? Carbon::parse($firstTrackedMonth)->startOfMonth()
            : ($donorCreatedAt ? $donorCreatedAt->copy()->startOfMonth() : $targetMonth->copy());

        if ($startMonth->gte($targetMonth)) {
            return [];
        }

        $coveredMonths = Donation::query()
            ->where('user_id', $userId)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereIn('status', ['approved', 'pending'])
            ->whereNotNull('payment_month')
            ->whereDate('payment_month', '<', $targetMonth->toDateString())
            ->pluck('payment_month')
            ->map(fn ($month) => Carbon::parse($month)->format('Y-m'))
            ->flip();

        $dueMonths = [];
        $cursor = $startMonth->copy();
        while ($cursor->lt($targetMonth)) {
            if (! $coveredMonths->has($cursor->format('Y-m'))) {
                $dueMonths[] = $cursor->copy();
            }

            $cursor->addMonth();
        }

        return $dueMonths;
    }

    private function hasMonthlyTransactionForMonth(int $userId, Carbon $paymentMonth): bool
    {
        return Donation::query()
            ->where('user_id', $userId)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereIn('status', ['approved', 'pending'])
            ->whereDate('payment_month', $paymentMonth->copy()->startOfMonth()->toDateString())
            ->exists();
    }

    private function createMonthlySubscriptionFromAdvance(
        User $donor,
        PaymentMethod $paymentMethod,
        Carbon $runDate,
        Carbon $paymentMonth,
        string $note,
        bool $dryRun
    ): void {
        if ($dryRun) {
            return;
        }

        Donation::query()->create([
            'user_id' => $donor->id,
            'payment_method_id' => $paymentMethod->id,
            'donation_type' => Donation::TYPE_MONTHLY,
            'amount' => (float) $donor->monthly_subscription_amount,
            'advance_payment' => 0,
            'donation_date' => $runDate->toDateString(),
            'payment_month' => $paymentMonth->copy()->startOfMonth()->toDateString(),
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => null,
            'note' => $note,
            'status' => 'pending',
        ]);
    }

    private function duePaymentNote(Carbon $paymentMonth): string
    {
        return sprintf('%s (Due Payment: %s)', self::AUTO_NOTE, $paymentMonth->format('F Y'));
    }

    private function currentMonthNote(): string
    {
        return self::AUTO_NOTE.' (Current Month)';
    }
}
