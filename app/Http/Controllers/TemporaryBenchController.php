<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Facades\Auth;

class TemporaryBenchController extends Controller
{

    private $TemporaryBenchRoleId = 4; // Role ID for Temporary Bench

    public function list()
    {
        // Check if user has permission to view Temporary Bench
        $PermissionTemporaryBench = PermissionRoleModel::getPermission('Temporary Bench', Auth::user()->role_id);
        if (empty($PermissionTemporaryBench)) {
            abort(404);
        }
    
        $PermissionAdd = PermissionRoleModel::getPermission('Add Temporary Bench', Auth::user()->role_id);
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Temporary Bench', Auth::user()->role_id);
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Temporary Bench', Auth::user()->role_id);
    
        $data['PermissionAdd'] = $PermissionAdd;
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionDelete'] = $PermissionDelete;
    
        $data['header_title'] = "Temporary Bench List";
    
        // Determine if the user's role is 1 or 2
        if (in_array(Auth::user()->role_id, [1, 2])) {
            // Users with role_id 1 or 2 can view all records
            $data['getRecord'] = User::with('parent')
                ->where('role_id', $this->TemporaryBenchRoleId)
                ->orderBy('id', 'desc')
                ->paginate(10);
        } else {
            // Other users can only view records where parent_id or created_by matches their ID
            $data['getRecord'] = User::with('parent')
                ->where('role_id', $this->TemporaryBenchRoleId)
                ->where(function ($query) {
                    $query->where('parent_id', Auth::id())
                          ->orWhere('created_by', Auth::id());
                })
                ->orderBy('id', 'desc')
                ->paginate(10);
        }
    
        return view('supreme.temporary_bench.list', $data);
    }
    


    public function add()
    {

         // Check if user has permission to add a Temporary Bench
         $PermissionAdd = PermissionRoleModel::getPermission('Add Temporary Bench', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
        $data['header_title'] = "Add Temporary Bench";
        $data['parents'] = User::where('role_id', 3)->get(); // Get users with role_id = 3
        return view('supreme.temporary_bench.add', $data);
    }

    public function insert(Request $request)
    {

         // Check if user has permission to add a Temporary Bench
         $PermissionAdd = PermissionRoleModel::getPermission('Add Temporary Bench', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'parent_id' => 'nullable|exists:users,id', // Ensure parent_id is valid
        ]);

        // Create the user
        $user = new User();
        $user->name = $request->name;
        $user->email = trim($request->email);
        $user->password = Hash::make($request->password);
        $user->role_id = $this->TemporaryBenchRoleId; // Assign Temporary Bench role
        $user->parent_id = $request->parent_id; // Assign parent_id
        $user->created_by = Auth::user()->id; // Assign authenticated user
        $user->save();

        return redirect('supreme/temporary_bench/list')->with('success', 'Temporary Bench User Successfully Added');
    }


    public function edit($id)
    {

         // Check if user has permission to edit a Temporary Bench
         $PermissionEdit = PermissionRoleModel::getPermission('Edit Temporary Bench', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
        $data['header_title'] = "Edit Temporary Bench";

        // Fetch the user record with parent
        $user = User::find($id);
        if (!$user || $user->role_id != $this->TemporaryBenchRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a Temporary Bench user']);
        }

        $data['getRecord'] = $user;
        $data['parents'] = User::where('role_id', 3)->get(); // Get users with role_id = 3 for the dropdown

        return view('supreme.temporary_bench.edit', $data);
    }

    public function update(Request $request, $id)
    {



        // Check if user has permission to edit a Temporary Bench
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Temporary Bench', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'parent_id' => 'nullable|exists:users,id', // Ensure parent_id is valid
        ]);

        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->TemporaryBenchRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a Temporary Bench user']);
        }

        // Update the user details
        $user->name = $request->name;
        $user->email = trim($request->email);
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->parent_id = $request->parent_id; // Update parent_id
        $user->save();

        return redirect('supreme/temporary_bench/list')->with('success', 'Temporary Bench User Successfully Updated');
    }

    public function delete($id)
    {

         // Check if user has permission to delete a Temporary Bench
         $PermissionDelete = PermissionRoleModel::getPermission('Delete Temporary Bench', Auth::user()->role_id);
         if (empty($PermissionDelete)) {
             abort(404);
         }
        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->TemporaryBenchRoleId) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a Temporary Bench user']);
        }

        // Delete the user
        $user->delete();

        return redirect('supreme/temporary_bench/list')->with('recordDeleted', 'Temporary Bench User Successfully Deleted');

    }
}
