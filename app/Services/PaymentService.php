<?php

namespace App\Services;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Enums\LedgerSide;
use App\Models\Payment;
use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected LedgerService $ledger,
        protected AccountRepository $accounts,
    ) {}

    public function recordAndPost(Payment $payment, int $userId): Payment
    {
        $bank = $this->accounts->systemAccount('1020', 'Banka', \App\Enums\AccountType::Bank);
        $unitAccount = $this->accounts->findOrCreateUnitAccount($payment->unit);

        return DB::transaction(function () use ($payment, $bank, $unitAccount, $userId) {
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

            $payment->allocations()->create([
                'account_id' => $unitAccount->id,
                'amount' => $payment->amount,
                'notes' => 'Otomatik tahsis',
            ]);

            return $payment->fresh();
        });
    }
}
