<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Filament\Resources\DuesChargeRunResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDuesChargeRuns extends ListRecords
{
    protected static string $resource = DuesChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
