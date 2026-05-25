<?php

namespace App\Filament\Resources\HeatingPeriodResource\Pages;

use App\Filament\Resources\HeatingChargeRunResource;
use App\Filament\Resources\HeatingPeriodResource;
use App\Models\HeatingUnitReading;
use App\Models\Unit;
use App\Services\ChargeRunService;
use App\Services\HeatingChargeService;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class ManageHeatingPeriod extends EditRecord
{
    protected static string $resource = HeatingPeriodResource::class;

    protected static ?string $title = 'Isınma Borçlandırma (Toplu)';

    /** @var array<int, array<string, mixed>> */
    protected array $pendingReadingRows = [];

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dönem bilgileri')->schema([
                TextInput::make('label')->label('Dönem Adı')->required(),
                TextInput::make('year')->label('Yıl')->numeric()->required(),
                TextInput::make('month_from')->label('Başlangıç Ayı')->numeric()->required(),
                TextInput::make('month_to')->label('Bitiş Ayı')->numeric()->required(),
                TextInput::make('total_cost')
                    ->label('Toplam Doğalgaz Faturası (₺)')
                    ->numeric()
                    ->required()
                    ->helperText('Bu tutar, aşağıdaki 33 birimin tüketim oranına göre dağıtılır (dükkan dahil).'),
            ])->columns(2),
            Section::make('33 birim — doğalgaz tüketimi')
                ->description('A Blok Daire 1–16, B Blok Daire 1–16, B Blok Dükkan D1. Her satıra tüketim (m³) girin; kaydettikten sonra payları hesaplayın.')
                ->schema([
                    Repeater::make('reading_rows')
                        ->label('')
                        ->table([
                            TableColumn::make('Birim')->width('200px'),
                            TableColumn::make('Doğalgaz (m³)')->markAsRequired(),
                            TableColumn::make('Önceki Endeks'),
                            TableColumn::make('Güncel Endeks'),
                            TableColumn::make('Pay (₺)'),
                        ])
                        ->compact()
                        ->schema([
                            TextInput::make('unit_label')
                                ->label('Birim')
                                ->disabled()
                                ->dehydrated(false),
                            TextInput::make('reading_id')->hidden()->dehydrated(true),
                            TextInput::make('unit_id')->hidden()->dehydrated(true),
                            TextInput::make('consumption_amount')
                                ->label('Doğalgaz (m³)')
                                ->numeric()
                                ->minValue(0),
                            TextInput::make('previous_index')
                                ->label('Önceki Endeks')
                                ->numeric()
                                ->minValue(0),
                            TextInput::make('current_index')
                                ->label('Güncel Endeks')
                                ->numeric()
                                ->minValue(0),
                            TextInput::make('share_amount')
                                ->label('Pay (₺)')
                                ->numeric()
                                ->disabled()
                                ->dehydrated(false),
                        ])
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->pendingReadingRows = $data['reading_rows'] ?? [];
        unset($data['reading_rows']);

        return $data;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        app(HeatingChargeService::class)->ensureReadingsForPeriod($this->record);
        $this->record->load(['readings.unit.block']);

        $expectedCount = Unit::query()->where('status', 'active')->count();
        $data['reading_rows'] = $this->buildReadingRowsFromRecord();

        if (count($data['reading_rows']) !== $expectedCount) {
            Notification::make()
                ->title('Uyarı')
                ->body("Beklenen {$expectedCount} birim, listede " . count($data['reading_rows']) . ' satır var.')
                ->warning()
                ->send();
        }

        return $data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function buildReadingRowsFromRecord(): array
    {
        return $this->record->readings
            ->sortBy(fn (HeatingUnitReading $r) => sprintf(
                '%02d-%d-%04d',
                $r->unit->block?->sort_order ?? 99,
                ($r->unit->unit_type?->value ?? 'apartment') === 'shop' ? 1 : 0,
                ($r->unit->unit_type?->value ?? 'apartment') === 'shop'
                    ? 999
                    : (int) $r->unit->door_no,
            ))
            ->map(fn (HeatingUnitReading $r) => [
                'reading_id' => $r->id,
                'unit_id' => $r->unit_id,
                'unit_label' => $r->unit->label(),
                'previous_index' => $r->previous_index > 0 ? $r->previous_index : null,
                'current_index' => $r->current_index > 0 ? $r->current_index : null,
                'consumption_amount' => $r->consumption > 0 ? $r->consumption : null,
                'share_amount' => $r->share_amount > 0 ? $r->share_amount : null,
            ])
            ->values()
            ->all();
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);
        $this->persistReadingRows($this->pendingReadingRows);
        $this->pendingReadingRows = [];

        return $record;
    }

    /**
     * @param  array<int, array<string, mixed>>  $readingRows
     */
    protected function persistReadingRows(array $readingRows): void
    {
        if ($readingRows === []) {
            return;
        }

        $rows = [];
        foreach ($readingRows as $row) {
            if (empty($row['unit_id'])) {
                continue;
            }
            $rows[(int) $row['unit_id']] = [
                'previous_index' => $row['previous_index'] ?? null,
                'current_index' => $row['current_index'] ?? null,
                'consumption_amount' => $row['consumption_amount'] ?? null,
            ];
        }

        if ($rows !== []) {
            app(HeatingChargeService::class)->bulkUpdateReadings($this->record->fresh(), $rows);
        }
    }

    protected function persistFormThen(callable $callback): void
    {
        try {
            $state = $this->form->getState();
            $this->record->update(collect($state)->except('reading_rows')->all());
            $this->persistReadingRows($state['reading_rows'] ?? []);
            $callback();
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Form hatası')
                ->body(collect($e->errors())->flatten()->first())
                ->danger()
                ->send();
            throw $e;
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('calculate')
                ->label('Payları Hesapla')
                ->color('warning')
                ->action(function (): void {
                    $this->persistFormThen(function (): void {
                        app(HeatingChargeService::class)->calculateShares($this->record->fresh());
                        $this->fillForm();
                        Notification::make()
                            ->title('Paylar hesaplandı')
                            ->body('33 birimin payları tüketim oranına göre güncellendi.')
                            ->success()
                            ->send();
                    });
                }),
            Action::make('createAndPost')
                ->label('Borçlandır ve Kaydet')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Isınma borçlandırması')
                ->modalDescription('Formdaki tüketimler kaydedilir, 33 birime borç yazılır ve muhasebeye işlenir.')
                ->action(function (): void {
                    $this->persistFormThen(function (): void {
                        try {
                            $heating = app(HeatingChargeService::class);
                            $run = $heating->createChargeRunFromPeriod($this->record->fresh(), auth()->id() ?? 1);
                            app(ChargeRunService::class)->post($run, auth()->id() ?? 1);
                            Notification::make()
                                ->title('Isınma borçlandırması tamamlandı')
                                ->body($run->lines()->count() . ' birim borçlandırıldı. Toplam: '
                                    . number_format((float) $run->total_amount, 2, ',', '.') . ' ₺')
                                ->success()
                                ->send();
                        } catch (ValidationException $e) {
                            Notification::make()
                                ->title('Borçlandırma yapılamadı')
                                ->body(collect($e->errors())->flatten()->first())
                                ->danger()
                                ->send();
                        }
                    });
                }),
            Action::make('createChargeRun')
                ->label('Taslak Oluştur')
                ->requiresConfirmation()
                ->modalDescription('Muhasebeye işlemeden taslak borçlandırma oluşturur.')
                ->action(function (): void {
                    $this->persistFormThen(function (): void {
                        try {
                            $run = app(HeatingChargeService::class)->createChargeRunFromPeriod(
                                $this->record->fresh(),
                                auth()->id() ?? 1,
                            );
                            Notification::make()
                                ->title('Taslak borçlandırma oluşturuldu')
                                ->body($run->lines()->count() . ' satır — '
                                    . number_format((float) $run->total_amount, 2, ',', '.') . ' ₺')
                                ->success()
                                ->send();
                            $this->redirect(HeatingChargeRunResource::getUrl('edit', ['record' => $run]));
                        } catch (ValidationException $e) {
                            Notification::make()
                                ->title('Hata')
                                ->body(collect($e->errors())->flatten()->first())
                                ->danger()
                                ->send();
                        }
                    });
                }),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Tüketimler kaydedildi';
    }
}
