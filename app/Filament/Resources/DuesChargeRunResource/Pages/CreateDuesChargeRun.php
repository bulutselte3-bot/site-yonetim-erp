<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Enums\ChargeRunType;
use App\Filament\Resources\DuesChargeRunResource;
use App\Services\ChargeRunService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateDuesChargeRun extends CreateRecord
{
    protected static string $resource = DuesChargeRunResource::class;

    protected float $amountPerUnit = 0;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->amountPerUnit = (float) ($this->form->getState()['amount_per_unit'] ?? 0);

        $data['type'] = ChargeRunType::Dues->value;
        $data['status'] = 'draft';

        if (empty($data['title']) && ! empty($data['period_year']) && ! empty($data['period_month'])) {
            $data['title'] = sprintf('%d/%02d Aidat', $data['period_year'], $data['period_month']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        try {
            $run = app(ChargeRunService::class)->generateDuesLinesForOwners(
                $this->record,
                $this->amountPerUnit,
            );
            $this->record = $run;
            Notification::make()
                ->title('Maliklere işlendi')
                ->body($run->lines()->count() . ' daire borçlandırıldı.')
                ->success()
                ->send();
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Borç satırları oluşturulamadı')
                ->body(collect($e->errors())->flatten()->first())
                ->danger()
                ->send();
        }
    }
}
