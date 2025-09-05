<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class CaseModel extends Model
{
    use HasFactory;

    protected $table = 'case';
    use SoftDeletes;
   
    public static function getRecord()
    {
        return self::select('case.*', 'users.name as created_by_name')
        ->join('users', 'users.id', '=', 'case.created_by')
            ->orderBy('case.id', 'desc')
            ->paginate(10);
    }

    public static function getSingle($id)
    {
        return self::find($id);
    }

    public function caseCategory()
    {
        return $this->belongsTo(CaseCategoryModel::class, 'case_category_id', 'id');
    }
    public function caseSubCategory()
    {
        return $this->belongsTo(CaseSubCategoryModel::class, 'case_sub_category_id', 'id');
    }

    public function category()
{
    return $this->belongsTo(CaseCategoryModel::class, 'case_category_id');
}

public function subcategory()
{
    return $this->belongsTo(CaseSubCategoryModel::class, 'case_sub_category_id');
}
public function requestedBy() {
    return $this->belongsTo(User::class, 'update_requested_by');
}

public function updateRequests()
{
    return $this->hasMany(CaseUpdateRequest::class, 'case_id');
}
public function createdBy()
{
    return $this->belongsTo(User::class, 'created_by');
}
public function DistrictCourtID()
{
    return $this->belongsTo(User::class, 'district_court_id');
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
