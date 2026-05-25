<?php

namespace App\Filament\Resources\HeatingChargeRunResource\Pages;

use App\Filament\Resources\HeatingChargeRunResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeatingChargeRuns extends ListRecords
{
    protected static string $resource = HeatingChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
