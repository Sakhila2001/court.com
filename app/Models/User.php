<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // Assuming 'role_id' exists
        'parent_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the role associated with the user.
     */
    public function role()
    {
        return $this->belongsTo(RoleModel::class, 'role_id', 'id');
    }

    /**
     * Get the user who created this record.
     */
    // public function creator()
    // {
    //     return $this->belongsTo(User::class, 'created_by');
    // }

    /**
     * Get the list of users with roles and creator details.
     */
    static public function getRecord()
    {
        return User::select('users.*', 'role.name as role_name', 'creator.role_id as creator_role_id')
            ->leftJoin('role', 'role.id', '=', 'users.role_id') // Join with roles for user's role
            ->leftJoin('users as creator', 'creator.id', '=', 'users.created_by') // Join with creator
            ->orderBy('users.id', 'desc')
            ->get();
    }

    /**
     * Get a single user record.
     */
    static public function getSingle($id)
    {
        return User::find($id);
    }
    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Relationship with child users.
     */
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}
public function districtCourts()
{
    return $this->hasMany(User::class, 'parent_id')->where('role_id', 5);
}

public function temporaryBenches()
{
    return $this->hasMany(User::class, 'parent_id')->where('role_id', 4);
}


}
