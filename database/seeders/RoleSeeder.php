<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = [
            'admin',
            'subscriber', 
            'above_puc',
            'below_puc'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Remove the old 'student' role if it exists
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentRole->delete();
        }

        $this->command->info('Roles created successfully: ' . implode(', ', $roles));
        $this->command->info('Old student role removed if it existed.');
    }
}
