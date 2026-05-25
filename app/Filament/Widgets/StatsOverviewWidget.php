<?php

namespace App\Filament\Widgets;

use App\Services\DashboardMetricsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $metrics = app(DashboardMetricsService::class);

        return [
            Stat::make('Gelir (Tahsilat)', number_format($metrics->income(), 2, ',', '.') . ' ₺')
                ->description('Toplam tahsilat')
                ->color('success')
                ->icon('heroicon-o-arrow-trending-up'),
            Stat::make('Gider', number_format($metrics->expenses(), 2, ',', '.') . ' ₺')
                ->description('Site giderleri')
                ->color('danger')
                ->icon('heroicon-o-arrow-trending-down'),
            Stat::make('Tahsilat', number_format($metrics->collections(), 2, ',', '.') . ' ₺')
                ->description('Bu dönem')
                ->color('info')
                ->icon('heroicon-o-banknotes'),
            Stat::make('Geciken Aidat', number_format($metrics->overdueDues(), 2, ',', '.') . ' ₺')
                ->description('Tahmini açık bakiye')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle'),
        ];
    }
}
