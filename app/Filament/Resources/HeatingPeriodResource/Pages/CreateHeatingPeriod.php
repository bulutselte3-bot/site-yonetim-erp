<?php

namespace App\Filament\Resources\HeatingPeriodResource\Pages;

use App\Filament\Resources\HeatingPeriodResource;
use App\Services\HeatingChargeService;
use Filament\Resources\Pages\CreateRecord;

class CreateHeatingPeriod extends CreateRecord
{
    protected static string $resource = HeatingPeriodResource::class;

    protected static ?string $title = 'Yeni Isınma Dönemi';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = $data['status'] ?? 'draft';
        $data['distribution_method'] = $data['distribution_method'] ?? 'consumption';

        return $data;
    }

    protected function afterCreate(): void
    {
        app(HeatingChargeService::class)->ensureReadingsForPeriod($this->record);
    }

    protected function getRedirectUrl(): string
    {
        return HeatingPeriodResource::getUrl('edit', ['record' => $this->record]);
    }
}
