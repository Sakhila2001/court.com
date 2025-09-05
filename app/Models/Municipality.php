<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    use HasFactory;
    protected $table = 'municipalities'; 
    protected $fillable = ['id', 'district_id', 'category_id', 'name', 'area_sq_km', 'website'];

}
