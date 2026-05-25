<?php

namespace Tests\Feature;

use App\Models\HeatingPeriod;
use App\Models\Unit;
use App\Services\HeatingChargeService;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeatingChargeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_heating_charge_creates_thirty_three_lines_including_shop(): void
    {
        \App\Models\Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        \App\Models\Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);
        $this->seed(UnitSeeder::class);

        $this->assertSame(33, Unit::query()->where('status', 'active')->count());

        $period = HeatingPeriod::query()->create([
            'year' => 2026,
            'month_from' => 10,
            'month_to' => 3,
            'label' => 'Test Isınma',
            'total_cost' => 33000,
            'distribution_method' => 'consumption',
            'status' => 'draft',
        ]);

        $service = app(HeatingChargeService::class);
        $service->ensureReadingsForPeriod($period);

        $this->assertSame(33, $period->readings()->count());

        $rows = [];
        foreach (Unit::query()->orderedForHeating()->get() as $idx => $unit) {
            $rows[$unit->id] = ['consumption_amount' => 100 + $idx];
        }
        $service->bulkUpdateReadings($period, $rows);

        $run = $service->createChargeRunFromPeriod($period->fresh(), 1);

        $this->assertSame(33, $run->lines()->count());
        $this->assertEqualsWithDelta(33000.0, (float) $run->total_amount, 0.05);

        $shop = Unit::query()->where('door_no', 'D1')->first();
        $this->assertNotNull($shop);
        $this->assertTrue(
            $run->lines()->where('unit_id', $shop->id)->exists(),
            'Dükkan borçlandırma satırında yer almalıdır.',
        );
    }
}
