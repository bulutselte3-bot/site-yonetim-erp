<?php

namespace Database\Factories;

use App\Enums\UnitType;
use App\Models\Block;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        return [
            'block_id' => Block::factory(),
            'door_no' => (string) fake()->numberBetween(1, 16),
            'unit_type' => UnitType::Apartment,
            'share_ratio' => 1.0,
            'status' => 'active',
        ];
    }

    public function shop(): static
    {
        return $this->state(fn () => [
            'unit_type' => UnitType::Shop,
            'door_no' => 'D1',
        ]);
    }
}
