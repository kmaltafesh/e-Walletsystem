<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * تشغيل سيدي (seeder) التطبيق.
     */
    public function run(): void
    {
        // 1. إنشاء مستخدم تجريبي معروف (لتسجيل الدخول به)
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. إنشاء محفظة لهذا المستخدم برصيد جيد
        Wallet::factory()->create([
            'user_id' => $testUser->id,
            'balance' => 5000.00, // رصيد ثابت 5000 شيكل
        ]);

        // 3. إنشاء 10 فواتير عشوائية للمحفظة

        // 4. إنشاء 5 مستخدمين آخرين بمحافظ عشوائية
        User::factory(5)
            ->has(Wallet::factory()->count(1)) // كل مستخدم لديه محفظة واحدة
            ->create();
    }
}