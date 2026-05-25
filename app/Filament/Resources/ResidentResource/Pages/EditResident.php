<?php

namespace App\Filament\Resources\ResidentResource\Pages;

use App\Filament\Resources\ResidentResource;
use App\Filament\Resources\ResidentResource\Concerns\InteractsWithResidentFinancial;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Contracts\HasTable;

class EditResident extends EditRecord implements HasTable
{
    use InteractsWithResidentFinancial;

    protected static string $resource = ResidentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
