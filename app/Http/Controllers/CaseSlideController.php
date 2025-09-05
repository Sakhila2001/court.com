<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseModel;
use App\Models\User;
use App\Models\CaseCategoryModel;
use App\Models\CaseSubCategoryModel;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Facades\Auth;

class CaseSlideController extends Controller
{
    public function list()
    {
        $PermissionCaseSlide = PermissionRoleModel::getPermission('Case Slide', Auth::user()->role_id);
        if (empty($PermissionCaseSlide)) {
            abort(404);
        }
    
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Slide', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Case Slide', Auth::user()->role_id);
    
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionView'] = $PermissionView;
    
       
       
    
     
        $currentUserId = Auth::user()->id;
        $currentUserRoleId = Auth::user()->role_id;
        $case_number = request('case_number'); // Capture the citizenship_number filter

    
        // Fetch records based on role and hierarchy
        $cases = CaseModel::when(!in_array($currentUserRoleId, [1, 2]), function ($query) use ($currentUserId, $currentUserRoleId) {
            $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
                if ($currentUserRoleId == 5) {
                    // District Court: See only cases associated with their district court
                    $query->where('district_court_id', $currentUserId);
                } elseif ($currentUserRoleId == 4) {
                    // Temporary Bench: See cases associated with district courts managed by them
                    $query->whereIn('district_court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 5); // District Court
                    });
                } elseif ($currentUserRoleId == 3) {
                    // High Court: See cases associated with district courts they manage or temporary benches they manage
                    $query->whereIn('district_court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                                 ->from('users')
                                 ->where('parent_id', $currentUserId)
                                 ->where('role_id', 5); // District Court
                    })
                    // District courts managed by Temporary Benches, where High Court is the parent
                    ->orWhereIn('district_court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                                 ->from('users')
                                 ->whereIn('parent_id', function ($tempQuery) use ($currentUserId) {
                                     // Temporary Bench managed by High Court
                                     $tempQuery->select('id')
                                               ->from('users')
                                               ->where('parent_id', $currentUserId)
                                               ->where('role_id', 4); // Temporary Bench
                                 })
                                 ->where('role_id', 5); // District Court
                    });
                }
            });
        }) 
        ->when($case_number, function ($query) use ($case_number) {
            $query->where('case_number', 'LIKE', '%' . $case_number . '%'); // Add filter for citizenship_number
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
    
    
        $data['getRecord'] = $cases;
    
        $data['header_title'] = "Case Slide List";
        
       
        return view('supreme.case_slide.list', $data);
    }



    public function edit($id)
    {
        // Check if the user has permission to edit a Case
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Slide', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(403, 'Unauthorized access.');
        }
    
        // Fetch the case record
        $getRecord = CaseModel::find($id); // Replace `getSingle` with `find` if it's a standard Eloquent model.
        if (!$getRecord) {
            return redirect()->route('case_slide.list')->with('error', 'Case not found.');
        }
        $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
        $data['subcategorys'] = CaseSubCategoryModel::where('case_category_id', $getRecord->case_category_id)
            ->where('status', 0)
            ->get(); // Fetch subcategories for the selected category
    
       
    
        // Fetch district courts based on user role
        $currentUserId = Auth::user()->id;
        $currentUserRoleId = Auth::user()->role_id;
    
        if ($currentUserRoleId == 1 || $currentUserRoleId == 2) {
            // If the user's role_id is 1 or 2 (Admin/Super Admin), show all district courts
            $data['districtCourts'] = User::where('role_id', 5)->get(); // Get all district courts (role_id = 5)
            $data['selectedCourtId'] = $getRecord->district_court_id; // Set the current district court
        } elseif ($currentUserRoleId == 5) {
            // If the user's role_id is 5 (District Court user), show their assigned district court only
            $districtCourt = User::find($currentUserId);
            if ($districtCourt) {
                $data['districtCourts'] = [$districtCourt]; // Pass the logged-in user's district court
                $data['selectedCourtId'] = $districtCourt->district_court_id; // Automatically assign the district court ID
            } else {
                $data['districtCourts'] = []; // No district court found for the user
                $data['selectedCourtId'] = null;
            }
        } elseif ($currentUserRoleId == 4) {
            // Temporary Bench user can see district courts where parent_id matches their user ID
            $data['districtCourts'] = User::where('role_id', 5)
                ->where('parent_id', $currentUserId) // District Court's parent_id matches the Temporary Bench user's ID
                ->get();
            $data['selectedCourtId'] = $getRecord->district_court_id; // Set the current district court
        } elseif ($currentUserRoleId == 3) {
            // High Court user logic: Show all district courts where parent_id matches the High Court user's ID
            $data['districtCourts'] = User::where('role_id', 5)
                ->where(function ($query) use ($currentUserId) {
                    $query->where('parent_id', $currentUserId) // District Court's parent_id matches High Court user's ID
                        ->orWhereIn('parent_id', function ($subQuery) use ($currentUserId) {
                            // Include district courts whose parent_id is a temporary bench
                            $subQuery->select('id')
                                ->from('users')
                                ->where('role_id', 4) // Temporary Bench role
                                ->where('parent_id', $currentUserId); // Temporary Bench's parent_id matches High Court user ID
                        });
                })
                ->get();
            $data['selectedCourtId'] = $getRecord->district_court_id; // Set the current district court
        }
    
        // Prepare data for the view and return the edit form
        return view('supreme.case_slide.edit', [
            'getRecord' => $getRecord,
            'districtCourts' => $data['districtCourts'],
            'selectedCourtId' => $data['selectedCourtId'],
            'categorys' => $data['categorys'],
            'subcategorys' => $data['subcategorys'],
            'header_title' => 'Edit Case Slide',
        ]);
    }
    
    



    public function update($id, Request $request)
    {
        // Check if user has permission to edit a Case
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }

        
            // Validate the input fields
            $request->validate([
                'district_court_id' => 'required|integer',
                
                'status' => 'nullable|in:0,1,2,3,4',
                'dismissed_date' => 'nullable|date',
            'dismissed_reason' => 'nullable|string|max:255',
            'concluded_date' => 'nullable|date',
            'concluded_decision' => 'nullable|string|max:255',
            'reopened_date' => 'nullable|date',
            'reopened_by' => 'nullable|string|max:255',
            'reopened_reason' => 'nullable|string|max:255',
            ]);
        
            // Fetch the case
            $case = CaseModel::find($id);
            if ($case) {
                // Update case fields
                $case->district_court_id = $request->district_court_id;                
                $case->dismissed_date = $request->dismissed_date;
                $case->dismissed_reason = $request->dismissed_reason;
                $case->concluded_date = $request->concluded_date;
                $case->concluded_decision = $request->concluded_decision;
                $case->reopened_date = $request->reopened_date;
                $case->reopened_by = $request->reopened_by;
                $case->reopened_reason = $request->reopened_reason;
                $case->status = $request->status;
        
               
                // Save the updated case
                $case->save();
        
                return redirect('supreme/case_slide/list')->with('success', 'Case Successfully Updated');
            } else {
                return redirect()->back()->with('error', 'Case Not Found');
            }
        }
        
}
