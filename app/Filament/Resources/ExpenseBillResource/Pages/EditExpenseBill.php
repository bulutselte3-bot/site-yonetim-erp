<?php

namespace App\Filament\Resources\ExpenseBillResource\Pages;

use App\Filament\Resources\ExpenseBillResource;
use App\Services\ExpenseBillChargeService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditExpenseBill extends EditRecord
{
    protected static string $resource = ExpenseBillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('distribute')
                ->label('Birimlere dağıt')
                ->icon('heroicon-o-calculator')
                ->color('warning')
                ->visible(fn () => $this->record->status !== 'posted')
                ->requiresConfirmation()
                ->modalDescription(fn () => $this->record->charge_run_id
                    ? 'Mevcut taslak satırlar yeniden hesaplanır.'
                    : 'charge_run ve charge_run_lines oluşturulur (ek gider batch).')
                ->action(function (): void {
                    try {
                        $run = app(ExpenseBillChargeService::class)->generateChargeRun($this->record);
                        $this->record->refresh();
                        Notification::make()
                            ->title('Dağıtım tamamlandı')
                            ->body($run->lines()->count() . ' birim · '
                                . number_format((float) $run->total_amount, 2, ',', '.') . ' ₺')
                            ->success()
                            ->send();
                    } catch (ValidationException $e) {
                        Notification::make()
                            ->title('Dağıtım başarısız')
                            ->body(collect($e->errors())->flatten()->first())
                            ->danger()
                            ->send();
                    }
                }),
            Action::make('post')
                ->label('Muhasebeye Kaydet')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status !== 'posted')
                ->action(function (): void {
                    try {
                        app(ExpenseBillChargeService::class)->postBill($this->record, auth()->id() ?? 1);
                        $this->record->refresh();
                        Notification::make()->title('Ek gider deftere işlendi')->success()->send();
                    } catch (ValidationException $e) {
                        Notification::make()
                            ->title('Kayıt başarısız')
                            ->body(collect($e->errors())->flatten()->first())
                            ->danger()
                            ->send();
                    }
                }),
            DeleteAction::make()
                ->visible(fn () => $this->record->status !== 'posted'),
        ];
    }
}
