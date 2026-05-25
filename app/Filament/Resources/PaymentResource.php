<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Resources\PaymentResource\Pages;
use App\Models\SiteSetting;
use App\Models\Payment;
use App\Models\Unit;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'payments.manage';

    protected static ?string $model = Payment::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Ödemeler';

    protected static ?string $modelLabel = 'Ödeme';

    protected static ?string $pluralModelLabel = 'Ödemeler';

    protected static string|\UnitEnum|null $navigationGroup = 'Tahsilat';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')->label('Fiş No')->required(),
            DatePicker::make('payment_date')->label('Tarih')->required(),
            Select::make('unit_id')->label('Daire')->options(
                Unit::query()->with('block')->get()->mapWithKeys(fn ($u) => [$u->id => $u->label()])
            )->searchable()->required(),
            TextInput::make('payer_name')->label('Ödeyen'),
            TextInput::make('amount')->label('Tutar')->numeric()->required(),
            \Filament\Forms\Components\Toggle::make('fifo_allocate')
                ->label('Borçlardan otomatik düş (FIFO)')
                ->default(true)
                ->dehydrated(false),
            Select::make('method')->label('Yöntem')->options([
                'cash' => 'Nakit', 'bank_transfer' => 'Havale', 'card' => 'Kart', 'eft' => 'EFT',
            ])->default('bank_transfer')->live(),
            \Filament\Forms\Components\Placeholder::make('iban_hint')
                ->label('Site IBAN')
                ->content(fn (): string => SiteSetting::query()->value('bank_iban') ?: 'Site ayarlarında IBAN tanımlı değil')
                ->visible(fn ($get): bool => in_array($get('method'), ['bank_transfer', 'eft'], true)),
            TextInput::make('bank_reference')->label('Referans / dekont no'),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('number')->label('No')->searchable(),
            TextColumn::make('payment_date')->label('Tarih')->date('d.m.Y'),
            TextColumn::make('unit.block.code')->label('Blok'),
            TextColumn::make('unit.door_no')->label('Daire'),
            TextColumn::make('amount')->label('Tutar')->money('TRY'),
            TextColumn::make('method')->label('Yöntem'),
        ])->defaultSort('payment_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
