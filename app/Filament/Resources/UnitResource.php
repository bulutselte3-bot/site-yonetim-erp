<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Enums\UnitType;
use App\Filament\Resources\UnitResource\Pages;
use App\Models\Block;
use App\Models\Unit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UnitResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'units.manage';

    protected static ?string $model = Unit::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Daireler';

    protected static ?string $modelLabel = 'Daire';

    protected static ?string $pluralModelLabel = 'Daireler';

    protected static string|\UnitEnum|null $navigationGroup = 'Tanımlar';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'door_no';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('block');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('block_id')->label('Blok')->options(Block::query()->pluck('name', 'id'))->required()->searchable(),
            Select::make('unit_type')->label('Birim Tipi')->options([
                UnitType::Apartment->value => UnitType::Apartment->label(),
                UnitType::Shop->value => UnitType::Shop->label(),
            ])->default(UnitType::Apartment->value)->required(),
            TextInput::make('door_no')->label('Kapı No')->required(),
            TextInput::make('owner_name')->label('Malik adı')->maxLength(120),
            TextInput::make('share_ratio')->label('Arsa Payı')->numeric()->default(1),
            Select::make('status')->label('Durum')->options(['active' => 'Aktif', 'inactive' => 'Pasif'])->default('active'),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_label')
                    ->label('Daire / Malik')
                    ->state(fn (Unit $record): string => $record->labelWithOwner())
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $q) use ($search) {
                            $q->where('door_no', 'like', "%{$search}%")
                                ->orWhere('owner_name', 'like', "%{$search}%")
                                ->orWhereHas('block', fn (Builder $b) => $b->where('code', 'like', "%{$search}%"));
                        });
                    }),
                TextColumn::make('unit_type')->label('Tip')->formatStateUsing(fn ($state) => $state?->label() ?? '-')->badge(),
                TextColumn::make('share_ratio')->label('Pay'),
                TextColumn::make('status')->label('Durum')->badge(),
            ])
            ->defaultSort('block_id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUnits::route('/'),
            'create' => Pages\CreateUnit::route('/create'),
            'edit' => Pages\EditUnit::route('/{record}/edit'),
        ];
    }
}
