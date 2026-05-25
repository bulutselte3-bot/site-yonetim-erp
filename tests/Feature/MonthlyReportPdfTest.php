<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_expense_pdf_requires_auth(): void
    {
        $this->get(route('reports.income-expense', ['year' => 2026, 'month' => 5]))
            ->assertRedirect();
    }

    public function test_income_expense_pdf_returns_pdf_for_authenticated_user(): void
    {
        SiteSetting::query()->create(['site_name' => 'Test Site']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.income-expense', [
            'year' => now()->year,
            'month' => now()->month,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
