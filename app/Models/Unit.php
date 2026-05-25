<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'block_id', 'account_id', 'door_no', 'floor', 'gross_m2', 'net_m2',
        'share_ratio', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'gross_m2' => 'decimal:2',
            'net_m2' => 'decimal:2',
            'share_ratio' => 'decimal:4',
        ];
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function residents(): BelongsToMany
    {
        return $this->belongsToMany(Resident::class, 'unit_residents')
            ->withPivot(['role', 'is_primary', 'started_at', 'ended_at'])
            ->withTimestamps();
    }

    public function chargeRunLines(): HasMany
    {
        return $this->hasMany(ChargeRunLine::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function label(): string
    {
        return ($this->block?->code ?? '?') . ' - Daire ' . $this->door_no;
    }
}
