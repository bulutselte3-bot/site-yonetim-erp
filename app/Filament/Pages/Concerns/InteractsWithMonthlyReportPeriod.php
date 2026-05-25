<?php

namespace App\Filament\Pages\Concerns;

use App\Support\MonthlyReportPeriod;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

trait InteractsWithMonthlyReportPeriod
{
    public ?int $year = null;

    public ?int $month = null;

    protected function mountMonthlyPeriod(): void
    {
        $this->year = (int) session('report_year', now()->year);
        $this->month = (int) session('report_month', now()->month);
        $this->form->fill([
            'year' => $this->year,
            'month' => $this->month,
        ]);
    }

    protected function monthlyPeriodForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('year')
                    ->label('Yıl')
                    ->options(MonthlyReportPeriod::yearOptions())
                    ->default(now()->year)
                    ->live()
                    ->required(),
                Select::make('month')
                    ->label('Ay')
                    ->options(MonthlyReportPeriod::monthOptions())
                    ->default(now()->month)
                    ->live()
                    ->required(),
            ])
            ->columns(2)
            ->statePath('');
    }

    public function updatedYear(): void
    {
        $this->persistMonthlyPeriod();
    }

    public function updatedMonth(): void
    {
        $this->persistMonthlyPeriod();
    }

    protected function persistMonthlyPeriod(): void
    {
        session([
            'report_year' => $this->year,
            'report_month' => $this->month,
        ]);
    }

    public function period(): MonthlyReportPeriod
    {
        return MonthlyReportPeriod::from(
            $this->year ?? (int) now()->year,
            $this->month ?? (int) now()->month,
        );
    }

    public function pdfQuery(): array
    {
        return [
            'year' => $this->year,
            'month' => $this->month,
        ];
    }
}
