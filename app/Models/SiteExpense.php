<?php

namespace App\Models;

use App\Concerns\LogsSiteErpActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteExpense extends Model
{
    use LogsSiteErpActivity;

    protected $fillable = [
        'expense_category_id', 'expense_date', 'vendor', 'description',
        'amount', 'invoice_no', 'ledger_transaction_id', 'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }
}
