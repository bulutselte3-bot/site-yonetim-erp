<?php

namespace App\Filament\Widgets;

use App\Services\DashboardMetricsService;
use App\Support\MonthlyReportPeriod;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $year = (int) session('report_year', now()->year);
        $month = (int) session('report_month', now()->month);
        $period = MonthlyReportPeriod::from($year, $month);
        $metrics = app(DashboardMetricsService::class);

        $periodNote = $period->label() . ' dönemi';

        return [
            Stat::make('Gelir (Tahsilat)', number_format($metrics->income($year, $month), 2, ',', '.') . ' ₺')
                ->description($periodNote)
                ->color('success')
                ->icon('heroicon-o-arrow-trending-up'),
            Stat::make('Gider', number_format($metrics->expenses($year, $month), 2, ',', '.') . ' ₺')
                ->description('Site giderleri')
                ->color('danger')
                ->icon('heroicon-o-arrow-trending-down'),
            Stat::make('Tahsilat', number_format($metrics->collections($year, $month), 2, ',', '.') . ' ₺')
                ->description('Seçili ay')
                ->color('info')
                ->icon('heroicon-o-banknotes'),
            Stat::make('Geciken Aidat', number_format($metrics->overdueDues($year, $month), 2, ',', '.') . ' ₺')
                ->description('Dönem açık bakiye')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle'),
        ];
    }
}
