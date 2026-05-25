<?php

namespace App\Services;

use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Enums\LedgerSide;
use App\Models\ChargeRunLine;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\SiteExpense;
use App\Support\MonthlyReportPeriod;

class DashboardMetricsService
{
    public function income(?int $year = null, ?int $month = null): float
    {
        return $this->sumPayments($year, $month);
    }

    public function expenses(?int $year = null, ?int $month = null): float
    {
        $query = SiteExpense::query();

        if ($year !== null && $month !== null) {
            [$from, $to] = MonthlyReportPeriod::from($year, $month)->dateRange();
            $query->whereBetween('expense_date', [$from, $to]);
        }

        return (float) $query->sum('amount');
    }

    public function collections(?int $year = null, ?int $month = null): float
    {
        return $this->income($year, $month);
    }

    public function overdueDues(?int $year = null, ?int $month = null): float
    {
        if ($year === null || $month === null) {
            $lines = ChargeRunLine::query()
                ->whereHas('chargeRun', fn ($q) => $q
                    ->where('type', ChargeRunType::Dues)
                    ->where('status', ChargeRunStatus::Posted))
                ->sum('amount');

            $paid = (float) Payment::query()->sum('amount');

            return max(0, $lines - $paid);
        }

        $charged = $this->duesChargedForMonth($year, $month);
        $collected = $this->sumPayments($year, $month);

        return max(0, $charged - $collected);
    }

    public function duesChargedForMonth(int $year, int $month): float
    {
        return (float) ChargeRunLine::query()
            ->whereHas('chargeRun', fn ($q) => $q
                ->where('type', ChargeRunType::Dues)
                ->where('status', ChargeRunStatus::Posted)
                ->where('period_year', $year)
                ->where('period_month', $month))
            ->sum('amount');
    }

    /** @param  list<int>  $unitIds */
    public function duesChargedForMonthForUnits(int $year, int $month, array $unitIds): float
    {
        if ($unitIds === []) {
            return 0.0;
        }

        return (float) ChargeRunLine::query()
            ->whereIn('unit_id', $unitIds)
            ->whereHas('chargeRun', fn ($q) => $q
                ->where('type', ChargeRunType::Dues)
                ->where('status', ChargeRunStatus::Posted)
                ->where('period_year', $year)
                ->where('period_month', $month))
            ->sum('amount');
    }

    /** @param  list<int>  $unitIds */
    public function collectionsForUnits(int $year, int $month, array $unitIds): float
    {
        if ($unitIds === []) {
            return 0.0;
        }

        [$from, $to] = MonthlyReportPeriod::from($year, $month)->dateRange();

        return (float) Payment::query()
            ->whereIn('unit_id', $unitIds)
            ->whereBetween('payment_date', [$from, $to])
            ->sum('amount');
    }

    /** @param  list<int>  $unitIds */
    public function overdueDuesForUnits(array $unitIds): float
    {
        if ($unitIds === []) {
            return 0.0;
        }

        $charged = (float) ChargeRunLine::query()
            ->whereIn('unit_id', $unitIds)
            ->whereHas('chargeRun', fn ($q) => $q
                ->where('type', ChargeRunType::Dues)
                ->where('status', ChargeRunStatus::Posted))
            ->sum('amount');

        $paid = (float) Payment::query()
            ->whereIn('unit_id', $unitIds)
            ->sum('amount');

        return max(0, $charged - $paid);
    }

    public function ledgerActivityForMonth(int $year, int $month): float
    {
        [$from, $to] = MonthlyReportPeriod::from($year, $month)->dateRange();

        $debit = (float) LedgerEntry::query()
            ->where('side', LedgerSide::Debit)
            ->whereHas('transaction', fn ($q) => $q->whereBetween('transaction_date', [$from, $to]))
            ->sum('amount');

        $credit = (float) LedgerEntry::query()
            ->where('side', LedgerSide::Credit)
            ->whereHas('transaction', fn ($q) => $q->whereBetween('transaction_date', [$from, $to]))
            ->sum('amount');

        return $debit - $credit;
    }

    public function netForMonth(int $year, int $month): float
    {
        return $this->income($year, $month) - $this->expenses($year, $month);
    }

    protected function sumPayments(?int $year, ?int $month): float
    {
        $query = Payment::query();

        if ($year !== null && $month !== null) {
            [$from, $to] = MonthlyReportPeriod::from($year, $month)->dateRange();
            $query->whereBetween('payment_date', [$from, $to]);
        }

        return (float) $query->sum('amount');
    }
}
