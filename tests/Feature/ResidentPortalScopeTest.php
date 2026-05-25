<?php

namespace Tests\Feature;

use App\Models\Resident;
use App\Models\Unit;
use App\Models\User;
use App\Services\ResidentPortalService;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SiteErpSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentPortalScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_user_can_only_access_own_units(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(SiteErpSeeder::class);

        $portalUser = User::query()->where('email', 'sakin@siteyonetim.test')->firstOrFail();
        $service = app(ResidentPortalService::class);

        $this->assertTrue($service->isPortalUser($portalUser));
        $allowed = $service->allowedUnitIds($portalUser);
        $this->assertCount(1, $allowed);

        $ownUnit = Unit::query()->findOrFail($allowed[0]);
        $otherUnit = Unit::query()->whereNotIn('id', $allowed)->firstOrFail();

        $this->assertTrue($service->canAccessUnit($portalUser, $ownUnit->id));
        $this->assertFalse($service->canAccessUnit($portalUser, $otherUnit->id));

        $resident = Resident::query()->findOrFail($portalUser->resident_id);
        $this->assertSame('recep.kilic@orneksite.test', $resident->email);
    }

    public function test_statement_pdf_denies_foreign_unit_for_portal_user(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(SiteErpSeeder::class);

        $portalUser = User::query()->where('email', 'sakin@siteyonetim.test')->firstOrFail();
        $foreignUnit = Unit::query()
            ->whereNotIn('id', app(ResidentPortalService::class)->allowedUnitIds($portalUser))
            ->firstOrFail();

        $this->actingAs($portalUser)
            ->get(route('reports.statement', [
                'unit' => $foreignUnit->id,
                'year' => now()->year,
                'month' => now()->month,
            ]))
            ->assertForbidden();
    }
}
