<?php

namespace App\Filament\Resources\HeatingChargeRunResource\Pages;

use App\Enums\ChargeRunType;
use App\Filament\Resources\HeatingChargeRunResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHeatingChargeRun extends CreateRecord
{
    protected static string $resource = HeatingChargeRunResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = ChargeRunType::Heating->value;
        $data['status'] = 'draft';

        return $data;
    }
}
