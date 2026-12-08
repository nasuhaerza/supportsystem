<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            ['name' => 'Human Resources',       'code' => 'HR'],
            ['name' => 'Finance & Accounting',   'code' => 'FIN'],
            ['name' => 'Information Technology', 'code' => 'IT'],
            ['name' => 'Operations',             'code' => 'OPS'],
            ['name' => 'Academic Affairs',       'code' => 'ACAD'],
        ];

        foreach ($divisions as $division) {
            Division::firstOrCreate(['code' => $division['code']], array_merge($division, [
                'is_active' => true,
            ]));
        }
    }
}
