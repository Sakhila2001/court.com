<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleModel extends Model
{
    use HasFactory;
    
    protected $table = "role"; // Ensure this is your table name

    // To get roles that are not marked as deleted
    public static function getRecord()
    {
        return self::where('is_delete', 0)->paginate(10); // Ensure pagination is included here as well
    }

    // Get a single role by ID
    public static function getSingle($id)
    {
        return self::where('id', $id)->first();
    }
}
