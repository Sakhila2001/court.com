<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseModel;
use App\Models\CaseUpdateRequest;
use Illuminate\Support\Facades\DB;
use App\Models\CaseCategoryModel;
use App\Models\CaseSubCategoryModel;
use App\Models\PermissionRoleModel;
use App\Models\District;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\Ward;
use App\Models\User;


use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    public function list(Request $request)
    {
        // Check if user has permission to view Case
        $PermissionCase = PermissionRoleModel::getPermission('Case', Auth::user()->role_id);
        if (empty($PermissionCase)) {
            abort(404);
        }
    
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case', Auth::user()->role_id);
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case', Auth::user()->role_id);
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Case', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Case', Auth::user()->role_id);
    
        $data['PermissionAdd'] = $PermissionAdd;
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionDelete'] = $PermissionDelete;
        $data['PermissionView'] = $PermissionView;
        $data['header_title'] = "Case List";
    
        $currentUserId = Auth::user()->id;
        $currentUserRoleId = Auth::user()->role_id;
    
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
        ->when($request->case_province, function ($query) use ($request) {
            $query->where('case_province', $request->case_province);
        })
        ->when($request->case_district, function ($query) use ($request) {
            $query->where('case_district', $request->case_district);
        })
        ->when($request->case_municipality, function ($query) use ($request) {
            $query->where('case_municipality', $request->case_municipality);
        })
        ->when($request->case_ward, function ($query) use ($request) {
            $query->where('case_ward', $request->case_ward);
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
    
        foreach ($cases as $case) {
            $case->hasUpdateRequest = DB::table('case_update_requests')
                                        ->where('case_id', $case->id)
                                        ->exists();
        }
    
        $data['getRecord'] = $cases;
    
        // Fetch dropdown data
        $data['provinces'] = Province::all();
        $districts = District::where('province_id', $request->case_province)->get();
        $municipalities = Municipality::where('district_id', $request->case_district)->get();
        $wards = Ward::where('municipality_id', $request->case_municipality)->get();
        
        $data['districts'] = $districts;
        $data['municipalities'] = $municipalities;
        $data['wards'] = $wards;
    
        return view('supreme.case.list', $data);
    }

    public function add()
    {
        // Check if user has permission to add a Case
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }
    
        $data['header_title'] = "Add Case";
        $data['districts'] = District::all();
        $data['provinces'] = Province::all();
        $data['municipalities'] = Municipality::all();
        $data['wards'] = Ward::all();
        $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
        $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
    
        // Fetch the district courts based on the user's role
        $currentUserId = Auth::user()->id;
        $currentUserRoleId = Auth::user()->role_id;
    
        if ($currentUserRoleId == 1 || $currentUserRoleId == 2) {
            // If the user's role_id is 1 or 2 (Admin/Super Admin), show all district courts
            $data['districtCourts'] = User::where('role_id', 5)->get(); // Get all district courts (role_id = 5)
            $data['selectedCourtId'] = null; // No default court_id selected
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
            $data['selectedCourtId'] = null; // No default court_id selected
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
            $data['selectedCourtId'] = null; // No default court_id selected
        }
    
        return view('supreme.case.add', $data);
    }
    
    


    public function insert(Request $request)
    {

        // Check if user has permission to add a Case
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'case_category_id' => 'required|integer',
            'case_sub_category_id' => 'required|integer',
            'case_number' => 'required|string|max:255',
            'filling_date' => 'required|date',
            'courtroom_number' => 'required|string|max:255',
            'plaintiff_name' => 'required|string|max:255',
            'district_court_id' => 'required|integer',
            'case_summary' => 'nullable|string|max:500', // Optional, max 500 characters
            'witnesses' => 'nullable|string|max:255',   // Optional, max 255 characters
            'case_priority' => 'required|in:0,1,2',     // Required, must be one of the defined options
            'address' => 'nullable|string|max:255',
            'hearing_date' => 'nullable|date',
            'dismissed_date' => 'nullable|date',
            'dismissed_reason' => 'nullable|string|max:255',
            'concluded_date' => 'nullable|date',
            'concluded_decision' => 'nullable|string|max:255',
            'reopened_date' => 'nullable|date',
            'reopened_by' => 'nullable|string|max:255',
            'reopened_reason' => 'nullable|string|max:255',
            'file' => 'nullable|mimes:pdf,csv,xls,xlsx,doc,docx|max:2048', // File is optional
            'case_ward' => 'nullable|string|max:255',
            'case_province' => 'nullable|string|max:255',
            'case_district' => 'nullable|string|max:255',
            'case_street' => 'nullable|string|max:255',
            
            'case_municipality' => 'nullable|string|max:255',


            // 'case_priority' => 'required|in:0,1,2',
            'status' => 'nullable|in:0,1,2,3,4',
        ]);

        $case = new CaseModel;
        $case->name = $request->name;
        $case->case_category_id = $request->case_category_id;
        $case->case_sub_category_id = $request->case_sub_category_id;
        $case->case_number = $request->case_number;
        $case->filling_date = $request->filling_date;
        $case->courtroom_number = $request->courtroom_number;
        $case->plaintiff_name = $request->plaintiff_name;
        $case->district_court_id = $request->district_court_id;
        $case->case_summary = $request->case_summary;
        $case->witnesses = $request->witnesses;
        $case->case_priority = $request->case_priority;
        $case->address = $request->address;
        $case->hearing_date = $request->hearing_date;
        $case->dismissed_date = $request->dismissed_date;
        $case->dismissed_reason = $request->dismissed_reason;
        $case->concluded_date = $request->concluded_date;
        $case->concluded_decision = $request->concluded_decision;
        $case->reopened_date = $request->reopened_date;
        $case->reopened_by = $request->reopened_by;
        $case->reopened_reason = $request->reopened_reason;
        $case->case_province = $request->case_province;
        $case->case_district = $request->case_district;
        $case->case_municipality = $request->case_municipality;
        $case->case_ward = $request->case_ward;
        $case->case_street = $request->case_street;
        $case->status = $request->status;
         // Handle file upload (if a file is provided)
         if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');

            // Generate unique file name
            $fileName = time() . '.' . $uploadedFile->extension();
            $fileOriginalName = $uploadedFile->getClientOriginalName();

            // Move file to public/uploads directory
            $uploadedFile->move(public_path('uploads'), $fileName);

            // Update file details in the case record
            $case->file_name = $fileName;
            $case->file_original_name = $fileOriginalName;
        }
        $case->created_by = Auth::user()->id;
        $case->save();

        return redirect('supreme/case/list')->with('success', 'Case Successfully Created');
    }

    

    public function view($id)
    {
        // Check if the user has permission to view a Judge
        $PermissionView = PermissionRoleModel::getPermission('View Case', Auth::user()->role_id);
        if (empty($PermissionView)) {
            abort(404);
        }
    
        // Fetch the judge record
        $getRecord = CaseModel::findOrFail($id);
        
    
        // Additional data for the view
        $data['header_title'] = "View Case Details";
        $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
        $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
    
        // Pass the data to the view
        return view('supreme.case.view', [
            'getRecord' => $getRecord,
            'categorys' => $data['categorys'],
            'subcategorys' => $data['subcategorys'],
            'header_title' => $data['header_title']
        ]);
    }
    
    public function edit($id)
    {
        // Check if the user has permission to edit a Case
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(403, 'Unauthorized access.');
        }
    
        // Fetch the case record
        $getRecord = CaseModel::find($id); // Replace `getSingle` with `find` if it's a standard Eloquent model.
        if (!$getRecord) {
            return redirect()->route('case.list')->with('error', 'Case not found.');
        }
    
        // Fetch the necessary data for dropdowns
        $data['districts'] = District::all();
        $data['provinces'] = Province::all();
        $data['municipalities'] = Municipality::all();
        $data['wards'] = Ward::all();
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
        return view('supreme.case.edit', [
            'getRecord' => $getRecord,
            'districts' => $data['districts'],
            'provinces' => $data['provinces'],
            'municipalities' => $data['municipalities'],
            'wards' => $data['wards'],
            'categorys' => $data['categorys'],
            'subcategorys' => $data['subcategorys'],
            'districtCourts' => $data['districtCourts'],
            'selectedCourtId' => $data['selectedCourtId'],
            'header_title' => 'Edit Case',
            
            // Old input values for case form
            'old_case_province' => old('case_province', $getRecord->case_province),
            'old_case_district' => old('case_district', $getRecord->case_district),
            'old_case_municipality' => old('case_municipality', $getRecord->case_municipality),
            'old_case_ward' => old('case_ward', $getRecord->case_ward),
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
                'name' => 'required|string|max:255',
               
                'case_number' => 'required|string|max:255',
                'filling_date' => 'required|date',
                'courtroom_number' => 'required|string|max:255',
                'plaintiff_name' => 'required|string|max:255',
                'district_court_id' => 'required|integer',
                'case_summary' => 'nullable|string|max:500', // Optional
                'witnesses' => 'nullable|string|max:255',    // Optional
                'case_priority' => 'required|in:0,1,2',
                'status' => 'nullable|in:0,1,2,3,4',
                'address' => 'nullable|string|max:255',
                'hearing_date' => 'nullable|date',
                'dismissed_date' => 'nullable|date',
            'dismissed_reason' => 'nullable|string|max:255',
            'concluded_date' => 'nullable|date',
            'concluded_decision' => 'nullable|string|max:255',
            'reopened_date' => 'nullable|date',
            'reopened_by' => 'nullable|string|max:255',
            'reopened_reason' => 'nullable|string|max:255',
            'case_ward' => 'nullable|string|max:255',
            'case_province' => 'nullable|string|max:255',
            'case_district' => 'nullable|string|max:255',
            'case_municipality' => 'nullable|string|max:255',
            'case_street' => 'nullable|string|max:255',
                'file' => 'nullable|mimes:pdf,csv,xls,xlsx,doc,docx|max:2048', // File is optional
            ]);
        
            // Fetch the case
            $case = CaseModel::find($id);
            if ($case) {
                // Update case fields
                $case->name = $request->name;
                $case->case_category_id = $request->case_category_id;
                $case->case_sub_category_id = $request->case_sub_category_id;
                $case->case_number = $request->case_number;
                $case->filling_date = $request->filling_date;
                $case->courtroom_number = $request->courtroom_number;
                $case->plaintiff_name = $request->plaintiff_name;
                $case->district_court_id = $request->district_court_id;                
                $case->case_summary = $request->case_summary;
                $case->witnesses = $request->witnesses;
                $case->case_priority = $request->case_priority;
                $case->address = $request->address;
                $case->hearing_date = $request->hearing_date;
                $case->dismissed_date = $request->dismissed_date;
                $case->dismissed_reason = $request->dismissed_reason;
                $case->concluded_date = $request->concluded_date;
                $case->concluded_decision = $request->concluded_decision;
                $case->reopened_date = $request->reopened_date;
                $case->reopened_by = $request->reopened_by;
                $case->reopened_reason = $request->reopened_reason;
                $case->case_province = $request->case_province;
                $case->case_district = $request->case_district;
                $case->case_municipality = $request->case_municipality;
                $case->case_ward = $request->case_ward;
                $case->case_street = $request->case_street;
                $case->status = $request->status;
        
                // Handle file upload (if a file is provided)
                if ($request->hasFile('file')) {
                    $uploadedFile = $request->file('file');
        
                    // Generate unique file name
                    $fileName = time() . '.' . $uploadedFile->extension();
                    $fileOriginalName = $uploadedFile->getClientOriginalName();
        
                    // Move file to public/uploads directory
                    $uploadedFile->move(public_path('uploads'), $fileName);
        
                    // Update file details in the case record
                    $case->file_name = $fileName;
                    $case->file_original_name = $fileOriginalName;
                }
        
                // Save the updated case
                $case->save();
        
                return redirect('supreme/case/list')->with('success', 'Case Successfully Updated');
            } else {
                return redirect()->back()->with('error', 'Case Not Found');
            }
        }
        

        public function delete($id)
        {
            // Check if user has permission to delete
            $PermissionDelete = PermissionRoleModel::getPermission('Delete Case', Auth::user()->role_id);
            if (empty($PermissionDelete)) {
                abort(404);
            }
        
            // Retrieve the record
            $case = CaseModel::getSingle($id); // Get Case Category
        
            if ($case) {
                // Soft delete without updating updated_at
                $case->deleteWithoutUpdatingTimestamps();
                return redirect('supreme/case/list')->with('success', 'Case successfully deleted');
            }
        
            return redirect('supreme/case/list')->with('error', 'Case not found');
        }
        

    public function getSubcategories(Request $request)
    {
        $categoryId = $request->get('category_id');
        $subcategories = CaseSubCategoryModel::where('case_category_id', $categoryId)->where('status', 0)->get();
    
        return response()->json($subcategories);
    }




