<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Filament\Resources\ResidentResource\Pages;
use App\Models\Resident;
use App\Services\ResidentFinancialService;
use App\Services\ResidentPortalService;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ResidentResource extends Resource
{
    use AuthorizesSiteErpAccess;

    protected static string $siteErpPermission = 'residents.manage';

    protected static ?string $model = Resident::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Sakinler';

    protected static ?string $modelLabel = 'Sakin';

    protected static ?string $pluralModelLabel = 'Sakinler';

    protected static string|\UnitEnum|null $navigationGroup = 'Tanımlar';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function canAccess(): bool
    {
        $user = auth()->user();
        $portal = app(ResidentPortalService::class);

        if ($portal->isPortalUser($user)) {
            return $user?->can('ledger.view') ?? false;
        }

        return static::userCanSiteErp();
    }

    public static function canCreate(): bool
    {
        return ! app(ResidentPortalService::class)->isPortalUser(auth()->user())
            && parent::canCreate();
    }

    public static function canEdit($record): bool
    {
        return ! app(ResidentPortalService::class)->isPortalUser(auth()->user())
            && parent::canEdit($record);
    }

    public static function canView($record): bool
    {
        if (app(ResidentPortalService::class)->isPortalUser(auth()->user())) {
            return (int) $record->getKey() === (int) auth()->user()?->resident_id;
        }

        return parent::canView($record);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (app(ResidentPortalService::class)->isPortalUser($user) && $user?->resident_id) {
            return $query->whereKey($user->resident_id);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Forms\Components\TextInput::make('first_name')->label('Ad')->required(),
            \Filament\Forms\Components\TextInput::make('last_name')->label('Soyad')->required(),
            \Filament\Forms\Components\TextInput::make('email')->label('E-posta')->email(),
            \Filament\Forms\Components\TextInput::make('phone')->label('Telefon'),
            \Filament\Forms\Components\TextInput::make('national_id')->label('TC Kimlik'),
            \Filament\Forms\Components\Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sakin bilgileri')->schema([
                    TextEntry::make('first_name')->label('Ad'),
                    TextEntry::make('last_name')->label('Soyad'),
                    TextEntry::make('email')->label('E-posta'),
                    TextEntry::make('phone')->label('Telefon'),
                    TextEntry::make('national_id')->label('TC Kimlik'),
                    TextEntry::make('notes')->label('Not')->columnSpanFull(),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')->label('Ad')->searchable()->sortable(),
                TextColumn::make('last_name')->label('Soyad')->searchable()->sortable(),
                TextColumn::make('primary_unit')
                    ->label('Birim')
                    ->state(function (Resident $record): string {
                        $units = app(ResidentFinancialService::class)->primaryUnits($record);

                        return $units->map(fn ($u) => $u->label())->join(', ') ?: '—';
                    })
                    ->toggleable(),
                TextColumn::make('balance')
                    ->label('Bakiye')
                    ->state(fn (Resident $record): float => app(ResidentFinancialService::class)->balance($record))
                    ->numeric(decimalPlaces: 2, decimalSeparator: ',', thousandsSeparator: '.')
                    ->suffix(' ₺')
                    ->color(fn (float $state): ?string => $state < -0.005 ? 'success' : ($state > 0.005 ? 'danger' : 'gray'))
                    ->description(fn (float $state): ?string => $state < -0.005 ? 'Fazla ödeme (alacak)' : null)
                    ->sortable(false),
                TextColumn::make('email')->label('E-posta')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')->label('Telefon')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultPaginationPageOption(50)
            ->paginated([10, 25, 50, 'all'])
            ->recordUrl(fn (Resident $record): string => static::getUrl('view', ['record' => $record]))
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }

    public static function residentLedgerTable(Table $table): Table
    {
        return $table
            ->heading('İşlem geçmişi')
            ->columns([
                TextColumn::make('date')->label('Tarih'),
                TextColumn::make('number')->label('Fiş'),
                TextColumn::make('description')->label('Açıklama')->wrap(),
                TextColumn::make('debit')->label('Borç')->numeric(decimalPlaces: 2),
                TextColumn::make('credit')->label('Alacak')->numeric(decimalPlaces: 2),
                TextColumn::make('balance')
                    ->label('Bakiye')
                    ->numeric(decimalPlaces: 2)
                    ->color(fn ($state): ?string => is_numeric($state) && (float) $state < -0.005 ? 'success' : null),
            ])
            ->paginated(false)
            ->emptyStateHeading('İşlem yok')
            ->emptyStateDescription('Seçilen birim için henüz cari hareket kaydı bulunmuyor.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResidents::route('/'),
            'create' => Pages\CreateResident::route('/create'),
            'view' => Pages\ViewResident::route('/{record}'),
            'edit' => Pages\EditResident::route('/{record}/edit'),
        ];
    }

}
