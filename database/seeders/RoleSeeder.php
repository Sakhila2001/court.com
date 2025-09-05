<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Supreme Court', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Directorate of Judgment Enforcement', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'High Court', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Temporary Bench', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'District Court', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User', 'is_delete' => 0, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('role')->insert($roles);
    }
    
}
