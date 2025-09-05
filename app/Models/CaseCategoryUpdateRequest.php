<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseCategoryUpdateRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_category_id',
        'update_title',
        'update_request_details',
        'update_request_attachments',
        'update_requested_by',
        'update_requested_at',
        'update_request_status',
    ];

    protected $casts = [
        'update_request_attachments' => 'array',
        'update_requested_at' => 'datetime',
    ];

  

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'update_requested_by');
    }
    public function caseCategory()
    {
        return $this->belongsTo(CaseCategoryModel::class, 'case_category_id');
    }
}
