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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChargeRunService
{
    public function __construct(
        protected LedgerService $ledger,
        protected DistributionCalculator $calculator,
        protected AccountRepository $accounts,
    ) {}

    public function ownerUnits(): Collection
    {
        return Unit::query()
            ->with(['block', 'account', 'residents'])
            ->where('status', 'active')
            ->whereHas('residents', fn ($q) => $q->where('unit_residents.role', 'owner'))
            ->orderBy('block_id')
            ->orderBy('door_no')
            ->get();
    }

    public function generateLines(ChargeRun $run, float $amountPerUnit): ChargeRun
    {
        return $this->generateDuesLinesForOwners($run, $amountPerUnit);
    }

    public function generateDuesLinesForOwners(ChargeRun $run, float $amountPerUnit): ChargeRun
    {
        $units = $this->ownerUnits();

        if ($units->isEmpty()) {
            throw ValidationException::withMessages([
                'amount_per_unit' => 'Malik atanmış aktif daire bulunamadı. Önce sakinleri malik olarak dairelere bağlayın.',
            ]);
        }

        if ($amountPerUnit <= 0) {
            throw ValidationException::withMessages([
                'amount_per_unit' => 'Aidat tutarı 0\'dan büyük olmalıdır.',
            ]);
        }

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
        if ($run->lines()->count() === 0) {
            throw ValidationException::withMessages([
                'lines' => 'Borç satırı yok. Önce maliklere işle veya satırları oluşturun.',
            ]);
        }

        $revenue = $this->revenueAccountForRun($run);

        return DB::transaction(function () use ($run, $revenue, $userId) {
            foreach ($run->lines as $line) {
                if ($line->ledger_transaction_id) {
                    continue;
                }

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

        $this->generateDuesLinesForOwners($run, $amount);

        return $run;
    }

    public function revenueAccountForRun(ChargeRun $run): \App\Models\Account
    {
        return match ($run->type) {
            ChargeRunType::Heating => $this->accounts->systemAccount('4200', 'Isınma Gelirleri', \App\Enums\AccountType::Revenue),
            ChargeRunType::Extra => $this->accounts->systemAccount('4300', 'Ek Gider Tahakkuku', \App\Enums\AccountType::Revenue),
            default => $this->accounts->systemAccount('4100', 'Aidat Gelirleri', \App\Enums\AccountType::Revenue),
        };
    }

    public function createAndPostDuesBatch(int $year, int $month, float $amountPerUnit, int $userId): ChargeRun
    {
        $run = $this->createDuesRun($year, $month, $amountPerUnit, $userId);

        return $this->post($run, $userId);
    }
}
