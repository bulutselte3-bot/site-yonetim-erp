<?php

namespace Tests\Feature;

use App\Enums\UnitType;
use App\Models\Block;
use App\Models\Resident;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use App\Services\ResidentFinancialService;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentFinancialServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_owner_primary_unit_has_financial_summary(): void
    {
        Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);
        $this->seed(UnitSeeder::class);

        $shop = Unit::query()
            ->whereHas('block', fn ($q) => $q->where('code', 'B'))
            ->where('unit_type', UnitType::Shop)
            ->firstOrFail();

        $owner = Resident::query()->create([
            'first_name' => 'Sakin',
            'last_name' => 'B-Dükkan',
        ]);

        $shop->residents()->attach($owner->id, [
            'role' => 'owner',
            'is_primary' => true,
            'started_at' => now()->subYear()->toDateString(),
        ]);

        app(AccountRepository::class)->findOrCreateUnitAccount($shop);

        $service = app(ResidentFinancialService::class);
        $units = $service->primaryUnits($owner);

        $this->assertCount(1, $units);
        $this->assertSame(UnitType::Shop, $units->first()->unit_type);
        $this->assertNotNull($units->first()->account_id);

        $summary = $service->summary($owner);
        $this->assertArrayHasKey('balance', $summary);
        $this->assertArrayHasKey('total_debt', $summary);
        $this->assertArrayHasKey('total_payments', $summary);
    }
}
