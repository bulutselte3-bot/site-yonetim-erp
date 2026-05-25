<x-filament-panels::page>
    <form class="mb-6">
        {{ $this->form }}
    </form>

    <div class="mb-4 flex flex-wrap gap-2">
        <x-filament::button tag="a" href="{{ route('reports.collections', $this->pdfQuery()) }}" target="_blank">
            PDF Olarak İndir
        </x-filament::button>
        <x-filament::button tag="a" href="{{ route('reports.collections', $this->pdfQuery()) }}" target="_blank" color="gray">
            PDF Paylaş
        </x-filament::button>
    </div>

    <x-filament::section class="mb-4">
        <x-slot name="heading">Toplam Tahsilat</x-slot>
        <p class="text-2xl font-semibold">{{ number_format($this->totalCollections, 2, ',', '.') }} ₺</p>
        <p class="text-sm text-gray-500 mt-1">Dönem: {{ $this->period()->label() }}</p>
    </x-filament::section>

    {{ $this->table }}
</x-filament-panels::page>
