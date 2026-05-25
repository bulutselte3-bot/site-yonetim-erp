<?php

namespace Database\Factories;

use App\Models\Block;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Block>
 */
class BlockFactory extends Factory
{
    protected $model = Block::class;

    public function definition(): array
    {
        $code = fake()->unique()->regexify('[A-Z]');

        return [
            'code' => $code,
            'name' => $code . ' Blok',
            'sort_order' => 1,
        ];
    }
}
