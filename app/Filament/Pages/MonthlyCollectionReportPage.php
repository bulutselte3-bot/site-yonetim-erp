<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Pages\Concerns\InteractsWithMonthlyReportPeriod;
use App\Models\Payment;
use App\Services\DashboardMetricsService;
use App\Support\MonthlyReportPeriod;
use BackedEnum;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class MonthlyCollectionReportPage extends Page implements HasForms, HasTable
{
    use AuthorizesSiteErpAccess;
    use InteractsWithForms;
    use InteractsWithMonthlyReportPeriod;
    use InteractsWithTable;

    protected static string $siteErpPermission = 'reports.view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Tahsilat Özeti';

    protected static ?string $title = 'Aylık Tahsilat Özeti';

    protected static string|\UnitEnum|null $navigationGroup = 'Raporlar';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'raporlar/tahsilat';

    protected string $view = 'filament.pages.monthly-collection-report';

    public function mount(): void
    {
        $this->mountMonthlyPeriod();
    }

    public function form(Schema $schema): Schema
    {
        return $this->monthlyPeriodForm($schema);
    }

    public function getTotalCollectionsProperty(): float
    {
        return app(DashboardMetricsService::class)->collections($this->year, $this->month);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): Collection => $this->getPayments())
            ->columns([
                TextColumn::make('number')->label('Fiş No'),
                TextColumn::make('payment_date')->label('Tarih')->date('d.m.Y'),
                TextColumn::make('unit_label')->label('Daire'),
                TextColumn::make('payer_name')->label('Ödeyen'),
                TextColumn::make('amount')->label('Tutar')->numeric(decimalPlaces: 2),
                TextColumn::make('method')->label('Yöntem'),
            ])
            ->paginated(false);
    }

    protected function getPayments(): Collection
    {
        [$from, $to] = MonthlyReportPeriod::from($this->year, $this->month)->dateRange();

        return Payment::query()
            ->with('unit.block')
            ->whereBetween('payment_date', [$from, $to])
            ->orderBy('payment_date')
            ->orderBy('number')
            ->get()
            ->map(fn (Payment $payment) => [
                'number' => $payment->number,
                'payment_date' => $payment->payment_date,
                'unit_label' => $payment->unit?->label(),
                'payer_name' => $payment->payer_name,
                'amount' => $payment->amount,
                'method' => $payment->method?->value ?? $payment->method,
            ]);
    }
}
