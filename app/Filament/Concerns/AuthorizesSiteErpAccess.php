<?php

namespace App\Filament\Concerns;

use App\Services\ResidentPortalService;

trait AuthorizesSiteErpAccess
{
    protected static function siteErpPermission(): string
    {
        return property_exists(static::class, 'siteErpPermission')
            ? static::$siteErpPermission
            : 'reports.view';
    }

    protected static function userCanSiteErp(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->can(static::siteErpPermission());
    }

    public static function canAccess(): bool
    {
        if (app(ResidentPortalService::class)->isPortalUser(auth()->user())) {
            return false;
        }

        return static::userCanSiteErp();
    }

    public static function canViewAny(): bool
    {
        return static::userCanSiteErp();
    }

    public static function canCreate(): bool
    {
        return static::userCanSiteErp();
    }

    public static function canEdit($record): bool
    {
        return static::userCanSiteErp();
    }

    public static function canDelete($record): bool
    {
        return static::userCanSiteErp();
    }

    public static function canView($record): bool
    {
        return static::userCanSiteErp();
    }
}
