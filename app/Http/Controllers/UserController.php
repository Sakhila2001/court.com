<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\RoleModel;
use App\Models\User;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list(Request $request)
    {
        // Check if user has permission to view users
        $PermissionUser = PermissionRoleModel::getPermission('User', Auth::user()->role_id);
        if (empty($PermissionUser)) {
            abort(404);
        }
    
        $PermissionAdd = PermissionRoleModel::getPermission('Add User', Auth::user()->role_id);
        $PermissionEdit = PermissionRoleModel::getPermission('Edit User', Auth::user()->role_id);
        $PermissionDelete = PermissionRoleModel::getPermission('Delete User', Auth::user()->role_id);
    
        $data['PermissionAdd'] = $PermissionAdd;
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionDelete'] = $PermissionDelete;
    
        $query = User::query();
    
        // Restrict to users with role_id 1, 2, or 6
        $query->whereIn('role_id', [1, 2, 6]);
    
        // Apply search filter if present
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
    
        // Eager load the 'role' relationship to access role_name
        $data['getRecord'] = $query->with('role')->paginate(10); // Eager load 'role'
    
        $data['header_title'] = "User List";
    
        return view('supreme.user.list', $data);
    }
    



    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        // Check if user has permission to add a user
        $PermissionAdd = PermissionRoleModel::getPermission('Add User', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }
    
        // Exclude specific roles by ID
        $excludedRoleIds = [3, 4, 5];
    
        // Fetch roles excluding the specified ones by ID
        $data['getRole'] = RoleModel::where('is_delete', 0)
            ->whereNotIn('id', $excludedRoleIds)
            ->get();
    
        $data['header_title'] = "Add New User";
    
        return view('supreme.user.add', $data);
    }
    
    

    /**
     * Store a newly created resource in storage.
     */
    public function insert(Request $request)
    {
        // Check if user has permission to add a user
        $PermissionAdd = PermissionRoleModel::getPermission('Add User', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }
    
    
        $request->validate([
            'email' => 'required|email|unique:users',
            'name' => 'required|string|max:255',
            'password' => 'required|min:6',
        ]);
    
        // \Log::info('Request Data:', $request->all()); // Debug Request Data
    
        $user = new User();
        $user->name = $request->name;
        $user->email = trim($request->email);
        $user->password = Hash::make($request->password);
        $user->role_id = trim($request->role_id);
        $user->created_by = Auth::user()->id; // Assign authenticated user
    
        $user->save();
    
        return redirect('supreme/user/list')->with('success', "User Successfully Created");
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    // Check if user has permission to edit a user
    $PermissionEdit = PermissionRoleModel::getPermission('Edit User', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(404);
    }

    // Fetch the user record
    $data['getRecord'] = User::getSingle($id);

    // Exclude specific roles by ID
    $excludedRoleIds = [3, 4, 5];

    // Fetch roles excluding the specified ones by ID
    $data['getRole'] = RoleModel::where('is_delete', 0)
        ->whereNotIn('id', $excludedRoleIds)
        ->get();

    $data['header_title'] = "Edit User"; // Set the header title

    return view('supreme.user.edit', $data); // Pass data to the view
}


    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        // Check if user has permission to edit a user
        $PermissionEdit = PermissionRoleModel::getPermission('Edit User', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }

        $user = User::getSingle($id);
        $user->name = $request->name;
        $user->email = trim($request->email);
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
        $user->role_id = trim($request->role_id);
        $user->save();

        return redirect('supreme/user/list')->with('success', "User Successfully Updated");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        // Check if user has permission to delete a user
        $PermissionDelete = PermissionRoleModel::getPermission('Delete User', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }

        $user = User::getSingle($id); // Retrieve the user record
        if ($user) {
            $user->delete(); // Delete the user
            return redirect('supreme/user/list')->with('success', 'User successfully deleted');
        }
        return redirect('supreme/user/list')->with('error', 'User not found');
    }

   
}
