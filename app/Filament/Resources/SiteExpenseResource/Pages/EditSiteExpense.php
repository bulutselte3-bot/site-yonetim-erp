<?php

namespace App\Filament\Resources\SiteExpenseResource\Pages;

use App\Filament\Resources\SiteExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSiteExpense extends EditRecord
{
    protected static string $resource = SiteExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
