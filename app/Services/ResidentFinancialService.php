<?php

namespace App\Services;

use App\Models\Resident;
use App\Models\Unit;
use Illuminate\Support\Collection;

class ResidentFinancialService
{
    public function __construct(
        protected AccountStatementService $statements,
    ) {}

    /** @return Collection<int, Unit> */
    public function primaryUnits(Resident $resident): Collection
    {
        return $resident->primaryUnits()
            ->with(['block', 'account'])
            ->get();
    }

    /**
     * @return array{
     *     units: Collection<int, Unit>,
     *     total_debt: float,
     *     total_payments: float,
     *     balance: float,
     *     is_credit: bool,
     * }
     */
    public function summary(Resident $resident): array
    {
        $units = $this->primaryUnits($resident);
        $totalDebt = 0.0;
        $totalPayments = 0.0;

        foreach ($units as $unit) {
            if (! $unit->account_id) {
                continue;
            }

            $account = $unit->account;
            $totalDebt += (float) $account->ledgerEntries()->where('side', 'debit')->sum('amount');
            $totalPayments += (float) $account->ledgerEntries()->where('side', 'credit')->sum('amount');
        }

        $balance = $totalDebt - $totalPayments;

        return [
            'units' => $units,
            'total_debt' => $totalDebt,
            'total_payments' => $totalPayments,
            'balance' => $balance,
            'is_credit' => $balance < -0.005,
        ];
    }

    /** @return Collection<int, array<string, mixed>> */
    public function statementRows(Resident $resident): Collection
    {
        $units = $this->primaryUnits($resident);
        $rows = collect();

        foreach ($units as $unit) {
            if (! $unit->account) {
                continue;
            }

            $unitLabel = $unit->label();
            $statement = $this->statements->statement($unit->account);

            foreach ($statement as $row) {
                $description = $units->count() > 1
                    ? "{$unitLabel} — {$row['description']}"
                    : $row['description'];

                $rows->push([
                    'sort_key' => $row['date'] . '-' . ($row['number'] ?? ''),
                    'date' => $row['date'],
                    'number' => $row['number'],
                    'description' => $description,
                    'debit' => $row['debit'],
                    'credit' => $row['credit'],
                    'balance' => $row['balance'],
                ]);
            }
        }

        return $rows->sortBy('sort_key')->values();
    }

    public function balance(Resident $resident): float
    {
        return $this->summary($resident)['balance'];
    }
}
