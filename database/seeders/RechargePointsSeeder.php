<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RechargePoint;

class RechargePointsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // مثال على إنشاء 5 نقاط شحن تجريبية
        RechargePoint::create([
            'name' => 'Agent 1',
            'code' => 'AG001',
            'location' => 'Riyadh',
            'balance' => 1000,
        ]);

        RechargePoint::create([
            'name' => 'Agent 2',
            'code' => 'AG002',
            'location' => 'Jeddah',
            'balance' => 500,
        ]);

        RechargePoint::create([
            'name' => 'Agent 3',
            'code' => 'AG003',
            'location' => 'Dammam',
            'balance' => 200,
        ]);

        RechargePoint::create([
            'name' => 'Agent 4',
            'code' => 'AG004',
            'location' => 'Mecca',
            'balance' => 800,
        ]);

        RechargePoint::create([
            'name' => 'Agent 5',
            'code' => 'AG005',
            'location' => 'Medina',
            'balance' => 1200,
        ]);
    }
}
