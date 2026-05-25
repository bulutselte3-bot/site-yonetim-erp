<?php

namespace App\Filament\Resources\HeatingPeriodResource\Pages;

use App\Filament\Resources\HeatingPeriodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeatingPeriods extends ListRecords
{
    protected static string $resource = HeatingPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
