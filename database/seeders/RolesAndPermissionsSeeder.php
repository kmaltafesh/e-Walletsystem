<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======= 1) الموارد الخاصة بك =======
        $resources = [
            'users',
            'wallets',
            'payments',
            'topups',
            'bills',
            'audits',
            'transactions',
            'recharge_transactions',
            'recharge_points',
            'transfers',
            'roles',
            'permissions',
        ];

        // ======= 2) CRUD permissions لكل resource =======
        foreach ($resources as $res) {
            foreach (['view', 'create', 'update', 'delete'] as $action) {
                Permission::firstOrCreate([
                    'name' => "{$res}.{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // ======= 3) إنشاء الأدوار =======
        $admin    = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $agent    = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // ======= 4) صلاحيات الأدمن: كل شيء =======
        $admin->syncPermissions(Permission::all());

        // ======= 5) صلاحيات الوكيل Agent =======
        $agentPermissions = [
            'users.view',

            'wallets.view',
            'wallets.update',

            'payments.view',
            'payments.update',

            'topups.view',
            'topups.update',

            'bills.view',
            'bills.update',

            'audits.view',

            'transactions.view',
            'transactions.update',

            'recharge_transactions.view',
            'recharge_transactions.update',

            'recharge_points.view',
            'recharge_points.update',

            'transfers.view',
            'transfers.update',
        ];

        $agent->syncPermissions($agentPermissions);

        // ======= 6) صلاحيات العميل Customer =======
        $customerPermissions = [
        ];

        $customer->syncPermissions($customerPermissions);

        // ======= 7) إعطاء admin لأول مستخدم =======
        $user = User::first();
        if ($user && $user->roles()->count() === 0) {
            $user->assignRole('admin');
            $this->command?->info("✔ تم تعيين دور admin للمستخدم الأول: {$user->email}");
        }

        $this->command?->info("✔ تم إنشاء جميع الأدوار والصلاحيات بنجاح");
    }
}
