<?php

namespace Tests\Feature;

use App\DTOs\LedgerEntryDto;
use App\DTOs\LedgerTransactionDto;
use App\Enums\LedgerSide;
use App\Models\LedgerEntry;
use App\Models\LedgerTransaction;
use App\Models\User;
use App\Repositories\AccountRepository;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class LedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_creates_balanced_double_entry(): void
    {
        $user = User::factory()->create();
        $accounts = app(AccountRepository::class);
        $bank = $accounts->systemAccount('1020', 'Banka', \App\Enums\AccountType::Bank);
        $revenue = $accounts->systemAccount('4100', 'Gelir', \App\Enums\AccountType::Revenue);

        $txn = app(LedgerService::class)->post(new LedgerTransactionDto(
            number: 'TEST-001',
            transactionDate: now()->toDateString(),
            type: 'test',
            description: 'Test',
            entries: [
                new LedgerEntryDto($bank->id, LedgerSide::Debit, 100),
                new LedgerEntryDto($revenue->id, LedgerSide::Credit, 100),
            ],
            createdBy: $user->id,
        ));

        $this->assertSame('posted', $txn->status);
        $this->assertCount(2, $txn->entries);
        $this->assertSame(100.0, (float) $txn->entries->where('side', LedgerSide::Debit)->sum('amount'));
    }

    public function test_reverse_swaps_sides_and_marks_original(): void
    {
        $user = User::factory()->create();
        $accounts = app(AccountRepository::class);
        $bank = $accounts->systemAccount('1020', 'Banka', \App\Enums\AccountType::Bank);
        $revenue = $accounts->systemAccount('4100', 'Gelir', \App\Enums\AccountType::Revenue);
        $ledger = app(LedgerService::class);

        $original = $ledger->post(new LedgerTransactionDto(
            number: 'TEST-002',
            transactionDate: now()->toDateString(),
            type: 'test',
            description: 'Orijinal',
            entries: [
                new LedgerEntryDto($bank->id, LedgerSide::Debit, 250),
                new LedgerEntryDto($revenue->id, LedgerSide::Credit, 250),
            ],
            createdBy: $user->id,
        ));

        $reversal = $ledger->reverse($original, $user->id);

        $this->assertSame('reversal', $reversal->type);
        $this->assertSame('reversed', $original->fresh()->status);
        $this->assertSame(250.0, (float) $reversal->entries->where('side', LedgerSide::Credit)->sum('amount'));
    }

    public function test_ledger_entries_are_immutable(): void
    {
        $this->expectException(RuntimeException::class);

        $accounts = app(AccountRepository::class);
        $bank = $accounts->systemAccount('1020', 'Banka', \App\Enums\AccountType::Bank);
        $revenue = $accounts->systemAccount('4100', 'Gelir', \App\Enums\AccountType::Revenue);

        $txn = app(LedgerService::class)->post(new LedgerTransactionDto(
            number: 'TEST-003',
            transactionDate: now()->toDateString(),
            type: 'test',
            description: 'Test',
            entries: [
                new LedgerEntryDto($bank->id, LedgerSide::Debit, 50),
                new LedgerEntryDto($revenue->id, LedgerSide::Credit, 50),
            ],
        ));

        LedgerEntry::query()->firstWhere('ledger_transaction_id', $txn->id)->update(['amount' => 99]);
    }
}
