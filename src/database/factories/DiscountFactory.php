<?php

namespace Adeela\UserDiscounts\Database\Factories;

use Adeela\UserDiscounts\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiscountFactory extends Factory
{
    protected $model = Discount::class;

    public function definition()
    {
        return [
            'code'       => $this->faker->word,
            'name'       => $this->faker->word,
            'type'       => $this->faker->randomElement(['percentage', 'fixed']),
            'value'      => $this->faker->numberBetween(5, 50),
            'active'     => $this->faker->boolean,
            'starts_at'  => now()->subDays(rand(1, 10)),
            'ends_at'    => now()->addDays(rand(1, 30)),
        ];
    }
}
