<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\RechargePoint;

class RechargePointFactory extends Factory
{
    protected $model = RechargePoint::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company . ' نقطة شحن',
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'location' => $this->faker->city,
            'balance' => $this->faker->randomFloat(2, 0, 1000),
        ];
    }
}
