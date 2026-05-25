<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Resources\HeatingPeriodResource\Pages;
use App\Models\HeatingPeriod;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeatingPeriodResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'charges.manage';

    protected static ?string $model = HeatingPeriod::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $navigationLabel = 'Isınma Toplu';

    protected static ?string $modelLabel = 'Isınma Dönemi';

    protected static ?string $pluralModelLabel = 'Isınma Dönemleri';

    protected static string|\UnitEnum|null $navigationGroup = 'Borçlandırma';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'isinma-toplu';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')->label('Dönem Adı')->required(),
            TextInput::make('year')->label('Yıl')->numeric()->required(),
            TextInput::make('month_from')->label('Başlangıç Ayı')->numeric()->minValue(1)->maxValue(12)->required(),
            TextInput::make('month_to')->label('Bitiş Ayı')->numeric()->minValue(1)->maxValue(12)->required(),
            TextInput::make('total_cost')->label('Toplam Fatura (₺)')->numeric()->required(),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->label('Dönem')->searchable(),
                TextColumn::make('year')->label('Yıl'),
                TextColumn::make('total_cost')->label('Toplam Fatura')->money('TRY'),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('readings_count')->label('Birim')->counts('readings'),
            ])
            ->recordUrl(fn (HeatingPeriod $record): string => static::getUrl('edit', ['record' => $record]))
            ->defaultSort('year', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeatingPeriods::route('/'),
            'create' => Pages\CreateHeatingPeriod::route('/create'),
            'edit' => Pages\ManageHeatingPeriod::route('/{record}/edit'),
        ];
    }
}
