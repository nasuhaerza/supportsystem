<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full system access including user management, roles, and audit logs.',
            ],
            [
                'name' => 'sdm',
                'display_name' => 'Staff SDM',
                'description' => 'Manages recruitment, candidates, criteria, and selection process.',
            ],
            [
                'name' => 'finance',
                'display_name' => 'Staff Finance',
                'description' => 'Reviews budget requirements in manpower request approvals.',
            ],
            [
                'name' => 'pimpinan',
                'display_name' => 'Pimpinan',
                'description' => 'Gives final approval decision on manpower requests.',
            ],
            [
                'name' => 'requester',
                'display_name' => 'Requester / Divisi',
                'description' => 'Creates and monitors manpower requests for their division.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
