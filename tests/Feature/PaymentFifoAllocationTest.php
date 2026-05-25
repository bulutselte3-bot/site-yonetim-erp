<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\User;
use App\Services\ChargeRunService;
use App\Services\PaymentService;
use Database\Seeders\ResidentSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFifoAllocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_allocates_fifo_to_oldest_charge_line(): void
    {
        Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);
        $this->seed(UnitSeeder::class);
        $this->seed(ResidentSeeder::class);
        $user = User::factory()->create();

        $chargeService = app(ChargeRunService::class);
        $runJan = $chargeService->createDuesRun(2026, 1, 500, $user->id);
        $chargeService->post($runJan, $user->id);
        $runFeb = $chargeService->createDuesRun(2026, 2, 600, $user->id);
        $chargeService->post($runFeb, $user->id);

        $unit = Unit::query()->where('door_no', '1')->whereHas('block', fn ($q) => $q->where('code', 'A'))->firstOrFail();

        $payment = Payment::query()->create([
            'number' => 'TAH-FIFO-1',
            'payment_date' => now()->toDateString(),
            'unit_id' => $unit->id,
            'amount' => 700,
            'method' => 'bank_transfer',
        ]);

        app(PaymentService::class)->recordAndPost($payment, $user->id, true);

        $payment->load('allocations.chargeRunLine.chargeRun');

        $this->assertGreaterThanOrEqual(1, $payment->allocations->count());
        $firstAlloc = $payment->allocations->first();
        $this->assertNotNull($firstAlloc->charge_run_line_id);
        $this->assertEquals(500.0, (float) $firstAlloc->amount);
    }
}
