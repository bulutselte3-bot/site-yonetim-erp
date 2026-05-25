<?php

namespace App\Services;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Enums\LedgerSide;
use App\Models\ChargeRun;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\DB;

class ChargeRunService
{
    public function __construct(
        protected LedgerService $ledger,
        protected DistributionCalculator $calculator,
        protected AccountRepository $accounts,
    ) {}

    public function generateLines(ChargeRun $run, float $amountPerUnit): ChargeRun
    {
        $units = Unit::query()->with('block', 'account')->where('status', 'active')->get();

        DB::transaction(function () use ($run, $units, $amountPerUnit) {
            $run->lines()->delete();
            $total = 0.0;

            foreach ($units as $unit) {
                $account = $this->accounts->findOrCreateUnitAccount($unit);
                $line = $run->lines()->create([
                    'unit_id' => $unit->id,
                    'account_id' => $account->id,
                    'description' => $run->title . ' - ' . $unit->label(),
                    'amount' => $amountPerUnit,
                ]);
                $total += $line->amount;
            }

            $run->update(['total_amount' => $total]);
        });

        return $run->fresh('lines');
    }

    public function post(ChargeRun $run, int $userId): ChargeRun
    {
        $revenue = $this->accounts->systemAccount('4100', 'Aidat Gelirleri', \App\Enums\AccountType::Revenue);

        return DB::transaction(function () use ($run, $revenue, $userId) {
            foreach ($run->lines as $line) {
                $txn = $this->ledger->post(new LedgerTransactionDto(
                    number: 'CHG-' . $run->id . '-' . $line->id,
                    transactionDate: $run->run_date->format('Y-m-d'),
                    type: 'charge',
                    description: $line->description ?? $run->title,
                    entries: [
                        new LedgerEntryDto($line->account_id, LedgerSide::Debit, (float) $line->amount, $line->description),
                        new LedgerEntryDto($revenue->id, LedgerSide::Credit, (float) $line->amount, $line->description),
                    ],
                    referenceType: ChargeRun::class,
                    referenceId: $run->id,
                    createdBy: $userId,
                ));

                $line->update(['ledger_transaction_id' => $txn->id]);
            }

            $run->update([
                'status' => ChargeRunStatus::Posted,
                'posted_at' => now(),
            ]);

            return $run->fresh('lines');
        });
    }

    public function createDuesRun(int $year, int $month, float $amount, int $userId): ChargeRun
    {
        $run = ChargeRun::query()->create([
            'type' => ChargeRunType::Dues,
            'period_year' => $year,
            'period_month' => $month,
            'title' => sprintf('%d/%02d Aidat', $year, $month),
            'run_date' => now()->toDateString(),
            'due_date' => now()->addDays(15)->toDateString(),
            'status' => ChargeRunStatus::Draft,
        ]);

        $this->generateLines($run, $amount);

        return $run;
    }
}
