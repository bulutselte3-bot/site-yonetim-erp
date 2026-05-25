@php
    $summary = $summary ?? [];
    $units = $summary['units'] ?? collect();
    $balance = (float) ($summary['balance'] ?? 0);
    $isCredit = (bool) ($summary['is_credit'] ?? false);
@endphp

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam borç</p>
        <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">
            {{ number_format((float) ($summary['total_debt'] ?? 0), 2, ',', '.') }} ₺
        </p>
    </div>
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam ödeme</p>
        <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">
            {{ number_format((float) ($summary['total_payments'] ?? 0), 2, ',', '.') }} ₺
        </p>
    </div>
    <div @class([
        'rounded-xl border p-4 shadow-sm sm:col-span-2',
        'border-success-300 bg-success-50 dark:border-success-700 dark:bg-success-950/40' => $isCredit,
        'border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900' => ! $isCredit,
    ])>
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Bakiye</p>
        <p @class([
            'mt-1 text-2xl font-semibold',
            'text-success-700 dark:text-success-400' => $isCredit,
            'text-gray-950 dark:text-white' => ! $isCredit && abs($balance) >= 0.005,
        ])>
            {{ number_format(abs($balance), 2, ',', '.') }} ₺
            @if ($isCredit)
                <span class="text-base font-medium">(alacaklı)</span>
            @elseif (abs($balance) < 0.005)
                <span class="text-base font-medium text-gray-500">(kapalı)</span>
            @else
                <span class="text-base font-medium text-danger-600 dark:text-danger-400">(borçlu)</span>
            @endif
        </p>
        @if ($isCredit)
            <p class="mt-2 text-sm font-medium text-success-700 dark:text-success-400">
                Fazla ödeme (alacak) — sakin alacaklıdır.
            </p>
        @endif
    </div>
</div>

@if ($units->isNotEmpty())
    <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
        <span class="font-medium">Birim:</span>
        {{ $units->map(fn ($u) => $u->label())->join(', ') }}
    </p>
@else
    <p class="mt-4 text-sm text-warning-600 dark:text-warning-400">
        Bu sakine bağlı birincil malik birimi bulunamadı. Daire → Sakin ilişkisinde birincil malik (owner) tanımlayın.
    </p>
@endif

@if ($units->isNotEmpty())
    @php $firstUnit = $units->first(); @endphp
    <p class="mt-3">
        <a href="{{ \App\Filament\Pages\UnitLedgerPage::getUrl(['unit' => $firstUnit->id]) }}"
           target="_blank"
           class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
            Tam cari ekstre (PDF) → {{ $firstUnit->label() }}
        </a>
    </p>
@endif
