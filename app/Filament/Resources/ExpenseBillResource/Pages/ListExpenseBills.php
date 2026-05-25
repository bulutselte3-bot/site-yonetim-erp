<?php

namespace App\Filament\Resources\ExpenseBillResource\Pages;

use App\Filament\Resources\ExpenseBillResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExpenseBills extends ListRecords
{
    protected static string $resource = ExpenseBillResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
