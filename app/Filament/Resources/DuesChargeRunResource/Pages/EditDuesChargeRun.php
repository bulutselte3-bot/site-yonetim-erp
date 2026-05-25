<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Enums\ChargeRunStatus;
use App\Filament\Resources\DuesChargeRunResource;
use App\Services\ChargeRunService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditDuesChargeRun extends EditRecord
{
    protected static string $resource = DuesChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('processOwners')
                ->label('Bütün maliklere işle')
                ->icon('heroicon-o-users')
                ->visible(fn () => $this->record->status !== ChargeRunStatus::Posted)
                ->schema([
                    TextInput::make('amount_per_unit')
                        ->label('Aidat Tutarı (₺)')
                        ->numeric()
                        ->required()
                        ->default(fn () => $this->record->lines()->avg('amount') ?: \App\Models\SiteSetting::query()->value('default_dues_amount')),
                ])
                ->action(function (array $data): void {
                    try {
                        $run = app(ChargeRunService::class)->generateDuesLinesForOwners(
                            $this->record,
                            (float) $data['amount_per_unit'],
                        );
                        $this->record = $run;
                        $this->refreshFormData(['total_amount', 'status']);
                        Notification::make()
                            ->title('Maliklere işlendi')
                            ->body($run->lines()->count() . ' daire, toplam ' . number_format((float) $run->total_amount, 2, ',', '.') . ' ₺')
                            ->success()
                            ->send();
                    } catch (ValidationException $e) {
                        Notification::make()
                            ->title('İşlem başarısız')
                            ->body(collect($e->errors())->flatten()->first())
                            ->danger()
                            ->send();
                    }
                }),
            Action::make('post')
                ->label('Muhasebeye Kaydet')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status !== ChargeRunStatus::Posted)
                ->action(function (): void {
                    try {
                        app(ChargeRunService::class)->post($this->record, auth()->id() ?? 1);
                        $this->record->refresh();
                        Notification::make()->title('Aidat kaydedildi')->success()->send();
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
