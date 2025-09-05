<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JudgeUpdateRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'judge_id',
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
    public function judge()
    {
        return $this->belongsTo(JudgeModel::class, 'judge_id');
    }
}
