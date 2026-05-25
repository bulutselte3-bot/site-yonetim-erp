<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Filament\Resources\DuesChargeRunResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDuesChargeRun extends EditRecord
{
    protected static string $resource = DuesChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
