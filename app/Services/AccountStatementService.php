<?php

namespace App\Services;

use App\Models\Account;
use App\Models\LedgerEntry;
use Illuminate\Support\Collection;

class AccountStatementService
{
    public function statement(Account $account, ?string $from = null, ?string $to = null): Collection
    {
        $query = LedgerEntry::query()
            ->with(['transaction', 'account'])
            ->where('account_id', $account->id)
            ->join('ledger_transactions', 'ledger_transactions.id', '=', 'ledger_entries.ledger_transaction_id')
            ->orderBy('ledger_transactions.transaction_date')
            ->orderBy('ledger_entries.id')
            ->select('ledger_entries.*');

        if ($from) {
            $query->where('ledger_transactions.transaction_date', '>=', $from);
        }
        if ($to) {
            $query->where('ledger_transactions.transaction_date', '<=', $to);
        }

        $entries = $query->get();
        $balance = 0.0;

        return $entries->map(function (LedgerEntry $entry) use (&$balance) {
            $delta = $entry->side->value === 'debit' ? (float) $entry->amount : -(float) $entry->amount;
            $balance += $delta;

            return [
                'date' => $entry->transaction->transaction_date->format('d.m.Y'),
                'number' => $entry->transaction->number,
                'description' => $entry->description ?? $entry->transaction->description,
                'debit' => $entry->side->value === 'debit' ? $entry->amount : 0,
                'credit' => $entry->side->value === 'credit' ? $entry->amount : 0,
                'balance' => $balance,
            ];
        });
    }
}
