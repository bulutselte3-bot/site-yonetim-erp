<?php

namespace App\Filament\Resources\DuesChargeRunResource\Pages;

use App\Filament\Resources\DuesChargeRunResource;
use App\Models\SiteSetting;
use App\Services\ChargeRunService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Validation\ValidationException;

class ListDuesChargeRuns extends ListRecords
{
    protected static string $resource = DuesChargeRunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('bulkDues')
                ->label('Toplu aidat bas')
                ->icon('heroicon-o-bolt')
                ->color('success')
                ->modalHeading('Toplu aidat borçlandırma')
                ->modalDescription('Tüm malik birimlerine aidat satırları oluşturulur ve tek seferde muhasebeye işlenir (charge_runs batch).')
                ->schema([
                    TextInput::make('period_year')->label('Yıl')->numeric()->required()->default((int) date('Y')),
                    TextInput::make('period_month')->label('Ay')->numeric()->minValue(1)->maxValue(12)->required()->default((int) date('m')),
                    TextInput::make('amount_per_unit')
                        ->label('Aidat Tutarı (₺)')
                        ->numeric()
                        ->required()
                        ->default(fn () => SiteSetting::query()->value('default_dues_amount') ?? 850),
                ])
                ->action(function (array $data): void {
                    try {
                        $run = app(ChargeRunService::class)->createAndPostDuesBatch(
                            (int) $data['period_year'],
                            (int) $data['period_month'],
                            (float) $data['amount_per_unit'],
                            auth()->id() ?? 1,
                        );

                        Notification::make()
                            ->title('Toplu aidat tamamlandı')
                            ->body($run->lines()->count() . ' birim · '
                                . number_format((float) $run->total_amount, 2, ',', '.') . ' ₺ deftere işlendi')
                            ->success()
                            ->send();

                        $this->redirect(DuesChargeRunResource::getUrl('edit', ['record' => $run]));
                    } catch (ValidationException $e) {
                        Notification::make()
                            ->title('Toplu aidat başarısız')
                            ->body(collect($e->errors())->flatten()->first())
                            ->danger()
                            ->send();
                    }
                }),
            CreateAction::make(),
        ];
    }
}
