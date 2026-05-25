<?php

namespace App\Filament\Pages;

use App\Models\Unit;
use App\Services\AccountStatementService;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class UnitLedgerPage extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Cari Ekstre';

    protected static ?string $title = 'Daire Cari Ekstre';

    protected static string|\UnitEnum|null $navigationGroup = 'Muhasebe';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.unit-ledger';

    public ?int $unitId = null;

    public ?string $fromDate = null;

    public ?string $toDate = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('unitId')
                    ->label('Daire')
                    ->options(Unit::query()->with('block')->get()->mapWithKeys(fn ($u) => [$u->id => $u->label()]))
                    ->searchable()
                    ->live()
                    ->required(),
                DatePicker::make('fromDate')->label('Başlangıç'),
                DatePicker::make('toDate')->label('Bitiş'),
            ])
            ->statePath('');
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): Collection => $this->getStatementRows())
            ->columns([
                TextColumn::make('date')->label('Tarih'),
                TextColumn::make('number')->label('Fiş'),
                TextColumn::make('description')->label('Açıklama'),
                TextColumn::make('debit')->label('Borç')->numeric(decimalPlaces: 2),
                TextColumn::make('credit')->label('Alacak')->numeric(decimalPlaces: 2),
                TextColumn::make('balance')->label('Bakiye')->numeric(decimalPlaces: 2),
            ])
            ->paginated(false);
    }

    protected function getStatementRows(): Collection
    {
        if (! $this->unitId) {
            return collect();
        }

        $unit = Unit::query()->with('account')->find($this->unitId);
        if (! $unit?->account_id) {
            return collect();
        }

        return app(AccountStatementService::class)->statement(
            $unit->account,
            $this->fromDate,
            $this->toDate,
        );
    }
}
