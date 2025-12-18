<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bill>
 */
class BillFactory extends Factory
{
    protected $model = Bill::class;

    /**
     * تعريف الحالة الافتراضية للفاتورة.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $billers = ['Electricity Co.', 'Water Services', 'Telecom Provider', 'Internet ISP', 'School Fees'];

        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory()->create()->id,
            'name' => $this->faker->randomElement($billers) . ' Bill',
            'reference_code' => $this->faker->unique()->bothify('REF-####??'),
            'amount' => $this->faker->randomFloat(2, 50.00, 1500.00),
            'is_paid' => $this->faker->boolean(10),
            'category' => $this->faker->randomElement(['Utility', 'Communication', 'Education', 'General']),
        ];
    }
}
