<?php

namespace App\Services;

use App\Models\SiteSetting;

class SiteContextService
{
    public function siteName(): string
    {
        return SiteSetting::query()->value('site_name')
            ?? config('app.name', 'Site Yönetimi');
    }
}
