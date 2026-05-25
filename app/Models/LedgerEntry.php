<?php

namespace App\Models;

use App\Concerns\ImmutableLedgerRecord;
use App\Enums\LedgerSide;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LedgerEntry extends Model
{
    use ImmutableLedgerRecord;

    protected $fillable = [
        'ledger_transaction_id', 'account_id', 'side', 'amount', 'description',
    ];

    protected function casts(): array
    {
        return [
            'side' => LedgerSide::class,
            'amount' => 'decimal:2',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(LedgerTransaction::class, 'ledger_transaction_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
