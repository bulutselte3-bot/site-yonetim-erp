<?php

namespace Tests\Feature;

use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Enums\DistributionMethod;
use App\Models\Block;
use App\Models\ExpenseBill;
use App\Models\User;
use App\Services\ExpenseBillChargeService;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseBillChargeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_expense_bill_creates_charge_run_and_posts_to_ledger(): void
    {
        Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);
        $this->seed(UnitSeeder::class);
        $user = User::factory()->create();

        $bill = ExpenseBill::query()->create([
            'title' => 'Test Ek Gider',
            'bill_date' => now()->toDateString(),
            'total_amount' => 3300,
            'distribution_method' => DistributionMethod::Equal,
            'status' => 'draft',
        ]);

        $service = app(ExpenseBillChargeService::class);
        $run = $service->generateChargeRun($bill);

        $this->assertSame(ChargeRunType::Extra, $run->type);
        $this->assertSame(33, $run->lines()->count());

        $service->postBill($bill->fresh(), $user->id);

        $bill->refresh();
        $this->assertSame('posted', $bill->status);
        $this->assertSame(ChargeRunStatus::Posted, $bill->chargeRun->status);
        $this->assertSame(33, $bill->chargeRun->lines()->whereNotNull('ledger_transaction_id')->count());
    }
}
