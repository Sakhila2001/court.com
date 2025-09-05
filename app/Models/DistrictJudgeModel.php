<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistrictJudgeModel extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'district_judge';

    // Specify the fillable fields for mass assignment
    protected $fillable = [
        'name', // Name of the district judge
        'judge_id',            // JSON-encoded field for selected judges
        'district_court_id',   // Court ID
        'status',              // Status field
    ];

    // Automatically cast JSON attributes
    protected $casts = [
        'judge_id' => 'array', // Automatically handle JSON to array conversion
    ];

    /**
     * Get paginated records of District Judges.
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public static function getPaginatedRecords($perPage = 10)
    {
        return self::orderBy('id', 'desc')->paginate($perPage);
    }

    /**
     * Get a single District Judge record by ID.
     *
     * @param int $id
     * @return self|null
     */
    public static function getSingle($id)
    {
        return self::find($id);
    }

    /**
     * Relationship: Judges (JSON or Pivot Table).
     */
    public function judges()
    {
        $judgeIds = json_decode($this->judge_id ?? '[]', true); // Decode or fallback to an empty array
        return JudgeModel::whereIn('id', $judgeIds)->get();
    }

    /**
     * Relationship: Court.
     */
    public function court()
    {
        return $this->belongsTo(User::class, 'district_court_id');
    }
    
}
