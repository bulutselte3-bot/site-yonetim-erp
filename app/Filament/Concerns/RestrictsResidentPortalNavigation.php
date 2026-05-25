<?php

namespace App\Filament\Concerns;

use App\Services\ResidentPortalService;

trait RestrictsResidentPortalNavigation
{
    public static function shouldRegisterNavigation(): bool
    {
        if (app(ResidentPortalService::class)->isPortalUser(auth()->user())) {
            return false;
        }

        return parent::shouldRegisterNavigation();
    }
}
