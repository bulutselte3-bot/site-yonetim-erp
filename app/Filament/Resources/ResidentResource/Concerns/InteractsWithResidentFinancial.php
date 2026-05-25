<?php

namespace App\Filament\Resources\ResidentResource\Concerns;

use App\Filament\Resources\ResidentResource;
use App\Models\Resident;
use App\Services\ResidentFinancialService;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

trait InteractsWithResidentFinancial
{
    use InteractsWithTable;
    public function financialSummary(): array
    {
        /** @var Resident $record */
        $record = $this->getRecord();

        return app(ResidentFinancialService::class)->summary($record);
    }

    public function hasResidentFinancialPanel(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return ResidentResource::residentLedgerTable($table)
            ->records(fn (): Collection => app(ResidentFinancialService::class)
                ->statementRows($this->getRecord()));
    }

    public function content(Schema $schema): Schema
    {
        if ($this->hasCombinedRelationManagerTabsWithContent()) {
            return parent::content($schema);
        }

        $components = [];

        if ($this instanceof \Filament\Resources\Pages\ViewRecord && $this->hasInfolist()) {
            $components[] = $this->getInfolistContentComponent();
        } else {
            $components[] = $this->getFormContentComponent();
        }

        $components[] = Section::make('Cari özet')
            ->description('Birincil malik olduğu birim(ler)in cari hesabı — borç, alacak ve işlem geçmişi')
            ->schema(array_filter([
                SchemaView::make('filament.resources.residents.financial-summary')
                    ->viewData(fn (): array => [
                        'summary' => $this->financialSummary(),
                    ]),
                $this->financialSummary()['units']->isNotEmpty() ? EmbeddedTable::make() : null,
            ]));

        $components[] = $this->getRelationManagersContentComponent();

        return $schema->components($components);
    }
}
