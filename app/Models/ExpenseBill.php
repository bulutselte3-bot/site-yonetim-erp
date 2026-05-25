<?php

namespace App\Models;

use App\Concerns\LogsSiteErpActivity;
use App\Enums\DistributionMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseBill extends Model
{
    use LogsSiteErpActivity;

    protected $fillable = [
        'title', 'bill_date', 'due_date', 'expense_category_id', 'block_id', 'total_amount',
        'distribution_method', 'status', 'charge_run_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'bill_date' => 'date',
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
            'distribution_method' => DistributionMethod::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function chargeRun(): BelongsTo
    {
        return $this->belongsTo(ChargeRun::class);
    }
}
