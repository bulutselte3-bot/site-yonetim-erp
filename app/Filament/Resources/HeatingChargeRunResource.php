<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Enums\ChargeRunType;
use App\Filament\Resources\HeatingChargeRunResource\Pages;
use App\Models\ChargeRun;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HeatingChargeRunResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'charges.manage';

    protected static ?string $model = ChargeRun::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $navigationLabel = 'Isınma';

    protected static ?string $modelLabel = 'Isınma Borçlandırma';

    protected static ?string $pluralModelLabel = 'Isınma Borçlandırmaları';

    protected static string|\UnitEnum|null $navigationGroup = 'Borçlandırma';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'isinma-borclandirma';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', ChargeRunType::Heating);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Başlık')->required(),
            TextInput::make('period_year')->label('Yıl')->numeric()->required(),
            TextInput::make('period_month')->label('Ay')->numeric()->required(),
            DatePicker::make('run_date')->label('Borçlandırma Tarihi')->required(),
            DatePicker::make('due_date')->label('Vade')->required(),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Başlık'),
            TextColumn::make('total_amount')->label('Toplam')->money('TRY'),
            TextColumn::make('status')->label('Durum')->badge(),
            TextColumn::make('due_date')->label('Vade')->date('d.m.Y'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeatingChargeRuns::route('/'),
            'create' => Pages\CreateHeatingChargeRun::route('/create'),
            'edit' => Pages\EditHeatingChargeRun::route('/{record}/edit'),
        ];
    }
}
