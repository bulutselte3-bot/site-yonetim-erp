<?php

namespace App\Filament\Resources\ExpenseBillResource\Pages;

use App\Filament\Resources\ExpenseBillResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExpenseBill extends EditRecord
{
    protected static string $resource = ExpenseBillResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
