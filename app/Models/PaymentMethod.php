<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'name',
        'number',
    ];

    public function isCash(): bool
    {
        return strcasecmp(trim((string) $this->name), 'Cash') === 0;
    }

    public function isFromAdvance(): bool
    {
        return strcasecmp(trim((string) $this->name), 'From Advance') === 0;
    }

    public function requiresTransactionId(): bool
    {
        return ! $this->isCash() && ! $this->isFromAdvance();
    }
}
