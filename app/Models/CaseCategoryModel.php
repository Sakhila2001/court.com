<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;


class CaseCategoryModel extends Model
{
    use HasFactory;
    use SoftDeletes;


    // The table associated with the model
    protected $table = 'case_category';

    // The attributes that are mass assignable
    protected $fillable = ['name', 'status', 'created_by'];

    // The attributes that should be hidden for arrays
    protected $hidden = [];

    // Optionally, if you want to explicitly cast some attributes (like status)
    protected $casts = [
        'status' => 'boolean',
    ];

    public static function getRecord()
    {
        return self::select('case_category.*', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'case_category.created_by')
            ->orderBy('case_category.id', 'desc')
            ->paginate(10);
    }

    static public function getSingle($id)
    {
        return self::find($id);
    }
    public function subcategories()
    {
        return $this->hasMany(CaseSubCategoryModel::class, 'case_category_id');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'update_requested_by');
}
public function requestedBy() {
    return $this->belongsTo(User::class, 'update_requested_by');
}


protected $dates = ['update_requested_at'];  // Add any other date fields if necessary
 
public function updateRequests()
{
    return $this->hasMany(CaseCategoryUpdateRequest::class, 'case_category_id');
}

public function createdBy()
{
    return $this->belongsTo(User::class, 'created_by');
}
// In CaseCategoryModel
public function deletedBy()
{
    return $this->belongsTo(User::class, 'deleted_by');
}
public $timestamps = true;  // By default it's true

public function deleteWithoutUpdatingTimestamps()
{
    // Disable timestamps temporarily
    $this->timestamps = false;
    $this->deleted_by = Auth::id();  // Set who deleted the record
    $this->save();  // Save without updating `updated_at`
    $this->delete();  // Perform the soft delete
    $this->timestamps = true;  // Restore normal timestamp behavior
}


}
