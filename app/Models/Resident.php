<?php

namespace App\Models;

use App\Concerns\LogsSiteErpActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Resident extends Model
{
    use LogsSiteErpActivity;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'national_id', 'notes',
    ];

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'unit_residents')
            ->withPivot(['role', 'is_primary', 'started_at', 'ended_at'])
            ->withTimestamps();
    }

    public function primaryUnits(): BelongsToMany
    {
        return $this->units()
            ->wherePivot('is_primary', true)
            ->wherePivot('role', 'owner')
            ->where(function ($query) {
                $query->whereNull('unit_residents.ended_at')
                    ->orWhereDate('unit_residents.ended_at', '>=', now());
            });
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getFullNameAttribute(): string
    {
        return $this->fullName();
    }
}
