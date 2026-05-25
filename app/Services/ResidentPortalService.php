<?php

namespace App\Services;

use App\Models\Resident;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ResidentPortalService
{
    public function isPortalUser(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $user->hasRole('Daire sakini')
            && ! $user->hasAnyRole(['Admin', 'Muhasebe', 'Yönetici'])
            && $user->resident_id !== null;
    }

    public function resident(?User $user): ?Resident
    {
        if (! $user?->resident_id) {
            return null;
        }

        return $user->resident ?? Resident::query()->find($user->resident_id);
    }

    /** @return Collection<int, Unit> */
    public function allowedUnits(?User $user): Collection
    {
        $resident = $this->resident($user);

        if (! $resident) {
            return collect();
        }

        return app(ResidentFinancialService::class)->primaryUnits($resident);
    }

    /** @return list<int> */
    public function allowedUnitIds(?User $user): array
    {
        return $this->allowedUnits($user)->pluck('id')->all();
    }

    public function canAccessUnit(?User $user, int $unitId): bool
    {
        if (! $this->isPortalUser($user)) {
            return true;
        }

        return in_array($unitId, $this->allowedUnitIds($user), true);
    }

    public function scopeUnitsQuery(Builder $query, ?User $user): Builder
    {
        if (! $this->isPortalUser($user)) {
            return $query;
        }

        $ids = $this->allowedUnitIds($user);

        return $ids === [] ? $query->whereRaw('0 = 1') : $query->whereIn('id', $ids);
    }

    public function assertCanAccessUnit(?User $user, int $unitId): void
    {
        if (! $this->canAccessUnit($user, $unitId)) {
            abort(403, 'Bu daire ekstresine erişim yetkiniz yok.');
        }
    }
}
