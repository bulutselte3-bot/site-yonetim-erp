<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Block extends Model
{
    protected $fillable = ['code', 'name', 'description', 'sort_order'];

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}
