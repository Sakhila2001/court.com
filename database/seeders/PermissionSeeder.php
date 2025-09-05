<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermissionModel;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            ['id' => 1, 'name' => 'Dashboard', 'slug' => 'Dashboard', 'groupby' => 0, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 2, 'name' => 'User', 'slug' => 'User', 'groupby' => 1, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 3, 'name' => 'Create', 'slug' => 'Add User', 'groupby' => 1, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 4, 'name' => 'Update', 'slug' => 'Edit User', 'groupby' => 1, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 5, 'name' => 'Delete', 'slug' => 'Delete User', 'groupby' => 1, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 6, 'name' => 'View', 'slug' => 'View User', 'groupby' => 1, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 7, 'name' => 'Role', 'slug' => 'Role', 'groupby' => 2, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 8, 'name' => 'Create', 'slug' => 'Add Role', 'groupby' => 2, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 9, 'name' => 'Update', 'slug' => 'Edit Role', 'groupby' => 2, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 10, 'name' => 'Delete', 'slug' => 'Delete Role', 'groupby' => 2, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 11, 'name' => 'View', 'slug' => 'View Role', 'groupby' => 2, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 12, 'name' => 'High Court', 'slug' => 'High Court', 'groupby' => 3, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 13, 'name' => 'Create', 'slug' => 'Add High Court', 'groupby' => 3, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 14, 'name' => 'Update', 'slug' => 'Edit High Court', 'groupby' => 3, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 15, 'name' => 'Delete', 'slug' => 'Delete High Court', 'groupby' => 3, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 16, 'name' => 'View', 'slug' => 'View High Court', 'groupby' => 3, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 17, 'name' => 'Temporary Bench', 'slug' => 'Temporary Bench', 'groupby' => 4, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 18, 'name' => 'Create', 'slug' => 'Add Temporary Bench', 'groupby' => 4, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 19, 'name' => 'Update', 'slug' => 'Edit Temporary Bench', 'groupby' => 4, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 20, 'name' => 'Delete', 'slug' => 'Delete Temporary Bench', 'groupby' => 4, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 21, 'name' => 'View', 'slug' => 'View Temporary Bench', 'groupby' => 4, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 22, 'name' => 'District Court', 'slug' => 'District Court', 'groupby' => 5, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 23, 'name' => 'Create', 'slug' => 'Add District Court', 'groupby' => 5, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 24, 'name' => 'Update', 'slug' => 'Edit District Court', 'groupby' => 5, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 25, 'name' => 'Delete', 'slug' => 'Delete District Court', 'groupby' => 5, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 26, 'name' => 'View', 'slug' => 'View District Court', 'groupby' => 5, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 27, 'name' => 'Judge', 'slug' => 'Judge', 'groupby' => 6, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 28, 'name' => 'Create', 'slug' => 'Add Judge', 'groupby' => 6, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 29, 'name' => 'Update', 'slug' => 'Edit Judge', 'groupby' => 6, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 30, 'name' => 'Delete', 'slug' => 'Delete Judge', 'groupby' => 6, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 31, 'name' => 'View', 'slug' => 'View Judge', 'groupby' => 6, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 32, 'name' => 'District Judge', 'slug' => 'District Judge', 'groupby' => 7, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 33, 'name' => 'Create', 'slug' => 'Add District Judge', 'groupby' => 7, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 34, 'name' => 'Update', 'slug' => 'Edit District Judge', 'groupby' => 7, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 35, 'name' => 'Delete', 'slug' => 'Delete District Judge', 'groupby' => 7, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 36, 'name' => 'View', 'slug' => 'View District Judge', 'groupby' => 7, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 37, 'name' => 'Case Category', 'slug' => 'Case Category', 'groupby' => 8, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 38, 'name' => 'Create', 'slug' => 'Add Case Category', 'groupby' => 8, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 39, 'name' => 'Update', 'slug' => 'Edit Case Category', 'groupby' => 8, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 40, 'name' => 'Delete', 'slug' => 'Delete Case Category', 'groupby' => 8, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 41, 'name' => 'View', 'slug' => 'View Case Category', 'groupby' => 8, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 42, 'name' => 'Case Sub Category', 'slug' => 'Case Sub Category', 'groupby' => 9, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 43, 'name' => 'Create', 'slug' => 'Add Case Sub Category', 'groupby' => 9, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 44, 'name' => 'Update', 'slug' => 'Edit Case Sub Category', 'groupby' => 9, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 45, 'name' => 'Delete', 'slug' => 'Delete Case Sub Category', 'groupby' => 9, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 46, 'name' => 'View', 'slug' => 'View Case Sub Category', 'groupby' => 9, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 47, 'name' => 'Case', 'slug' => 'Case', 'groupby' => 10, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 48, 'name' => 'Create', 'slug' => 'Add Case', 'groupby' => 10, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 49, 'name' => 'Update', 'slug' => 'Edit Case', 'groupby' => 10, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 50, 'name' => 'Delete', 'slug' => 'Delete Case', 'groupby' => 10, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 51, 'name' => 'View', 'slug' => 'View Case', 'groupby' => 10, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 52, 'name' => 'Accused', 'slug' => 'Accused', 'groupby' => 11, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 53, 'name' => 'Create', 'slug' => 'Add Accused', 'groupby' => 11, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 54, 'name' => 'Update', 'slug' => 'Edit Accused', 'groupby' => 11, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 55, 'name' => 'Delete', 'slug' => 'Delete Accused', 'groupby' => 11, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 56, 'name' => 'View', 'slug' => 'View Accused', 'groupby' => 11, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 57, 'name' => 'Judgement', 'slug' => 'Judgement', 'groupby' => 12, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 58, 'name' => 'Create', 'slug' => 'Add Judgement', 'groupby' => 12, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 59, 'name' => 'Update', 'slug' => 'Edit Judgement', 'groupby' => 12, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 60, 'name' => 'View', 'slug' => 'View Judgement', 'groupby' => 12, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 61, 'name' => 'Accused Slide', 'slug' => 'Accused Slide', 'groupby' => 13, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 62, 'name' => 'Create', 'slug' => 'Add Accused Slide', 'groupby' => 13, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 63, 'name' => 'Update', 'slug' => 'Edit Accused Slide', 'groupby' => 13, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 64, 'name' => 'View', 'slug' => 'View Accused Slide', 'groupby' => 13, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 65, 'name' => 'Setting', 'slug' => 'Setting', 'groupby' => 15, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 66, 'name' => 'Case Slide', 'slug' => 'Case Slide', 'groupby' => 14, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 67, 'name' => 'Create', 'slug' => 'Add Case Slide', 'groupby' => 14, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 68, 'name' => 'Update', 'slug' => 'Edit Case Slide', 'groupby' => 14, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
            ['id' => 69, 'name' => 'View', 'slug' => 'View Case Slide', 'groupby' => 14, 'created_at' => '2025-01-24 12:52:08', 'updated_at' => '2025-01-24 12:52:08'],
        ];

        foreach ($permissions as $permission) {
            PermissionModel::updateOrCreate(
                ['id' => $permission['id']],
                [
                    'name' => $permission['name'],
                    'slug' => $permission['slug'],
                    'groupby' => $permission['groupby'],
                    'created_at' => $permission['created_at'],
                    'updated_at' => $permission['updated_at'],
                ]
            );
        }
    }
}