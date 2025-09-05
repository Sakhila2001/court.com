<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;


class AccusedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();  // Create an instance of Faker

        // Insert 20 records
        foreach (range(1, 20) as $index) {
            DB::table('accuse')->insert([
                'name' => $faker->firstName,
                'mname' => $faker->lastName,
                'lname' => $faker->lastName,
                'date_of_birth' => $faker->date(),
                'date_of_birth_in_bs' => null,
                'age' => $faker->numberBetween(18, 60),
                'gender' => $faker->randomElement([0, 1, 2]),
                'email' => $faker->safeEmail,
                'phone' => $faker->phoneNumber,
                'marital_status' => $faker->randomElement([0, 1, 2, 3, 4]),
                'occupation' => $faker->jobTitle,
                'nin' => $faker->randomNumber(9),
                'citizenship_number' => $faker->unique()->numerify('CIT######'),
                'date_of_citizenship_issue' => $faker->date(),
                'place_of_citizenship_issue' => $faker->city,
                'passport_number' => $faker->unique()->numerify('P#######'),
                'license_number' => $faker->unique()->numerify('L#######'),
                'citizenship_number_frontpic' => null,
                'profile_pic' => null,
                'citizenship_number_backpic' => null,
                'nin_pic' => null,
                'father_name' => $faker->firstName,
                'father_mname' => $faker->lastName,
                'father_lname' => $faker->lastName,
                'father_citizenship_number' => $faker->unique()->numerify('CIT######'),
                'father_nin' => $faker->randomNumber(9),
                'mother_name' => $faker->firstName,
                'mother_mname' => $faker->lastName,
                'mother_lname' => $faker->lastName,
                'mother_citizenship_number' => $faker->unique()->numerify('CIT######'),
                'mother_nin' => $faker->randomNumber(9),
                'spouse_name' => $faker->firstName,
                'spouse_citizenship_number' => $faker->unique()->numerify('CIT######'),
                'spouse_nin' => $faker->randomNumber(9),
                'accused_permanent_phone' => $faker->phoneNumber,
                'accused_permanent_email' => $faker->safeEmail,
                'accused_permanent_house_no' => $faker->buildingNumber,
                'accused_permanent_street' => $faker->streetName,
                'accused_permanent_ward' => $faker->numberBetween(1, 100),
                'accused_permanent_province' => $faker->state,
                'accused_permanent_district' => $faker->city,
                'accused_permanent_municipality' => $faker->city,
                'accused_temporary_phone' => $faker->phoneNumber,
                'accused_temporary_email' => $faker->safeEmail,
                'accused_temporary_house_no' => $faker->buildingNumber,
                'accused_temporary_street' => $faker->streetName,
                'accused_temporary_ward' => $faker->numberBetween(1, 100),
                'accused_temporary_province' => $faker->state,
                'accused_temporary_district' => $faker->city,
                'accused_temporary_municipality' => $faker->city,
                'case_category_id' => $faker->randomDigitNotNull,
                'case_sub_category_id' => $faker->randomDigitNotNull,
                'status' => $faker->randomElement([0, 1, 2, 3]),
            ]);
        }
    }
}
