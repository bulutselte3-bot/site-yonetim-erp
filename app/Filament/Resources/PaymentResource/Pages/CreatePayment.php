<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource;
use App\Services\PaymentService;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function afterCreate(): void
    {
        $fifo = (bool) ($this->form->getState()['fifo_allocate'] ?? true);
        app(PaymentService::class)->recordAndPost($this->record, auth()->id() ?? 1, $fifo);
    }
}
