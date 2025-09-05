<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\RoleModel;
use App\Models\User;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Facades\Auth;

class HighCourtController extends Controller
{
    private $highCourtRoleId = 3; // Role ID for High Court

    public function list()
    {

         // Check if user has permission to view users
    $PermissionHighCourt = PermissionRoleModel::getPermission('High Court', Auth::user()->role_id);
    if (empty($PermissionHighCourt)) {
        abort(404);
    }

    $PermissionAdd = PermissionRoleModel::getPermission('Add High Court', Auth::user()->role_id);
    $PermissionEdit = PermissionRoleModel::getPermission('Edit High Court', Auth::user()->role_id);
    $PermissionDelete = PermissionRoleModel::getPermission('Delete High Court', Auth::user()->role_id);

    $data['PermissionAdd'] = $PermissionAdd;
    $data['PermissionEdit'] = $PermissionEdit;
    $data['PermissionDelete'] = $PermissionDelete;
        $data['header_title'] = "High Court List";

        // Fetch users with the High Court role (role_id = 3)
        $data['getRecord'] = User::where('role_id', $this->highCourtRoleId)
        ->orderBy('id', 'desc')
        ->paginate(10);

        return view('supreme.high_court.list', $data);
    }

    public function add()
    {

         // Check if user has permission to add a High Court
         $PermissionAdd = PermissionRoleModel::getPermission('Add High Court', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
        $data['header_title'] = "Add High Court";
        return view('supreme.high_court.add', $data);
    }

    public function insert(Request $request)
    {


         // Check if user has permission to add a user
         $PermissionAdd = PermissionRoleModel::getPermission('Add High Court', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
 
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // Create the user
        $user = new User();
        $user->name = $request->name;
        $user->email = trim($request->email);
        $user->password = Hash::make($request->password);
        $user->role_id = $this->highCourtRoleId; // Assign High Court role
        $user->created_by = Auth::user()->id; // Assign authenticated user
        $user->save();

        return redirect('supreme/high_court/list')->with('success', 'High Court User Successfully Added');
    }

    public function edit($id)
    {


         // Check if user has permission to edit a High Court
         $PermissionEdit = PermissionRoleModel::getPermission('Edit High Court', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
        $data['header_title'] = "Edit High Court";

        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->highCourtRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a High Court user']);
        }

        $data['getRecord'] = $user;
        return view('supreme.high_court.edit', $data);
    }

    public function update(Request $request, $id)
    {

         // Check if user has permission to edit a High Court
         $PermissionEdit = PermissionRoleModel::getPermission('Edit High Court', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->highCourtRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a High Court user']);
        }

        // Update the user details
        $user->name = $request->name;
        $user->email = trim($request->email);
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect('supreme/high_court/list')->with('success', 'High Court User Successfully Updated');
    }

    public function delete($id)
    {


        // Check if user has permission to delete a user
        $PermissionDelete = PermissionRoleModel::getPermission('Delete High Court', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }
        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->highCourtRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a High Court user']);
        }

        // Delete the user
        $user->delete();

        return redirect('supreme/high_court/list')->with('success', 'High Court User Successfully Deleted');
    }
}
