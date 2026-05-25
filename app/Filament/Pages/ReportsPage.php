<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AuthorizesSiteErpAccess;
use App\Services\ResidentPortalService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class ReportsPage extends Page
{
    use AuthorizesSiteErpAccess;

    public static function canAccess(): bool
    {
        if (app(ResidentPortalService::class)->isPortalUser(auth()->user())) {
            return auth()->user()?->can('ledger.view') ?? false;
        }

        return static::userCanSiteErp();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        if (app(ResidentPortalService::class)->isPortalUser(auth()->user())) {
            $this->redirect(UnitLedgerPage::getUrl());
        }
    }

    protected static string $siteErpPermission = 'reports.view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Raporlar';

    protected static ?string $title = 'Raporlar';

    protected static string|\UnitEnum|null $navigationGroup = 'Raporlar';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.reports';

    protected static ?string $slug = 'raporlar';
}
