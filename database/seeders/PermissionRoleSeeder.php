<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermissionModel;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all permission IDs
        $allPermissionIds = PermissionModel::pluck('id')->toArray();

        // Role 2: Assign all permissions (IDs 1 to 69)
        $role2Data = [];
        foreach ($allPermissionIds as $permissionId) {
            $role2Data[] = [
                'role_id' => 2,
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Role 1: Assign view-only permissions and full access to groupby 0, 1, 2, 15
        $viewPermissionIds = PermissionModel::where('name', 'View')
            ->orWhere('slug', 'like', 'View %')
            ->pluck('id')
            ->toArray();

        $fullAccessGroupBy = [0, 1, 2, 15]; // Dashboard, User, Role, Setting
        $fullAccessPermissionIds = PermissionModel::whereIn('groupby', $fullAccessGroupBy)
            ->pluck('id')
            ->toArray();

        // Combine view permissions and full access permissions for Role 1
        $role1PermissionIds = array_unique(array_merge($viewPermissionIds, $fullAccessPermissionIds));

        $role1Data = [];
        foreach ($role1PermissionIds as $permissionId) {
            $role1Data[] = [
                'role_id' => 1,
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert data into permission_role table
        DB::table('permission_role')->insert(array_merge($role2Data, $role1Data));
    }
}