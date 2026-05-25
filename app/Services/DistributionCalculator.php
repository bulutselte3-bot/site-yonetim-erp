<?php

namespace App\Services;

use App\Enums\DistributionMethod;
use App\Models\Unit;
use Illuminate\Support\Collection;

class DistributionCalculator
{
    /**
     * @param  Collection<int, Unit>  $units
     * @return array<int, float>
     */
    public function distribute(float $total, Collection $units, DistributionMethod $method): array
    {
        if ($units->isEmpty()) {
            return [];
        }

        $weights = match ($method) {
            DistributionMethod::Equal => $units->mapWithKeys(fn (Unit $u) => [$u->id => 1.0]),
            DistributionMethod::ShareRatio => $units->mapWithKeys(fn (Unit $u) => [$u->id => (float) $u->share_ratio]),
            DistributionMethod::NetM2 => $units->mapWithKeys(fn (Unit $u) => [$u->id => (float) ($u->net_m2 ?: 1)]),
            DistributionMethod::Consumption => $units->mapWithKeys(fn (Unit $u) => [$u->id => 1.0]),
        };

        $sum = $weights->sum() ?: 1;
        $amounts = [];
        $allocated = 0.0;
        $ids = $weights->keys()->values();
        $lastId = $ids->last();

        foreach ($weights as $unitId => $weight) {
            if ($unitId === $lastId) {
                $amounts[$unitId] = round($total - $allocated, 2);
            } else {
                $share = round($total * ($weight / $sum), 2);
                $amounts[$unitId] = $share;
                $allocated += $share;
            }
        }

        return $amounts;
    }
}
