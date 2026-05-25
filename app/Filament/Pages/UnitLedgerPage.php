<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Models\Unit;
use App\Services\ResidentPortalService;
use App\Services\AccountStatementService;
use App\Support\MonthlyReportPeriod;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class UnitLedgerPage extends Page implements HasForms, HasTable
{
    use AuthorizesSiteErpAccess;
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        if (app(ResidentPortalService::class)->isPortalUser($user)) {
            return $user?->can('ledger.view') ?? false;
        }

        return parent::canAccess();
    }

    protected static string $siteErpPermission = 'ledger.view';
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Cari Ekstre';

    protected static ?string $title = 'Daire Cari Ekstre';

    protected static string|\UnitEnum|null $navigationGroup = 'Raporlar';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'cari-ekstre';

    protected string $view = 'filament.pages.unit-ledger';

    public ?int $unitId = null;

    public ?int $year = null;

    public ?int $month = null;

    public ?string $fromDate = null;

    public ?string $toDate = null;

    public function mount(): void
    {
        $portal = app(ResidentPortalService::class);

        if (request()->filled('unit')) {
            $requested = (int) request()->query('unit');
            if ($portal->canAccessUnit(auth()->user(), $requested)) {
                $this->unitId = $requested;
            }
        }

        if ($this->unitId === null && $portal->isPortalUser(auth()->user())) {
            $this->unitId = $portal->allowedUnitIds(auth()->user())[0] ?? null;
        }

        $this->year = (int) session('report_year', now()->year);
        $this->month = (int) session('report_month', now()->month);
        $this->applyPeriodDates();
        $this->form->fill([
            'unitId' => $this->unitId,
            'year' => $this->year,
            'month' => $this->month,
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('unitId')
                    ->label('Daire')
                    ->options(fn () => app(ResidentPortalService::class)
                        ->scopeUnitsQuery(Unit::query()->with('block'), auth()->user())
                        ->get()
                        ->mapWithKeys(fn ($u) => [$u->id => $u->label()]))
                    ->searchable()
                    ->live()
                    ->disabled(fn () => app(ResidentPortalService::class)->isPortalUser(auth()->user())
                        && count(app(ResidentPortalService::class)->allowedUnitIds(auth()->user())) <= 1)
                    ->required(),
                Select::make('year')
                    ->label('Yıl')
                    ->options(MonthlyReportPeriod::yearOptions())
                    ->live()
                    ->required(),
                Select::make('month')
                    ->label('Ay')
                    ->options(MonthlyReportPeriod::monthOptions())
                    ->live()
                    ->required(),
                DatePicker::make('fromDate')->label('Başlangıç')->live(),
                DatePicker::make('toDate')->label('Bitiş')->live(),
            ])
            ->columns(2)
            ->statePath('');
    }

    public function updatedYear(): void
    {
        $this->onPeriodChanged();
    }

    public function updatedMonth(): void
    {
        $this->onPeriodChanged();
    }

    protected function onPeriodChanged(): void
    {
        session([
            'report_year' => $this->year,
            'report_month' => $this->month,
        ]);
        $this->applyPeriodDates();
    }

    protected function applyPeriodDates(): void
    {
        if (! $this->year || ! $this->month) {
            return;
        }

        [$from, $to] = MonthlyReportPeriod::from($this->year, $this->month)->dateRange();
        $this->fromDate = $from;
        $this->toDate = $to;
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): Collection => $this->getStatementRows())
            ->columns([
                TextColumn::make('date')->label('Tarih'),
                TextColumn::make('number')->label('Fiş'),
                TextColumn::make('description')->label('Açıklama'),
                TextColumn::make('debit')->label('Borç')->numeric(decimalPlaces: 2),
                TextColumn::make('credit')->label('Alacak')->numeric(decimalPlaces: 2),
                TextColumn::make('balance')->label('Bakiye')->numeric(decimalPlaces: 2),
            ])
            ->paginated(false);
    }

    protected function getStatementRows(): Collection
    {
        if (! $this->unitId) {
            return collect();
        }

        $unit = Unit::query()->with('account')->find($this->unitId);
        if (! $unit?->account_id) {
            return collect();
        }

        return app(AccountStatementService::class)->statement(
            $unit->account,
            $this->fromDate,
            $this->toDate,
        );
    }

    public function pdfQuery(): array
    {
        return array_filter([
            'unit' => $this->unitId,
            'year' => $this->year,
            'month' => $this->month,
            'from' => $this->fromDate,
            'to' => $this->toDate,
        ]);
    }
}
