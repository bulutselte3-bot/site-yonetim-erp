<?php

namespace App\Models;

use App\Concerns\LogsSiteErpActivity;
use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChargeRun extends Model
{
    use LogsSiteErpActivity;

    protected $fillable = [
        'type', 'period_year', 'period_month', 'title', 'run_date', 'due_date',
        'status', 'total_amount', 'notes', 'heating_period_id', 'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ChargeRunType::class,
            'status' => ChargeRunStatus::class,
            'run_date' => 'date',
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
            'posted_at' => 'datetime',
        ];
    }

    public function heatingPeriod(): BelongsTo
    {
        return $this->belongsTo(HeatingPeriod::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(ChargeRunLine::class);
    }
}
