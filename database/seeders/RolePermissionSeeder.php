<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'blocks.manage', 'units.manage', 'residents.manage',
            'charges.manage', 'payments.manage', 'expenses.manage',
            'reports.view', 'ledger.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $admin = Role::findOrCreate('Admin');
        $admin->givePermissionTo(Permission::all());

        Role::findOrCreate('Muhasebe')->givePermissionTo([
            'charges.manage', 'payments.manage', 'expenses.manage', 'ledger.view', 'reports.view',
        ]);

        Role::findOrCreate('Yönetici')->givePermissionTo([
            'blocks.manage', 'units.manage', 'residents.manage', 'charges.manage', 'reports.view',
        ]);

        Role::findOrCreate('Daire sakini')->givePermissionTo(['ledger.view', 'reports.view']);

        $user = User::query()->where('email', 'admin@siteyonetim.test')->first();
        $user?->assignRole('Admin');

        User::query()->updateOrCreate(
            ['email' => 'muhasebe@siteyonetim.test'],
            ['name' => 'Muhasebe Kullanıcı', 'password' => 'Muhasebe123!'],
        )->assignRole('Muhasebe');

        User::query()->updateOrCreate(
            ['email' => 'yonetici@siteyonetim.test'],
            ['name' => 'Site Yöneticisi', 'password' => 'Yonetici123!'],
        )->assignRole('Yönetici');

        User::query()->updateOrCreate(
            ['email' => 'sakin@siteyonetim.test'],
            ['name' => 'Daire Sakini', 'password' => 'Sakin123!'],
        )->assignRole('Daire sakini');
    }
}
