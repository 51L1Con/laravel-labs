<?php

namespace Database\Seeders;

use App\Models\Part;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'parts.create',
            'parts.edit',
            'parts.delete',
            'tracker.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $adminRole->syncPermissions($permissions);
        $managerRole->syncPermissions(['parts.create', 'parts.edit', 'parts.delete']);
        $customerRole->syncPermissions([]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@autoparts.ua'],
            ['name' => 'Адміністратор', 'password' => bcrypt('password123')]
        );
        $admin->syncRoles(['admin']);

        $manager = User::firstOrCreate(
            ['email' => 'manager@autoparts.ua'],
            ['name' => 'Менеджер каталогу', 'password' => bcrypt('password123')]
        );
        $manager->syncRoles(['manager']);

        $customer = User::firstOrCreate(
            ['email' => 'customer@autoparts.ua'],
            ['name' => 'Покупець', 'password' => bcrypt('password123')]
        );
        $customer->syncRoles(['customer']);

        $parts = Part::orderBy('id')->get();
        foreach ($parts as $index => $part) {
            if ($part->user_id === null) {
                $part->update([
                    'user_id' => $index % 2 === 0 ? $admin->id : $manager->id,
                ]);
            }
        }
    }
}
