<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Facades\Auth;

class DistrictController extends Controller
{
    private $DistrictCourtID = 5; // Role ID for District Court

    // List District Courts
    public function list()
{
    // Check if user has permission to view district courts
    $PermissionDistrictCourt = PermissionRoleModel::getPermission('District Court', Auth::user()->role_id);
    if (empty($PermissionDistrictCourt)) {
        abort(404);
    }

    $PermissionAdd = PermissionRoleModel::getPermission('Add District Court', Auth::user()->role_id);
    $PermissionEdit = PermissionRoleModel::getPermission('Edit District Court', Auth::user()->role_id);
    $PermissionDelete = PermissionRoleModel::getPermission('Delete District Court', Auth::user()->role_id);

    $data['PermissionAdd'] = $PermissionAdd;
    $data['PermissionEdit'] = $PermissionEdit;
    $data['PermissionDelete'] = $PermissionDelete;
    $data['header_title'] = "District Court List";

    $currentUserId = Auth::user()->id;
    $currentUserRoleId = Auth::user()->role_id;

    // If the user's role is 1 or 2, they can see all district courts
    if ($currentUserRoleId == 1 || $currentUserRoleId == 2) {
        $data['getRecord'] = User::with('parent')
            ->where('role_id', $this->DistrictCourtID) // District Court role
            ->orderBy('id', 'desc')
    ->paginate(10);
    } elseif ($currentUserRoleId == 4) {
        // Temporary Bench: Can only view district courts where their parent_id matches their user id
        $data['getRecord'] = User::with('parent')
            ->where('role_id', $this->DistrictCourtID) // District Court role
            ->where('parent_id', $currentUserId) // Match parent_id with Temporary Bench user's id
            ->orderBy('id', 'desc')
            ->paginate(10);
    } elseif ($currentUserRoleId == 3) {
        // High Court: Can view all district courts where parent_id is their id or the parent_id is a Temporary Bench under them
        $data['getRecord'] = User::with('parent')
            ->where('role_id', $this->DistrictCourtID) // District Court role
            ->where(function ($query) use ($currentUserId) {
                $query->where('parent_id', $currentUserId) // Parent is the High Court user
                    ->orWhereIn('parent_id', function ($subQuery) use ($currentUserId) {
                        // Include district courts whose parent_id is a Temporary Bench
                        $subQuery->select('id')
                            ->from('users')
                            ->where('role_id', 4) // Temporary Bench role
                            ->where('parent_id', $currentUserId); // Temporary Bench's parent_id matches High Court user ID
                    });
            })
            ->orderBy('id', 'desc')
    ->paginate(10);
    } else {
        // For other roles, show no district courts or implement additional logic as needed
        $data['getRecord'] = User::with('parent')->where('role_id', $this->DistrictCourtID)->orderBy('id', 'desc')
        ->paginate(10);
    }

    // Pass the data to the view
    return view('supreme.district_court.list', $data);
}


    // Show Add District Court Form
    public function add()
    {

         // Check if user has permission to add a District Court
         $PermissionAdd = PermissionRoleModel::getPermission('Add District Court', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
     
        $data['header_title'] = "Add District Court";

        // Fetch users with role_id = 3 (High Court) and role_id = 4 (Temporary Bench)
        $data['highCourts'] = User::where('role_id', 3)->get();
        $data['temporaryBenches'] = User::where('role_id', 4)->get();

        return view('supreme.district_court.add', $data);
    }

    // Insert New District Court User
    public function insert(Request $request)
    {

         // Check if user has permission to add a District Court
         $PermissionAdd = PermissionRoleModel::getPermission('Add District Court', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'high_court_id' => 'nullable|exists:users,id',
            'temporary_bench_id' => 'nullable|exists:users,id',
        ]);
    
        $user = new User();
        $user->name = $request->name;
        $user->email = trim($request->email);
        $user->password = Hash::make($request->password);
        $user->role_id = $this->DistrictCourtID; // District Court role
    
        // Assign parent_id based on the selection
        $user->parent_id = $request->high_court_id ?? $request->temporary_bench_id;
        $user->created_by = Auth::user()->id; // Use the current authenticated user's ID

        $user->save();
    
        return redirect('supreme/district_court/list')->with('success', 'District Court User Successfully Added');
    }
    

    // Show Edit District Court Form
    public function edit($id)
    {
         // Check if user has permission to edit a District Court
         $PermissionEdit = PermissionRoleModel::getPermission('Edit District Court', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
        $data['header_title'] = "Edit District Court";
    
        // Fetch the user record
        $user = User::find($id);
        if (!$user || $user->role_id != $this->DistrictCourtID) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a District Court user']);
        }
    
        // Fetch High Courts and Temporary Benches
        $data['getRecord'] = $user;
        $data['highCourts'] = User::where('role_id', 3)->get();
        $data['temporaryBenches'] = User::where('role_id', 4)->get();
    
        // Determine which parent is currently set
        $data['selected_high_court_id'] = $user->parent && $user->parent->role_id == 3 ? $user->parent_id : null;
        $data['selected_temporary_bench_id'] = $user->parent && $user->parent->role_id == 4 ? $user->parent_id : null;
    
        return view('supreme.district_court.edit', $data);
    }
    

    // Update District Court User
    public function update(Request $request, $id)
    {

         // Check if user has permission to edit a District Court
         $PermissionEdit = PermissionRoleModel::getPermission('Edit District Court', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'high_court_id' => 'nullable|exists:users,id',
            'temporary_bench_id' => 'nullable|exists:users,id',
        ]);
    
        $user = User::find($id);
        if (!$user || $user->role_id != $this->DistrictCourtID) {
            return redirect()->back()->withErrors(['error' => 'User not found or not a District Court user']);
        }
    
        $user->name = $request->name;
        $user->email = trim($request->email);
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
    
        // Assign parent_id based on the selection
        $user->parent_id = $request->high_court_id ?? $request->temporary_bench_id;
    
        $user->save();
    
        return redirect('supreme/district_court/list')->with('success', 'District Court User Successfully Updated');
    }
    

    // Delete District Court User
    // public function delete($id)
    // {
    //     // Check if user has permission to delete a District Court
    //     $PermissionDelete = PermissionRoleModel::getPermission('Delete District Court', Auth::user()->role_id);
    //     if (empty($PermissionDelete)) {
    //         abort(404);
    //     }
    //     $user = User::find($id);
    //     if (!$user || $user->role_id != $this->DistrictCourtID) {
    //         return redirect()->back()->withErrors(['error' => 'User not found or not a District Court user']);
    //     }

    //     $user->delete();

    //     return redirect('supreme/district_court/list')->with('success', 'District Court User Successfully Deleted');
    // }
    public function delete($id)
{
    // Check if user has permission to delete a District Court
    $PermissionDelete = PermissionRoleModel::getPermission('Delete District Court', Auth::user()->role_id);
    if (empty($PermissionDelete)) {
        abort(404);
    }

    $user = User::find($id);
    if (!$user || $user->role_id != $this->DistrictCourtID) {
        return redirect()->back()->withErrors(['error' => 'User not found or not a District Court user']);
    }

    $user->delete();

    // Flash a session variable for SweetAlert
    return redirect('supreme/district_court/list')->with('recordDeleted', 'District Court User Successfully Deleted');
}

}
