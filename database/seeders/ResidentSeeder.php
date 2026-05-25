<?php

namespace Database\Seeders;

use App\Enums\UnitType;
use App\Models\Block;
use App\Models\Resident;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        $blockA = Block::query()->where('code', 'A')->firstOrFail();
        $blockB = Block::query()->where('code', 'B')->firstOrFail();

        foreach (range(1, 16) as $door) {
            $unit = Unit::query()
                ->where('block_id', $blockA->id)
                ->where('door_no', (string) $door)
                ->where('unit_type', UnitType::Apartment)
                ->firstOrFail();

            if ($door === 3) {
                $resident = Resident::query()->create([
                    'first_name' => 'Recep',
                    'last_name' => 'Kılıç',
                    'email' => 'recep.kilic@orneksite.test',
                    'phone' => '5551000003',
                ]);
                $unit->update(['owner_name' => 'Recep Kılıç']);
            } else {
                $resident = Resident::query()->create([
                    'first_name' => 'Sakin',
                    'last_name' => 'A' . $door,
                    'email' => 'sakin.a' . $door . '@orneksite.test',
                    'phone' => '555' . str_pad((string) (1000 + $door), 7, '0', STR_PAD_LEFT),
                ]);
            }

            $this->attachPrimaryOwner($unit, $resident);
        }

        foreach (range(1, 16) as $door) {
            $unit = Unit::query()
                ->where('block_id', $blockB->id)
                ->where('door_no', (string) $door)
                ->where('unit_type', UnitType::Apartment)
                ->firstOrFail();

            $resident = Resident::query()->create([
                'first_name' => 'Sakin',
                'last_name' => 'B' . $door,
                'email' => 'sakin.b' . $door . '@orneksite.test',
                'phone' => '555' . str_pad((string) (2000 + $door), 7, '0', STR_PAD_LEFT),
            ]);

            $this->attachPrimaryOwner($unit, $resident);
        }

        $shop = Unit::query()
            ->where('block_id', $blockB->id)
            ->where('door_no', 'D1')
            ->where('unit_type', UnitType::Shop)
            ->firstOrFail();

        $shopOwner = Resident::query()->create([
            'first_name' => 'Sakin',
            'last_name' => 'B-Dükkan',
            'email' => 'sakin.b.dukkan@orneksite.test',
            'phone' => '5553000001',
        ]);

        $this->attachPrimaryOwner($shop, $shopOwner);

        $unitCount = Unit::query()->count();
        $residentCount = Resident::query()->count();

        if ($unitCount !== 33 || $residentCount !== 33) {
            throw new \RuntimeException(
                "ResidentSeeder: beklenen 33 birim ve 33 sakin; birim={$unitCount}, sakin={$residentCount}"
            );
        }

        $unitsWithoutOwner = Unit::query()
            ->whereDoesntHave('residents', fn ($q) => $q->where('unit_residents.role', 'owner')->where('unit_residents.is_primary', true))
            ->count();

        if ($unitsWithoutOwner > 0) {
            throw new \RuntimeException(
                "ResidentSeeder: {$unitsWithoutOwner} birimde birincil malik yok"
            );
        }
    }

    private function attachPrimaryOwner(Unit $unit, Resident $resident): void
    {
        $unit->residents()->attach($resident->id, [
            'role' => 'owner',
            'is_primary' => true,
            'started_at' => now()->subYear()->toDateString(),
        ]);
    }
}
