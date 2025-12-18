<?php

namespace Database\Factories;

use App\Models\Wallet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wallet>
 */
class WalletFactory extends Factory
{
    protected $model = Wallet::class;

    /**
     * تعريف الحالة الافتراضية للمحفظة.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // يربط المحفظة بمستخدم جديد بشكل افتراضي إذا لم يتم تحديد user_id
            'user_id' => User::factory(),
            'uuid' => User::factory(),

            // رصيد ابتدائي عشوائي بين 500 و 5000 (بحد أدنى 100 لضمان إمكانية الدفع)
            'balance' => $this->faker->randomFloat(2, 100.00, 5000.00),
        ];
    }
}
