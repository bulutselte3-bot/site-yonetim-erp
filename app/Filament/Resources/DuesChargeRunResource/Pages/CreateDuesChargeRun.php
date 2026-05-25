<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Enums\ChargeRunType;
use App\Filament\Resources\DuesChargeRunResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDuesChargeRun extends CreateRecord
{
    protected static string $resource = DuesChargeRunResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = ChargeRunType::Dues->value;
        $data['status'] = 'draft';

        return $data;
    }
}
