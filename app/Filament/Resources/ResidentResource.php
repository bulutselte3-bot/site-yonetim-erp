<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResidentResource\Pages;
use App\Models\Resident;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResidentResource extends Resource
{
    protected static ?string $model = Resident::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Sakinler';

    protected static ?string $modelLabel = 'Sakin';

    protected static ?string $pluralModelLabel = 'Sakinler';

    protected static string|\UnitEnum|null $navigationGroup = 'Tanımlar';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('first_name')->label('Ad')->required(),
            TextInput::make('last_name')->label('Soyad')->required(),
            TextInput::make('email')->label('E-posta')->email(),
            TextInput::make('phone')->label('Telefon'),
            TextInput::make('national_id')->label('TC Kimlik'),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')->label('Ad')->searchable(),
                TextColumn::make('last_name')->label('Soyad')->searchable(),
                TextColumn::make('email')->label('E-posta'),
                TextColumn::make('phone')->label('Telefon'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResidents::route('/'),
            'create' => Pages\CreateResident::route('/create'),
            'edit' => Pages\EditResident::route('/{record}/edit'),
        ];
    }
}
