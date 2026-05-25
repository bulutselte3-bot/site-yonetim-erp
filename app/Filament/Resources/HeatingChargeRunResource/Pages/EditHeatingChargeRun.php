<?php

namespace App\Filament\Resources\HeatingChargeRunResource\Pages;

use App\Filament\Resources\HeatingChargeRunResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHeatingChargeRun extends EditRecord
{
    protected static string $resource = HeatingChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
