<?php

namespace App\Services;

use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Models\ChargeRun;
use App\Models\HeatingPeriod;
use App\Models\HeatingUnitReading;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HeatingChargeService
{
    public function __construct(
        protected AccountRepository $accounts,
    ) {}

    public function ensureReadingsForPeriod(HeatingPeriod $period): void
    {
        $units = Unit::query()
            ->where('status', 'active')
            ->orderedForHeating()
            ->get();

        foreach ($units as $unit) {
            HeatingUnitReading::query()->firstOrCreate(
                ['heating_period_id' => $period->id, 'unit_id' => $unit->id],
                ['previous_index' => 0, 'current_index' => 0, 'consumption' => 0, 'share_amount' => 0],
            );
        }
    }

    public function syncConsumption(HeatingUnitReading $reading, ?float $directConsumption = null): HeatingUnitReading
    {
        if ($directConsumption !== null) {
            $consumption = max(0, $directConsumption);
        } else {
            $consumption = max(0, (float) $reading->current_index - (float) $reading->previous_index);
        }

        $reading->update(['consumption' => $consumption]);

        return $reading->fresh();
    }

    /**
     * @param  array<int, array{previous_index?: float|null, current_index?: float|null, consumption_amount?: float|null}>  $rows  unit_id => values
     */
    public function bulkUpdateReadings(HeatingPeriod $period, array $rows): HeatingPeriod
    {
        DB::transaction(function () use ($period, $rows) {
            foreach ($rows as $unitId => $values) {
                $reading = HeatingUnitReading::query()
                    ->where('heating_period_id', $period->id)
                    ->where('unit_id', $unitId)
                    ->first();

                if (! $reading) {
                    continue;
                }

                $updates = [];
                if (array_key_exists('previous_index', $values) && $values['previous_index'] !== null && $values['previous_index'] !== '') {
                    $updates['previous_index'] = (float) $values['previous_index'];
                }
                if (array_key_exists('current_index', $values) && $values['current_index'] !== null && $values['current_index'] !== '') {
                    $updates['current_index'] = (float) $values['current_index'];
                }

                if ($updates !== []) {
                    $reading->update($updates);
                    $reading = $reading->fresh();
                }

                $direct = $values['consumption_amount'] ?? null;
                if ($direct !== null && $direct !== '') {
                    $this->syncConsumption($reading, (float) $direct);
                } else {
                    $this->syncConsumption($reading);
                }
            }

            $this->calculateShares($period->fresh('readings'));
        });

        return $period->fresh('readings.unit.block');
    }

    public function calculateShares(HeatingPeriod $period): HeatingPeriod
    {
        $period = $period->fresh('readings.unit.block');
        $readings = $this->orderedReadings($period);
        $consumptions = $readings->mapWithKeys(fn (HeatingUnitReading $r) => [
            $r->unit_id => (float) $r->consumption,
        ]);

        $totalConsumption = $consumptions->sum() ?: 1;
        $allocated = 0.0;
        $orderedIds = $consumptions->keys()->values();
        $lastId = $orderedIds->last();
        $amounts = [];

        foreach ($orderedIds as $unitId) {
            $consumption = $consumptions[$unitId];
            if ($unitId === $lastId) {
                $amounts[$unitId] = round((float) $period->total_cost - $allocated, 2);
            } else {
                $share = round((float) $period->total_cost * ($consumption / $totalConsumption), 2);
                $amounts[$unitId] = $share;
                $allocated += $share;
            }
        }

        foreach ($readings as $reading) {
            $reading->update([
                'share_amount' => $amounts[$reading->unit_id] ?? 0,
            ]);
        }

        return $period->fresh('readings');
    }

    public function createChargeRunFromPeriod(HeatingPeriod $period, int $userId): ChargeRun
    {
        $period = $period->fresh('readings.unit.block');
        $this->calculateShares($period);

        $readings = $this->orderedReadings($period);
        $totalConsumption = $readings->sum(fn (HeatingUnitReading $r) => (float) $r->consumption);
        if ($totalConsumption <= 0) {
            throw ValidationException::withMessages([
                'readings' => 'Tüketim girilmemiş. En az bir birim için doğalgaz tüketimi veya endeks farkı girilmelidir.',
            ]);
        }

        return DB::transaction(function () use ($period, $readings, $userId) {
            $run = ChargeRun::query()->create([
                'type' => ChargeRunType::Heating,
                'period_year' => $period->year,
                'period_month' => $period->month_to,
                'title' => $period->label . ' Isınma',
                'run_date' => now()->toDateString(),
                'due_date' => now()->addDays(20)->toDateString(),
                'status' => ChargeRunStatus::Draft,
                'heating_period_id' => $period->id,
            ]);

            $total = 0.0;
            foreach ($readings as $reading) {
                $unit = $reading->unit;
                $account = $this->accounts->findOrCreateUnitAccount($unit);
                $line = $run->lines()->create([
                    'unit_id' => $unit->id,
                    'account_id' => $account->id,
                    'description' => $run->title . ' - ' . $unit->label() . ' (' . $reading->consumption . ' birim)',
                    'amount' => $reading->share_amount,
                ]);
                $total += (float) $line->amount;
            }

            $run->update(['total_amount' => $total]);
            $period->update(['status' => 'charged']);

            return $run->fresh('lines');
        });
    }

    /**
     * @return \Illuminate\Support\Collection<int, HeatingUnitReading>
     */
    protected function orderedReadings(HeatingPeriod $period): \Illuminate\Support\Collection
    {
        return $period->readings
            ->load('unit.block')
            ->sortBy(fn (HeatingUnitReading $r) => sprintf(
                '%02d-%d-%04d',
                $r->unit->block?->sort_order ?? 99,
                ($r->unit->unit_type ?? \App\Enums\UnitType::Apartment) === \App\Enums\UnitType::Shop ? 1 : 0,
                ($r->unit->unit_type ?? \App\Enums\UnitType::Apartment) === \App\Enums\UnitType::Shop
                    ? 999
                    : (int) $r->unit->door_no,
            ))
            ->values();
    }
}
