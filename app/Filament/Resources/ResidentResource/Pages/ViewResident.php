<?php

namespace App\Filament\Resources\ResidentResource\Pages;

use App\Filament\Resources\ResidentResource;
use App\Filament\Resources\ResidentResource\Concerns\InteractsWithResidentFinancial;
use App\Filament\Pages\UnitLedgerPage;
use App\Services\ResidentFinancialService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Contracts\HasTable;

class ViewResident extends ViewRecord implements HasTable
{
    use InteractsWithResidentFinancial;

    protected static string $resource = ResidentResource::class;

    protected function getHeaderActions(): array
    {
        $units = app(ResidentFinancialService::class)->primaryUnits($this->getRecord());
        $firstUnit = $units->first();

        return [
            Action::make('cariEkstre')
                ->label('Cari ekstre')
                ->icon('heroicon-o-clipboard-document-list')
                ->url(fn () => $firstUnit
                    ? UnitLedgerPage::getUrl() . '?unit=' . $firstUnit->id
                    : null)
                ->visible(fn () => $firstUnit !== null)
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
