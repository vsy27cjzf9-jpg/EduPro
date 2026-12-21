<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['name' => 'student'],
            ['description' => 'Standard learning access']
        );

        Role::updateOrCreate(
            ['name' => 'instructor'],
            ['description' => 'Course creation and management']
        );

        Role::updateOrCreate(
            ['name' => 'admin'],
            ['description' => 'Platform administration']
        );
    }
}