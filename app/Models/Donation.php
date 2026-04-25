<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'paid_from_user_id',
        'paid_from_non_user',
        'paid_to_user_id',
        'paid_to_non_user',
        'payment_method_id',
        'donation_type',
        'amount',
        'advance_payment',
        'special_transaction_head_id',
        'income_receipt_head_id',
        'expense_payment_head_id',
        'donation_date',
        'payment_month',
        'recipient_account_no',
        'transaction_id',
        'note',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'advance_payment' => 'decimal:2',
            'donation_date' => 'date',
            'payment_month' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public const TYPE_MONTHLY = 'monthly_transaction';
    public const TYPE_ADVANCE = 'advance_payment';
    public const TYPE_SPECIAL = 'special_transaction';
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function paidFromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_from_user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function paidToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_to_user_id');
    }

    public function specialTransactionHead(): BelongsTo
    {
        return $this->belongsTo(SpecialTransactionHead::class);
    }

    public function incomeReceiptHead(): BelongsTo
    {
        return $this->belongsTo(IncomeReceiptHead::class);
    }

    public function expensePaymentHead(): BelongsTo
    {
        return $this->belongsTo(ExpensePaymentHead::class);
    }
}
