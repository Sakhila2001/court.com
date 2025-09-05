<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;



class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $categories = [];
        
        // Generate 10 random categories
        for ($i = 0; $i < 20; $i++) {
            $categories[] = [
                'name' => $faker->word, // Random word
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert the generated categories into the database
        DB::table('category')->insert($categories);
    }
}
