<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Resident extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'national_id', 'notes',
    ];

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'unit_residents')
            ->withPivot(['role', 'is_primary', 'started_at', 'ended_at'])
            ->withTimestamps();
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
