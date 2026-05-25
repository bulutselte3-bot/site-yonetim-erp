<?php

namespace App\Filament\Resources\SiteExpenseResource\Pages;

use App\Filament\Resources\SiteExpenseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSiteExpenses extends ListRecords
{
    protected static string $resource = SiteExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
