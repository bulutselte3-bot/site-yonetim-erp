<?php

namespace App\Filament\Resources;

use App\Enums\ChargeRunType;
use App\Filament\Resources\DuesChargeRunResource\Pages;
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

class DuesChargeRunResource extends Resource
{
    protected static ?string $model = ChargeRun::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Aidat';

    protected static ?string $modelLabel = 'Aidat Borçlandırma';

    protected static ?string $pluralModelLabel = 'Aidat Borçlandırmaları';

    protected static string|\UnitEnum|null $navigationGroup = 'Borçlandırma';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'aidat-borclandirma';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', ChargeRunType::Dues);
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
            TextColumn::make('title')->label('Başlık')->searchable(),
            TextColumn::make('period_year')->label('Yıl'),
            TextColumn::make('period_month')->label('Ay'),
            TextColumn::make('total_amount')->label('Toplam')->money('TRY'),
            TextColumn::make('status')->label('Durum')->badge(),
            TextColumn::make('due_date')->label('Vade')->date('d.m.Y'),
        ])->defaultSort('run_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDuesChargeRuns::route('/'),
            'create' => Pages\CreateDuesChargeRun::route('/create'),
            'edit' => Pages\EditDuesChargeRun::route('/{record}/edit'),
        ];
    }
}
