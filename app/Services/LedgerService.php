<?php

namespace App\Services;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Enums\LedgerSide;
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

    public function reverse(LedgerTransaction $original, int $userId, ?string $reason = null): LedgerTransaction
    {
        if ($original->status === 'reversed') {
            throw new InvalidArgumentException('Bu fiş zaten ters kayıt ile iptal edilmiş.');
        }

        $reversalNumber = 'REV-' . $original->number;

        if (LedgerTransaction::query()->where('number', $reversalNumber)->exists()) {
            throw new InvalidArgumentException('Bu fiş için ters kayıt zaten mevcut.');
        }

        $original->load('entries');

        $entries = $original->entries->map(fn (LedgerEntry $entry) => new LedgerEntryDto(
            accountId: $entry->account_id,
            side: $entry->side === LedgerSide::Debit ? LedgerSide::Credit : LedgerSide::Debit,
            amount: (float) $entry->amount,
            description: $reason ?? ('İptal: ' . ($entry->description ?? $original->description)),
        ))->all();

        return DB::transaction(function () use ($original, $reversalNumber, $entries, $userId, $reason) {
            $reversal = $this->post(new LedgerTransactionDto(
                number: $reversalNumber,
                transactionDate: now()->toDateString(),
                type: 'reversal',
                description: $reason ?? ('Ters kayıt: ' . $original->number),
                entries: $entries,
                referenceType: LedgerTransaction::class,
                referenceId: $original->id,
                createdBy: $userId,
            ));

            $original->update(['status' => 'reversed']);

            return $reversal;
        });
    }
}
