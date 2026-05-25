<?php

namespace App\Filament\Resources\UnitResource\Pages;

use App\Filament\Resources\UnitResource;
use App\Repositories\AccountRepository;
use Filament\Resources\Pages\CreateRecord;

class CreateUnit extends CreateRecord
{
    protected static string $resource = UnitResource::class;

    protected function afterCreate(): void
    {
        app(AccountRepository::class)->findOrCreateUnitAccount($this->record);
    }
}
