<?php

namespace App\Models;

use App\Concerns\LogsSiteErpActivity;
use App\Enums\UnitType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory, LogsSiteErpActivity;

    protected $fillable = [
        'block_id', 'account_id', 'door_no', 'owner_name', 'unit_type',
        'share_ratio', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'unit_type' => UnitType::class,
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

    public function primaryOwner(): ?Resident
    {
        return $this->residents()
            ->wherePivot('role', 'owner')
            ->orderByPivot('is_primary', 'desc')
            ->first();
    }

    public function scopeOrderedForHeating($query)
    {
        return $query
            ->join('blocks', 'units.block_id', '=', 'blocks.id')
            ->select('units.*')
            ->orderBy('blocks.sort_order')
            ->orderByRaw("CASE WHEN units.unit_type = 'shop' THEN 1 ELSE 0 END")
            ->orderByRaw("CASE WHEN units.unit_type = 'shop' THEN 0 ELSE CAST(units.door_no AS UNSIGNED) END");
    }

    public function label(): string
    {
        $block = ($this->block?->code ?? '?') . ' Blok';
        $unitLabel = ($this->unit_type ?? UnitType::Apartment) === UnitType::Shop
            ? 'Dükkan ' . $this->door_no
            : 'Daire ' . $this->door_no;

        return "{$block} - {$unitLabel}";
    }

    public function labelWithOwner(): string
    {
        $base = $this->label();

        if (filled($this->owner_name)) {
            return "{$base} - {$this->owner_name}";
        }

        $owner = $this->primaryOwner();

        return $owner ? "{$base} - {$owner->fullName()}" : $base;
    }
}
