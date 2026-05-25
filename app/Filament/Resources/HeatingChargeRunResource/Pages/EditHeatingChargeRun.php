<?php

namespace App\Filament\Resources\HeatingChargeRunResource\Pages;

use App\Enums\ChargeRunStatus;
use App\Filament\Resources\HeatingChargeRunResource;
use App\Services\ChargeRunService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditHeatingChargeRun extends EditRecord
{
    protected static string $resource = HeatingChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('post')
                ->label('Muhasebeye Kaydet')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status !== ChargeRunStatus::Posted)
                ->action(function (): void {
                    try {
                        app(ChargeRunService::class)->post($this->record, auth()->id() ?? 1);
                        $this->record->refresh();
                        Notification::make()->title('Isınma kaydedildi')->success()->send();
                    } catch (ValidationException $e) {
                        Notification::make()
                            ->title('Kayıt başarısız')
                            ->body(collect($e->errors())->flatten()->first())
                            ->danger()
                            ->send();
                    }
                }),
            DeleteAction::make()
                ->visible(fn () => $this->record->status !== ChargeRunStatus::Posted),
        ];
    }
}
