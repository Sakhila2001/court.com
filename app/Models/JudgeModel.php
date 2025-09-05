<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;


class JudgeModel extends Model
{
    use HasFactory;
    protected $table = 'judge'; // Table name
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'user_id',
    ];

    /**
     * Relationship: A case belongs to an accused.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get all records ordered by descending ID.
     */
    public static function getRecord()
    {
        return self::select('judge.*', 'users.name as created_by_name')
        ->join('users', 'users.id', '=', 'judge.created_by')
            ->orderBy('judge.id', 'desc')
            ->paginate(10);
    }

    public function getProfile()
    {
        if (!empty($this->profile_pic) && file_exists(storage_path('app/public/' . $this->profile_pic))) {
            return asset('storage/' . $this->profile_pic);
        } else {
            return asset('images/default-avatar.png');
        }
    }

    /**
     * Get a single record by ID.
     */
    public static function getSingle($id)
    {
        return self::find($id);
    }

    public function parent()
    {
        return $this->belongsTo(JudgeModel::class, 'parent_id');
    }

    // Child relationship: A judge can have many child district judges
    public function districtJudges()
    {
        return $this->belongsToMany(DistrictJudgeModel::class, 'district_judge', 'judge_id', 'district_judge_id')->withTimestamps();
    }
    public function createdBy()
{
    return $this->belongsTo(User::class, 'created_by');
}
public function requestedBy() {
    return $this->belongsTo(User::class, 'update_requested_by');
} 


public function updateRequests()
{
    return $this->hasMany(JudgeUpdateRequest::class, 'judge_id');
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
