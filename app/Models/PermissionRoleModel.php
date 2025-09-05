<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionRoleModel extends Model
{
    use HasFactory;
    protected $table = 'permission_role';


    static public function InsertUpdateRecord($permission_ids, $role_id)
{
    // Delete existing permissions for the role
    PermissionRoleModel::where('role_id', '=', $role_id)->delete();

   
        foreach ($permission_ids as $permission_id) {
            $save = new PermissionRoleModel();
            $save->permission_id = $permission_id;
            $save->role_id = $role_id;
            $save->save();
        
    }
}

    static public function getRolePermission($role_id){
        return PermissionRoleModel::where('role_id','=', $role_id)->get();

    }
    public static function getPermission($slug, $role_id)
    {
        $permission = PermissionModel::where('slug', $slug)->first();
        if ($permission) {
            return PermissionRoleModel::where('permission_id', $permission->id)
                ->where('role_id', $role_id)
                ->exists();
        }
        return false;
    }
    
}