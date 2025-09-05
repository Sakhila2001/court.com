<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('case_category')->insert([
            [
                'name' => 'Civil',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Criminal',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Family',
                'status' => 1, // Inactive
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Labor',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tax',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Corporate',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Environmental',
                'status' => 1, // Inactive
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Human Rights',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Banking and Finance',
                'status' => 1, // Inactive
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Intellectual Property',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Consumer Protection',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Immigration',
                'status' => 1, // Inactive
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Election Disputes',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cybercrime',
                'status' => 0, // Active
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Transport and Maritime',
                'status' => 1, // Inactive
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
