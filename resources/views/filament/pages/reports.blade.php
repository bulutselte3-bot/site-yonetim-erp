<x-filament-panels::page>
    <x-filament::section class="mb-6">
        <x-slot name="heading">Aylık raporlar</x-slot>
        <p class="text-sm text-gray-500">
            Yıl ve ay seçerek dönem bazlı raporları görüntüleyin; her rapor sayfasından PDF indirebilir veya paylaşabilirsiniz.
        </p>
    </x-filament::section>

    <div class="grid gap-4 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Gelir-Gider Raporu</x-slot>
            <p class="text-sm text-gray-500 mb-3">Seçilen ay için tahsilat, gider ve net özet.</p>
            <x-filament::button tag="a" href="{{ \App\Filament\Pages\MonthlyIncomeExpenseReportPage::getUrl() }}">
                Raporu Görüntüle
            </x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Tahsilat Özeti</x-slot>
            <p class="text-sm text-gray-500 mb-3">Ay içindeki tüm tahsilatlar ve toplam.</p>
            <x-filament::button tag="a" href="{{ \App\Filament\Pages\MonthlyCollectionReportPage::getUrl() }}">
                Raporu Görüntüle
            </x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Borç / Aidat Özeti</x-slot>
            <p class="text-sm text-gray-500 mb-3">Dönem borçlandırması, tahsilat ve açık bakiye.</p>
            <x-filament::button tag="a" href="{{ \App\Filament\Pages\MonthlyDuesDebtReportPage::getUrl() }}">
                Raporu Görüntüle
            </x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Daire Cari Ekstre</x-slot>
            <p class="text-sm text-gray-500 mb-3">Daire seçimi ve ay filtresi ile ekstre PDF.</p>
            <x-filament::button tag="a" href="{{ \App\Filament\Pages\UnitLedgerPage::getUrl() }}" color="gray">
                Ekstre Sayfası
            </x-filament::button>
        </x-filament::section>
    </div>
</x-filament-panels::page>
