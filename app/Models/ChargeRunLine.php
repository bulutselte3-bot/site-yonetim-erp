<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChargeRunLine extends Model
{
    protected $fillable = [
        'charge_run_id', 'unit_id', 'account_id', 'description', 'amount', 'ledger_transaction_id',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function chargeRun(): BelongsTo
    {
        return $this->belongsTo(ChargeRun::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
