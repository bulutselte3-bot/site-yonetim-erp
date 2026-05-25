<?php

namespace App\Services;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Models\LedgerEntry;
use App\Models\LedgerTransaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LedgerService
{
    public function post(LedgerTransactionDto $dto): LedgerTransaction
    {
        $debit = collect($dto->entries)->where(fn (LedgerEntryDto $e) => $e->side->value === 'debit')->sum('amount');
        $credit = collect($dto->entries)->where(fn (LedgerEntryDto $e) => $e->side->value === 'credit')->sum('amount');

        if (round($debit, 2) !== round($credit, 2)) {
            throw new InvalidArgumentException('Borç ve alacak toplamları eşit olmalıdır.');
        }

        return DB::transaction(function () use ($dto) {
            $transaction = LedgerTransaction::query()->create([
                'number' => $dto->number,
                'transaction_date' => $dto->transactionDate,
                'type' => $dto->type,
                'description' => $dto->description,
                'reference_type' => $dto->referenceType,
                'reference_id' => $dto->referenceId,
                'created_by' => $dto->createdBy,
                'status' => 'posted',
            ]);

            foreach ($dto->entries as $entry) {
                LedgerEntry::query()->create([
                    'ledger_transaction_id' => $transaction->id,
                    'account_id' => $entry->accountId,
                    'side' => $entry->side,
                    'amount' => $entry->amount,
                    'description' => $entry->description,
                ]);
            }

            return $transaction->load('entries');
        });
    }
}
