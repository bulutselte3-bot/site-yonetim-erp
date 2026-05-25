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

class MonthlyIncomeExpenseReportPage extends Page implements HasForms
{
    use AuthorizesSiteErpAccess;
    use InteractsWithForms;
    use InteractsWithMonthlyReportPeriod;

    protected static string $siteErpPermission = 'reports.view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $navigationLabel = 'Gelir-Gider';

    protected static ?string $title = 'Aylık Gelir-Gider Raporu';

    protected static string|\UnitEnum|null $navigationGroup = 'Raporlar';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'raporlar/gelir-gider';

    protected string $view = 'filament.pages.monthly-income-expense-report';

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

        return [
            'income' => $metrics->income($this->year, $this->month),
            'expenses' => $metrics->expenses($this->year, $this->month),
            'net' => $metrics->netForMonth($this->year, $this->month),
            'overdue' => $metrics->overdueDues($this->year, $this->month),
        ];
    }
}
