<?php

namespace Database\Seeders;

use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Seeder;

class DefaultRolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Sub Admin', 'slug' => 'sub-admin'],
            ['name' => 'Donor', 'slug' => 'donor'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
