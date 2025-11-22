<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\RolesEnum;
use App\Enums\PermissionsEnum;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define guard name
        $guard = 'web';

        // Create roles
        $roles = [
            'user'   => Role::create(['name' => RolesEnum::User->value, 'guard_name' => $guard]),
            'worker' => Role::create(['name' => RolesEnum::Worker->value, 'guard_name' => $guard]),
            'admin'  => Role::create(['name' => RolesEnum::Admin->value, 'guard_name' => $guard]),
            'vendor' => Role::create(['name' => RolesEnum::Vendor->value, 'guard_name' => $guard]),
        ];

        // Create permissions
        $permissions = [
            'approve_workers' => Permission::create(['name' => PermissionsEnum::ApproveWorkers->value, 'guard_name' => $guard]),
            'sell_products'   => Permission::create(['name' => PermissionsEnum::SellProducts->value, 'guard_name' => $guard]),
            'buy_products'    => Permission::create(['name' => PermissionsEnum::BuyProducts->value, 'guard_name' => $guard]),
            'take_jobs'       => Permission::create(['name' => PermissionsEnum::TakeJobs->value, 'guard_name' => $guard]),
        ];

        // Assign permissions to roles
        $roles['user']->syncPermissions([$permissions['buy_products']]);
        $roles['worker']->syncPermissions([$permissions['take_jobs']]);
        $roles['vendor']->syncPermissions([$permissions['sell_products']]);
        $roles['admin']->syncPermissions(Permission::all());
    }
}
