<?php

namespace Database\Seeders;

use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DefaultRolesSeeder::class,
            RoleMenuSeeder::class,
        ]);

        $adminUser = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
                'suspended_at' => null,
                'suspension_reason' => null,
            ]
        );

        $subAdminUser = User::query()->updateOrCreate(
            ['email' => 'subadmin@example.com'],
            [
                'name' => 'Sub Admin User',
                'password' => bcrypt('password123'),
                'suspended_at' => null,
                'suspension_reason' => null,
            ]
        );

        $donorUser = User::query()->updateOrCreate(
            ['email' => 'donor@example.com'],
            [
                'name' => 'Donor User',
                'password' => bcrypt('password123'),
                'suspended_at' => null,
                'suspension_reason' => null,
            ]
        );

        $adminRole = Role::query()->where('slug', 'admin')->first();
        $subAdminRole = Role::query()->where('slug', 'sub-admin')->first();
        $donorRole = Role::query()->where('slug', 'donor')->first();

        if ($adminRole) {
            $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);
        }

        if ($subAdminRole) {
            $subAdminUser->roles()->syncWithoutDetaching([$subAdminRole->id]);
        }

        if ($donorRole) {
            $donorUser->roles()->syncWithoutDetaching([$donorRole->id]);
        }
    }
}
