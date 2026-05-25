<?php

namespace App\Models;

use App\Concerns\ImmutableLedgerRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LedgerTransaction extends Model
{
    use ImmutableLedgerRecord;

    protected static function immutableLedgerAllowedAttributes(): array
    {
        return ['status'];
    }

    protected $fillable = [
        'number', 'transaction_date', 'type', 'description',
        'reference_type', 'reference_id', 'created_by', 'status',
    ];

    protected function casts(): array
    {
        return ['transaction_date' => 'date'];
    }

    public function entries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
