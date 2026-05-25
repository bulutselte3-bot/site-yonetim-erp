<?php

namespace Database\Seeders;

use App\Enums\UnitType;
use App\Models\Block;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = app(AccountRepository::class);

        $blockA = Block::query()->where('code', 'A')->firstOrFail();
        $blockB = Block::query()->where('code', 'B')->firstOrFail();

        foreach (range(1, 16) as $door) {
            $unit = Unit::query()->create([
                'block_id' => $blockA->id,
                'door_no' => (string) $door,
                'unit_type' => UnitType::Apartment,
                'share_ratio' => 1.0,
                'status' => 'active',
            ]);
            $accounts->findOrCreateUnitAccount($unit);
        }

        foreach (range(1, 16) as $door) {
            $unit = Unit::query()->create([
                'block_id' => $blockB->id,
                'door_no' => (string) $door,
                'unit_type' => UnitType::Apartment,
                'share_ratio' => 1.0,
                'status' => 'active',
            ]);
            $accounts->findOrCreateUnitAccount($unit);
        }

        $shop = Unit::query()->create([
            'block_id' => $blockB->id,
            'door_no' => 'D1',
            'unit_type' => UnitType::Shop,
            'share_ratio' => 0.8,
            'status' => 'active',
        ]);
        $accounts->findOrCreateUnitAccount($shop);

        if (Unit::query()->count() !== 33) {
            throw new \RuntimeException(
                'UnitSeeder: beklenen 33 birim oluşturulamadı, bulunan: ' . Unit::query()->count()
            );
        }
    }
}
