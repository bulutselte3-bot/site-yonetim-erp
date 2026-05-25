<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Resources\BlockResource\Pages;
use App\Models\Block;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlockResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'blocks.manage';

    protected static ?string $model = Block::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Bloklar';

    protected static ?string $modelLabel = 'Blok';

    protected static ?string $pluralModelLabel = 'Bloklar';

    protected static string|\UnitEnum|null $navigationGroup = 'Tanımlar';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Kod')->required()->maxLength(10),
            TextInput::make('name')->label('Ad')->required(),
            Textarea::make('description')->label('Açıklama')->columnSpanFull(),
            TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kod')->searchable(),
                TextColumn::make('name')->label('Ad')->searchable(),
                TextColumn::make('apartments_count')->counts('apartments')->label('Daire'),
                TextColumn::make('shops_count')->counts('shops')->label('Dükkan'),
                TextColumn::make('sort_order')->label('Sıra'),
            ])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlocks::route('/'),
            'create' => Pages\CreateBlock::route('/create'),
            'edit' => Pages\EditBlock::route('/{record}/edit'),
        ];
    }
}
