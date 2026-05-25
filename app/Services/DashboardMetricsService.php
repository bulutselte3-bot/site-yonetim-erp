<?php

namespace App\Services;

use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Enums\LedgerSide;
use App\Models\ChargeRunLine;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\SiteExpense;

class DashboardMetricsService
{
    public function income(): float
    {
        return (float) Payment::query()->sum('amount');
    }

    public function expenses(): float
    {
        return (float) SiteExpense::query()->sum('amount');
    }

    public function collections(): float
    {
        return $this->income();
    }

    public function overdueDues(): float
    {
        $lines = ChargeRunLine::query()
            ->whereHas('chargeRun', fn ($q) => $q
                ->where('type', ChargeRunType::Dues)
                ->where('status', ChargeRunStatus::Posted))
            ->sum('amount');

        $paid = (float) Payment::query()->sum('amount');

        return max(0, $lines - $paid);
    }

    public function ledgerBalance(): float
    {
        $debit = (float) LedgerEntry::query()->where('side', LedgerSide::Debit)->sum('amount');
        $credit = (float) LedgerEntry::query()->where('side', LedgerSide::Credit)->sum('amount');

        return $debit - $credit;
    }
}
