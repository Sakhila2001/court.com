<?php

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;

// class UserSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         DB::table('users')->insert([
//             [
//             'name' => 'supreme court',
//             'email' => 'supreme@gmail.com',
//             'password' => '$2y$12$4kusfvBvciFjUILaCv/sW.4YhC70tlkhCNPKxjT6T8Z4dciAb.ySa',
//             'role_id'=>1,
//             'created_by'=>'1',
//             'created_at' => now(),
//             'updated_at' => now(),
//         ],
//         [
//            'name' => 'Directorate of Judgment Enforcement',
//             'email' => 'directorate@gmail.com',
//             'password' => '$2y$12$4kusfvBvciFjUILaCv/sW.4YhC70tlkhCNPKxjT6T8Z4dciAb.ySa',
//             'role_id'=>2,
//             'created_by'=>'1',
//             'created_at' => now(),
//             'updated_at' => now(),
//         ],
//     ]);
//     }
// }





namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            // Supreme Court (Role ID: 1)
            [
                'name' => 'Ramesh Bahadur Thapa',
                'email' => 'ramesh.thapa@supremecourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sita Devi Sharma',
                'email' => 'sita.sharma@supremecourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Directorate of Judgment Enforcement (Role ID: 2)
            [
                'name' => 'Hari Prasad Adhikari',
                'email' => 'hari.adhikari@judgment.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gita Kumari Gurung',
                'email' => 'gita.gurung@judgment.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // High Court (Role ID: 3)
            [
                'name' => 'Bikram Singh Karki',
                'email' => 'bikram.karki@highcourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laxmi Shrestha',
                'email' => 'laxmi.shrestha@highcourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Temporary Bench (Role ID: 4)
            [
                'name' => 'Narayan Prasad Bhattarai',
                'email' => 'narayan.bhattarai@tempbench.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 4,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Radhika Tamang',
                'email' => 'radhika.tamang@tempbench.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 4,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // District Court (Role ID: 5)
            [
                'name' => 'Krishna Bahadur Magar',
                'email' => 'krishna.magar@districtcourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 5,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Anita Rai',
                'email' => 'anita.rai@districtcourt.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 5,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // User (Role ID: 6)
            [
                'name' => 'Suresh Pokharel',
                'email' => 'suresh.pokharel@courts.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 6,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manisha Lama',
                'email' => 'manisha.lama@courts.gov.np',
                'password' => Hash::make('password123'),
                'role_id' => 6,
                'created_by' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }
}