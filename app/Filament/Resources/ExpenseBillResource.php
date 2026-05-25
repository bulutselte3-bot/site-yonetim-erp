<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseBillResource\Pages;
use App\Models\ExpenseBill;
use App\Models\ExpenseCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExpenseBillResource extends Resource
{
    protected static ?string $model = ExpenseBill::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Ek Gider';

    protected static ?string $modelLabel = 'Ek Gider Faturası';

    protected static ?string $pluralModelLabel = 'Ek Gider Faturaları';

    protected static string|\UnitEnum|null $navigationGroup = 'Borçlandırma';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Başlık')->required(),
            DatePicker::make('bill_date')->label('Fatura Tarihi')->required(),
            DatePicker::make('due_date')->label('Vade'),
            Select::make('expense_category_id')->label('Kategori')->options(ExpenseCategory::query()->pluck('name', 'id')),
            TextInput::make('total_amount')->label('Tutar')->numeric()->required(),
            Select::make('distribution_method')->label('Dağıtım')->options([
                'equal' => 'Eşit', 'share_ratio' => 'Arsa Payı', 'net_m2' => 'Net m²',
            ])->default('equal'),
            Select::make('status')->label('Durum')->options(['draft' => 'Taslak', 'posted' => 'Kesinleşti'])->default('draft'),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Başlık')->searchable(),
            TextColumn::make('bill_date')->label('Tarih')->date('d.m.Y'),
            TextColumn::make('total_amount')->label('Tutar')->money('TRY'),
            TextColumn::make('status')->label('Durum')->badge(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpenseBills::route('/'),
            'create' => Pages\CreateExpenseBill::route('/create'),
            'edit' => Pages\EditExpenseBill::route('/{record}/edit'),
        ];
    }
}
