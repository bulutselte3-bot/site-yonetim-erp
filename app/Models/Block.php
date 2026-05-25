<?php

namespace App\Models;

use App\Enums\UnitType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Block extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description', 'sort_order'];

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function apartments(): HasMany
    {
        return $this->hasMany(Unit::class)->where('unit_type', UnitType::Apartment);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Unit::class)->where('unit_type', UnitType::Shop);
    }
}
