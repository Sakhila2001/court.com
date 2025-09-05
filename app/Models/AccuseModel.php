<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;


class AccuseModel extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'accuse';
    use SoftDeletes;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name', 'mname', 'lname', 'date_of_birth', 'date_of_birth_in_bs', 
        'age', 'gender', 'email', 'phone', 'marital_status', 'occupation', 
        'nin', 'citizenship_number', 'date_of_citizenship_issue', 
        'place_of_citizenship_issue', 'passport_number', 'license_number', 
        'citizenship_number_frontpic', 'profile_pic', 'citizenship_number_backpic', 
        'nin_pic', 'father_name', 'father_mname', 'father_lname', 
        'father_citizenship_number', 'father_nin', 'mother_name', 
        'mother_mname', 'mother_lname', 'mother_citizenship_number', 
        'mother_nin', 'spouse_name', 'spouse_citizenship_number', 
        'spouse_nin', 'accused_permanent_phone', 'accused_permanent_email', 
        'accused_permanent_landmark', 'accused_permanent_street', 
        'accused_permanent_ward', 'accused_permanent_province', 
        'accused_permanent_district', 'accused_permanent_municipality', 
        'accused_temporary_phone', 'accused_temporary_email', 
        'accused_temporary_landmark', 'accused_temporary_street', 
        'accused_temporary_ward', 'accused_temporary_province', 
        'accused_temporary_district', 'accused_temporary_municipality', 
        'case_id', 
        'file_name', 'file_original_name', 'status', 
        'province_id', 'district_id', 'municipality_id', 'ward_id',
        'court_id',
        'district_judge_id', 'penalty_type',
        'past_case', 'probation_period', 'imprisonment_duration', 'fine_amount',
        'case_district','community_service_period',
        'duration', 'compensation_period', 'compensation_victim',
        'case_date', 'spouse_gender',
        'blood_group', 'nationality', 'under_age_verification', 'birth_certificate_no', 'date_of_birth_certificate_issue', 'compensation_amount',
        'place_of_birth_certificate_issue', 'name_of_citizenship_issuing_office', 'name_of_birth_certificate_issuing_office', 'birth_certificate_pic',
        'date_of_nin_issue', 'pan_no', 'fully_paid_amount', 'paid_amount', 'penalty_status', 'penalty_end_date', 'penalty_start_date',
        'judgement_date', 'judgement_attachments', 'remarks', 'appealed_date', 'completed_date', 'fully_paid_date',
        'judgement_pdf',
    ];

    /**
     * Get all records with pagination.
     */
    static public function getRecord()
    {
        return AccuseModel::select('accuse.*', 'users.name as created_by_name')
        ->join('users', 'users.id', '=', 'accuse.created_by')
            ->orderBy('accuse.id', 'desc')
            ->paginate(10);
    }

    /**
     * Get a single record by ID.
     */
    static public function getSingle($id)
    {
        return AccuseModel::find($id);
    }

    /**
     * Get the profile picture URL.
     */
   
     public function getProfile()
     {
         if (!empty($this->profile_pic) && file_exists(storage_path('app/public/' . $this->profile_pic))) {
             return asset('storage/' . $this->profile_pic);
         } else {
             return asset('images/default-avatar.png');
         }
     }
     
    // Relationship to Case
    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    // Relationship to Court
    public function court()
    {
        return $this->belongsTo(User::class, 'court_id');
    }

    // Relationship to District Judge
    public function districtJudge()
    {
        return $this->belongsTo(User::class, 'district_judge_id');
    }


    
    public function caseList()
    {
        return $this->belongsTo(CaseModel::class, 'case_id', 'id');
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
    return $this->hasMany(AccuseUpdateRequest::class, 'accused_id');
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
