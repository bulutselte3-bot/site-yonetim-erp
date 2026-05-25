<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@siteyonetim.test'],
            [
                'name' => 'Site Yönetim Admin',
                'password' => 'Admin123!',
            ],
        );

        $this->call([
            RolePermissionSeeder::class,
            SiteErpSeeder::class,
        ]);
    }
}
