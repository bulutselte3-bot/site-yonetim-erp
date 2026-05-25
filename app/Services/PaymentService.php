<?php

namespace App\Services;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Enums\LedgerSide;
use App\Models\ChargeRunLine;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected LedgerService $ledger,
        protected AccountRepository $accounts,
    ) {}

    public function recordAndPost(Payment $payment, int $userId, bool $fifoAllocate = true): Payment
    {
        $bank = $this->accounts->systemAccount('1020', 'Banka', \App\Enums\AccountType::Bank);
        $unitAccount = $this->accounts->findOrCreateUnitAccount($payment->unit);

        return DB::transaction(function () use ($payment, $bank, $unitAccount, $userId, $fifoAllocate) {
            $txn = $this->ledger->post(new LedgerTransactionDto(
                number: $payment->number,
                transactionDate: $payment->payment_date->format('Y-m-d'),
                type: 'payment',
                description: 'Tahsilat: ' . $payment->number,
                entries: [
                    new LedgerEntryDto($bank->id, LedgerSide::Debit, (float) $payment->amount),
                    new LedgerEntryDto($unitAccount->id, LedgerSide::Credit, (float) $payment->amount),
                ],
                referenceType: Payment::class,
                referenceId: $payment->id,
                createdBy: $userId,
            ));

            $payment->update(['ledger_transaction_id' => $txn->id]);
            $payment->allocations()->delete();

            if ($fifoAllocate) {
                $this->allocateFifo($payment, $unitAccount->id);
            } else {
                $payment->allocations()->create([
                    'account_id' => $unitAccount->id,
                    'amount' => $payment->amount,
                    'notes' => 'Otomatik tahsis',
                ]);
            }

            return $payment->fresh(['allocations']);
        });
    }

    public function allocateFifo(Payment $payment, ?int $accountId = null): Payment
    {
        $accountId ??= $this->accounts->findOrCreateUnitAccount($payment->unit)->id;
        $remaining = (float) $payment->amount;

        $openLines = ChargeRunLine::query()
            ->where('account_id', $accountId)
            ->whereNotNull('ledger_transaction_id')
            ->with(['chargeRun'])
            ->get()
            ->map(function (ChargeRunLine $line) {
                $allocated = (float) PaymentAllocation::query()
                    ->where('charge_run_line_id', $line->id)
                    ->sum('amount');

                return [
                    'line' => $line,
                    'open' => max(0, (float) $line->amount - $allocated),
                    'sort_date' => $line->chargeRun?->run_date?->format('Y-m-d') ?? '9999-12-31',
                ];
            })
            ->filter(fn (array $row) => $row['open'] > 0.005)
            ->sortBy('sort_date')
            ->values();

        foreach ($openLines as $row) {
            if ($remaining <= 0.005) {
                break;
            }

            $allocAmount = min($remaining, $row['open']);

            PaymentAllocation::query()->create([
                'payment_id' => $payment->id,
                'charge_run_line_id' => $row['line']->id,
                'account_id' => $accountId,
                'amount' => $allocAmount,
                'notes' => 'FIFO tahsis',
            ]);

            $remaining -= $allocAmount;
        }

        if ($remaining > 0.005) {
            PaymentAllocation::query()->create([
                'payment_id' => $payment->id,
                'account_id' => $accountId,
                'amount' => round($remaining, 2),
                'notes' => 'Fazla ödeme (alacak)',
            ]);
        }

        return $payment->fresh(['allocations']);
    }
}
