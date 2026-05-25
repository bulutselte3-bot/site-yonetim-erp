<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Pages\Concerns\InteractsWithMonthlyReportPeriod;
use App\Services\DashboardMetricsService;
use BackedEnum;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MonthlyDuesDebtReportPage extends Page implements HasForms
{
    use AuthorizesSiteErpAccess;
    use InteractsWithForms;
    use InteractsWithMonthlyReportPeriod;

    protected static string $siteErpPermission = 'reports.view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'Borç / Aidat';

    protected static ?string $title = 'Aylık Borç ve Aidat Özeti';

    protected static string|\UnitEnum|null $navigationGroup = 'Raporlar';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'raporlar/borc-aidat';

    protected string $view = 'filament.pages.monthly-dues-debt-report';

    public function mount(): void
    {
        $this->mountMonthlyPeriod();
    }

    public function form(Schema $schema): Schema
    {
        return $this->monthlyPeriodForm($schema);
    }

    public function getMetricsProperty(): array
    {
        $metrics = app(DashboardMetricsService::class);

        $charged = $metrics->duesChargedForMonth($this->year, $this->month);
        $collected = $metrics->collections($this->year, $this->month);

        return [
            'charged' => $charged,
            'collected' => $collected,
            'outstanding' => max(0, $charged - $collected),
            'overdue' => $metrics->overdueDues($this->year, $this->month),
        ];
    }
}
