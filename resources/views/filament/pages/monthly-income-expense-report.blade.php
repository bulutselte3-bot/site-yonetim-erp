<x-filament-panels::page>
    <form class="mb-6">
        {{ $this->form }}
    </form>

    <div class="mb-4 flex flex-wrap gap-2">
        <x-filament::button tag="a" href="{{ route('reports.income-expense', $this->pdfQuery()) }}" target="_blank">
            PDF Olarak İndir
        </x-filament::button>
        <x-filament::button tag="a" href="{{ route('reports.income-expense', $this->pdfQuery()) }}" target="_blank" color="gray">
            PDF Paylaş
        </x-filament::button>
    </div>

    @php($m = $this->metrics)
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <x-filament::section>
            <x-slot name="heading">Gelir (Tahsilat)</x-slot>
            <p class="text-2xl font-semibold">{{ number_format($m['income'], 2, ',', '.') }} ₺</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Gider</x-slot>
            <p class="text-2xl font-semibold">{{ number_format($m['expenses'], 2, ',', '.') }} ₺</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Net</x-slot>
            <p class="text-2xl font-semibold">{{ number_format($m['net'], 2, ',', '.') }} ₺</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Geciken Aidat</x-slot>
            <p class="text-2xl font-semibold">{{ number_format($m['overdue'], 2, ',', '.') }} ₺</p>
        </x-filament::section>
    </div>
</x-filament-panels::page>
