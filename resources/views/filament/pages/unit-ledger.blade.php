<x-filament-panels::page>
    <form wire:submit.prevent="mount" class="mb-6">
        {{ $this->form }}
    </form>

    <div class="mb-4 flex gap-2">
        @if($unitId)
            <x-filament::button tag="a" href="{{ route('reports.statement', ['unit' => $unitId, 'from' => $fromDate, 'to' => $toDate]) }}" target="_blank" color="gray">
                PDF Ekstre
            </x-filament::button>
        @endif
    </div>

    {{ $this->table }}
</x-filament-panels::page>