public function showUpdateRequestForm($id)
{
    $case = CaseModel::findOrFail($id);

    return view('supreme.case.update_request', compact('case'));
}

/**
 * Handle the submission of the update request.
 */
public function storeUpdateRequest(Request $request, $id)
{
    // Validate the input
    $validated = $request->validate([
        'details' => 'required|string',
        'update_title' => 'required|string',
        'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
    ]);

    // Handle file uploads
    $uploadedFiles = [];
    if ($request->hasFile('attachments')) {
        foreach ($request->file('attachments') as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('case_updates', $filename, 'public');
            $uploadedFiles[] = $path;
        }
    }

    // Save the update request
    CaseUpdateRequest::create([
        'case_id' => $id,
        'update_title' => $validated['update_title'],
        'update_request_details' => $validated['details'],
        'update_request_attachments' => json_encode($uploadedFiles), // Encode as JSON
        'update_requested_by' => Auth::id(),
        'update_requested_at' => now(),
        'update_request_status' => 0, // Pending
    ]);

    // Redirect to the view where the requests are shown
    return redirect()->route('case.view_update_request', $id)
                     ->with('success', 'Update request has been submitted successfully.');
}
public function viewUpdateRequests($caseId)
{
    $case = CaseModel::findOrFail($caseId);

    // Fetch the latest update request (if any)
    $latestUpdateRequest = $case->updateRequests()->latest()->first();

    // Decode attachments for the latest request (if it exists)
    if ($latestUpdateRequest) {
        $latestUpdateRequest->attachments = json_decode($latestUpdateRequest->update_request_attachments, true);
    }

    // Fetch all previous update requests
    $updateRequests = $case->updateRequests()->get();

    return view('supreme.case.view_update_request', compact('latestUpdateRequest', 'updateRequests', 'case'));
}


    public function viewSingleUpdateRequest($requestId)
{
    // Fetch the requested update
    $updateRequest = CaseUpdateRequest::findOrFail($requestId);

    // Decode attachments (if stored as JSON)
    $updateRequest->attachments = json_decode($updateRequest->update_request_attachments, true);

    return view('supreme.case.single_update_request', compact('updateRequest'));
}

public function updateRequestStatus(Request $request, $requestId)
{
// Fetch the update request by ID
$updateRequest = CaseUpdateRequest::findOrFail($requestId);

// Validate the request input
$request->validate([
    'update_request_status' => 'required|in:0,1,2',
]);

// Update the status of the request
$updateRequest->update_request_status = $request->input('update_request_status');
$updateRequest->save();

// Redirect back with a success message
return redirect()->route('case.view_single_update_request', $requestId)
                 ->with('success', 'Request status updated successfully.');
}

public function updateStatus(Request $request, $id)
{
// Validate the incoming request
$request->validate([
    'update_request_status' => 'required|in:0,1,2',
]);

// Find the update request by ID
$updateRequest = CaseUpdateRequest::findOrFail($id);

// Ensure only authorized users can update status
if (!in_array(auth()->user()->role_id, [1, 2])) {
    abort(403, 'Unauthorized action.');
}

// Update the status
$updateRequest->update_request_status = $request->update_request_status;
$updateRequest->save();

// Flash success message and redirect back
return redirect()->back()->with('success', 'Request status updated successfully.');
}



}
