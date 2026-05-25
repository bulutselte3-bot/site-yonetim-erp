<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Resources\SiteExpenseResource\Pages;
use App\Models\ExpenseCategory;
use App\Models\SiteExpense;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteExpenseResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'expenses.manage';

    protected static ?string $model = SiteExpense::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static ?string $navigationLabel = 'Site Giderleri';

    protected static ?string $modelLabel = 'Site Gideri';

    protected static ?string $pluralModelLabel = 'Site Giderleri';

    protected static string|\UnitEnum|null $navigationGroup = 'Muhasebe';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('expense_category_id')->label('Kategori')->options(ExpenseCategory::query()->pluck('name', 'id'))->required(),
            DatePicker::make('expense_date')->label('Tarih')->required(),
            TextInput::make('vendor')->label('Tedarikçi'),
            TextInput::make('description')->label('Açıklama')->required(),
            TextInput::make('amount')->label('Tutar')->numeric()->required(),
            TextInput::make('invoice_no')->label('Fatura No'),
            Select::make('payment_method')->label('Ödeme')->options([
                'cash' => 'Nakit', 'bank_transfer' => 'Havale',
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('expense_date')->label('Tarih')->date('d.m.Y'),
            TextColumn::make('category.name')->label('Kategori'),
            TextColumn::make('description')->label('Açıklama')->limit(40),
            TextColumn::make('amount')->label('Tutar')->money('TRY'),
            TextColumn::make('vendor')->label('Tedarikçi'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteExpenses::route('/'),
            'create' => Pages\CreateSiteExpense::route('/create'),
            'edit' => Pages\EditSiteExpense::route('/{record}/edit'),
        ];
    }
}
