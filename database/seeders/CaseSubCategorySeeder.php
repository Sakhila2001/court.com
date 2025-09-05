<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CaseSubCategorySeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create(); // Create an instance of Faker

        // Insert 20 records into the case_sub_categories table
        foreach (range(1, 20) as $index) {
            DB::table('case_subcategory')->insert([
                'name' => $faker->word, // Random name for sub-category
                'status' => $faker->randomElement([0, 1]), // Random status (0 or 1)
                'case_category_id' => $faker->randomElement([1, 2, 3, 4, 5, 6]), // Random case category ID (1-6)
            ]);
        }
    }
}
