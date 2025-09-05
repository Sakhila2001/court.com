<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class CaseSubCategoryModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    // The table associated with the model
    protected $table = 'case_subcategory';

    // The attributes that are mass assignable
    protected $fillable = ['name', 'status', 'case_category_id'];

    // The attributes that should be hidden for arrays
    protected $hidden = [];

    // Optionally, if you want to explicitly cast some attributes (like status)
    protected $casts = [
        'status' => 'boolean',
    ];

    public static function getRecord()
    {
        return self::select('case_subcategory.*', 'users.name as created_by_name')
        ->join('users', 'users.id', '=', 'case_subcategory.created_by')
            ->orderBy('case_subcategory.id', 'desc')
            ->paginate(10);
    }

    static public function getSingle($id)
    {
        return self::find($id);
    }


    public function caseCategory()
    {
        return $this->belongsTo(CaseCategoryModel::class, 'case_category_id', 'id');
    }
    public function category()
{
    return $this->belongsTo(CaseCategoryModel::class, 'case_category_id');
}
public function requestedBy() {
    return $this->belongsTo(User::class, 'update_requested_by');
}


public function updateRequests()
{
    return $this->hasMany(CaseSubCategoryUpdateRequest::class, 'case_subcategory_id');
}

public function createdBy()
{
    return $this->belongsTo(User::class, 'created_by');
}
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
