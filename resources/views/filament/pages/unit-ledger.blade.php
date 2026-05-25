<x-filament-panels::page>
    <form class="mb-6">
        {{ $this->form }}
    </form>

    <div class="mb-4 flex flex-wrap gap-2">
        @if($unitId)
            <x-filament::button tag="a" href="{{ route('reports.statement', $this->pdfQuery()) }}" target="_blank">
                PDF Olarak İndir
            </x-filament::button>
            <x-filament::button tag="a" href="{{ route('reports.statement', $this->pdfQuery()) }}" target="_blank" color="gray">
                PDF Paylaş
            </x-filament::button>
        @endif
    </div>

    {{ $this->table }}
</x-filament-panels::page>
