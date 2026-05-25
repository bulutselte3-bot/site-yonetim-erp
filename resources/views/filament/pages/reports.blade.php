<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Cari Ekstre</x-slot>
            <p class="text-sm text-gray-500 mb-3">Daire bazlı cari hesap ekstresi PDF.</p>
            <x-filament::button tag="a" href="{{ route('reports.income-expense') }}" target="_blank">
                Gelir-Gider Özeti
            </x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Makbuz</x-slot>
            <p class="text-sm text-gray-500 mb-3">Son tahsilatlar için örnek makbuz.</p>
            <x-filament::button tag="a" href="{{ route('reports.receipt', ['payment' => 1]) }}" target="_blank" color="gray">
                Örnek Makbuz (TAH-00001)
            </x-filament::button>
        </x-filament::section>
    </div>
</x-filament-panels::page>
