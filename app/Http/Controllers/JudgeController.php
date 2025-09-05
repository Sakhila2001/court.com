<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JudgeModel;
use App\Models\PermissionRoleModel;
use App\Models\JudgeUpdateRequest;
use Illuminate\Support\Facades\DB;
use App\Models\District;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class JudgeController extends Controller
{
    public function list()
{
    // Check if user has permission to view Judge
    $PermissionJudge = PermissionRoleModel::getPermission('Judge', Auth::user()->role_id);
    if (empty($PermissionJudge)) {
        abort(404);
    }

    $PermissionAdd = PermissionRoleModel::getPermission('Add Judge', Auth::user()->role_id);
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Judge', Auth::user()->role_id);
    $PermissionDelete = PermissionRoleModel::getPermission('Delete Judge', Auth::user()->role_id);
    $PermissionView = PermissionRoleModel::getPermission('View Judge', Auth::user()->role_id);

    $data['PermissionAdd'] = $PermissionAdd;
    $data['PermissionEdit'] = $PermissionEdit;
    $data['PermissionDelete'] = $PermissionDelete;
    $data['PermissionView'] = $PermissionView;
    $data['header_title'] = "Judge List";

    $currentUserId = Auth::user()->id;
    $currentUserRoleId = Auth::user()->role_id;

    // Fetch records based on role and hierarchy
    $judges = JudgeModel::when(!in_array($currentUserRoleId, [1, 2]), function ($query) use ($currentUserId, $currentUserRoleId) {
        $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
            if ($currentUserRoleId == 5) {
                // District Court: See only judges associated with their district court
                $query->where('district_court_id', $currentUserId);
            } elseif ($currentUserRoleId == 4) {
                // Temporary Bench: See judges associated with district courts managed by them
                $query->whereIn('district_court_id', function ($subQuery) use ($currentUserId) {
                    $subQuery->select('id')
                        ->from('users')
                        ->where('parent_id', $currentUserId)
                        ->where('role_id', 5); // District Court
                });
            } elseif ($currentUserRoleId == 3) {
                // High Court: See judges associated with district courts they manage
                // District Courts directly managed by High Court
                $query->whereIn('district_court_id', function ($subQuery) use ($currentUserId) {
                    $subQuery->select('id')
                             ->from('users')
                             ->where('parent_id', $currentUserId)
                             ->where('role_id', 5); // District Court
                })
                // District Courts managed by Temporary Benches, where High Court is the parent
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
    ->orderBy('id', 'desc')
    ->paginate(10);

    // Check for update requests for each case
    foreach ($judges as $judge) {
        // Add a property 'hasUpdateRequest' to check if the case has an update request
        $judge->hasUpdateRequest = DB::table('judge_update_requests')
            ->where('judge_id', $judge->id)
            ->exists();
    }

    $data['getRecord'] = $judges;

    return view('supreme.judge.list', $data);
}

    

public function add(Request $request)
{
    // Check if the user has permission to add a Judge
    $PermissionAdd = PermissionRoleModel::getPermission('Add Judge', Auth::user()->role_id);
    if (empty($PermissionAdd)) {
        abort(404);
    }

    $data['header_title'] = "Add Judge";

    // Fetch the relevant District Courts that the user can manage based on their role
    $currentUserId = Auth::user()->id;
    $currentUserRoleId = Auth::user()->role_id;

    // District Courts available for selection based on role
    if ($currentUserRoleId == 5) {
        // District Court user can only see their own ID
        $data['districtCourts'] = User::where('role_id', 5)
            ->where('id', $currentUserId) // Restrict to their own ID
            ->get();
    } elseif ($currentUserRoleId == 4) {
        // Temporary Bench user can see district courts where the parent_id matches their user ID
        $data['districtCourts'] = User::where('role_id', 5)
            ->where('parent_id', $currentUserId) // District Court's parent_id matches the Temporary Bench user's ID
            ->get();
    } elseif ($currentUserRoleId == 3) {
        // High Court user logic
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
    } else {
        // For other roles, show all District Courts (you can modify this as needed)
        $data['districtCourts'] = User::where('role_id', 5)->get();
    }

    // Fetch other necessary data
    $data['districts'] = District::all();
    $data['highCourts'] = User::where('role_id', 3)->get();

    return view('supreme.judge.add', $data);
}




    
    public function view($id)
    {
        // Check if the user has permission to view a Judge
        $PermissionView = PermissionRoleModel::getPermission('View Judge', Auth::user()->role_id);
        if (empty($PermissionView)) {
            abort(404);
        }
    
        // Fetch the judge record
        $record = JudgeModel::findOrFail($id);
        
    
        // Additional data for the view
        $data['header_title'] = "View Judge Details";
        $data['districts'] = District::all();
        $data['districtCourts'] = User::where('role_id', 5)->get(); // District court users
        $data['highCourts'] = User::where('role_id', 3)->get();    // High court users
    
        // Pass the data to the view
        return view('supreme.judge.view', [
            'record' => $record,
            'districts' => $data['districts'],
            'districtCourts' => $data['districtCourts'],
            'highCourts' => $data['highCourts'],
            'header_title' => $data['header_title']
        ]);
    }
    


    public function insert(Request $request)
    {
        // Check if the user has permission to add a Judge
        $PermissionAdd = PermissionRoleModel::getPermission('Add Judge', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(403, 'Unauthorized action');
        }
    
        // Validate the input
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_appointment' => 'required|date',
            'gender' => 'required|in:0,1,2', // Assuming 0: Male, 1: Female, 2: Other
            'email' => 'required|email|unique:judge,email', // Ensures unique email
            'phone' => 'required|string|max:15|unique:judge,phone', // Ensures unique phone number
            'active_service_years' => 'required|string|max:255',
            'nin' => 'required|numeric|unique:judge,nin', // Ensures unique NIN
            'citizenship_number' => 'required|string|max:50',
            'license_number' => 'nullable|string|max:50',
            'profile_pic' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'citizenship_number_frontpic' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'citizenship_number_backpic' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'nin_pic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'court_district' => 'required|string',
            'district_court_id' => 'nullable|integer',
            'status' => 'required|in:0,1,2,3,4,5',
            'date_of_retirement' => 'nullable|date|required_if:status,1',
            'date_of_transfer' => 'nullable|date|required_if:status,2',
            'transfer_court' => 'nullable|integer|required_if:status,2',
            'date_of_promotion' => 'nullable|date|required_if:status,3',
            'promotion_court' => 'nullable|integer|required_if:status,3',
            'date_of_resignation' => 'nullable|date|required_if:status,4',
            'resignation_cause' => 'nullable|string|required_if:status,4',
            'date_of_suspension' => 'nullable|date|required_if:status,5',
            'suspension_cause' => 'nullable|string|required_if:status,5',
        ]);
    
        // Initialize the Judge model
        $judge = new JudgeModel();
        $judge->first_name = $validated['first_name'];
        $judge->middle_name = $validated['middle_name'];
        $judge->last_name = $validated['last_name'];
        $judge->date_of_appointment = $validated['date_of_appointment'];
        $judge->gender = $validated['gender'];
        $judge->email = $validated['email'];
        $judge->phone = trim($validated['phone']); // Ensure no extra spaces
        $judge->active_service_years = $validated['active_service_years'];
        $judge->nin = $validated['nin'];
        $judge->citizenship_number = $validated['citizenship_number'];
        $judge->license_number = $validated['license_number'];
        $judge->court_district = $validated['court_district'];
          
    // Automatically set the district_court_id if the user is a district court (role_id 5)
                if (Auth::user()->role_id == 5) {
                    $judge->district_court_id = Auth::user()->id; // Set district_court_id to the current user's ID
                } else {
                    $judge->district_court_id = $validated['district_court_id'];
                }
        $judge->date_of_retirement = $request->input('date_of_retirement', null);
        $judge->date_of_transfer = $request->input('date_of_transfer', null);
        $judge->transfer_court = $request->input('transfer_court', null);
        $judge->date_of_promotion = $request->input('date_of_promotion', null);
        $judge->promotion_court = $request->input('promotion_court', null);
        $judge->date_of_resignation = $request->input('date_of_resignation', null);
        $judge->resignation_cause = $request->input('resignation_cause', null);
        $judge->date_of_suspension = $request->input('date_of_suspension', null);
        $judge->suspension_cause = $request->input('suspension_cause', null);
        $judge->status = $validated['status'];
    
        // Handle file uploads
        $uploadPaths = [
            'profile_pic' => 'profiles',
            'citizenship_number_frontpic' => 'citizenships/front',
            'citizenship_number_backpic' => 'citizenships/back',
            'nin_pic' => 'nins',
        ];
    
        try {
            foreach ($uploadPaths as $field => $path) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
    
                    // Generate a unique filename
                    $filename = strtolower(date('YmdHis') . Str::random(20)) . '.' . $file->getClientOriginalExtension();
    
                    // Store the file and save its path
                    $filePath = $file->storeAs($path, $filename, 'public');
                    $judge->{$field} = $filePath; // Save the file path in the respective field
                }
            }
    
            // Save the Judge record
            $judge->created_by = Auth::user()->id;
    
            $judge->save();
    
            return redirect('supreme/judge/list')->with('success', 'Judge successfully added');
        } catch (QueryException $e) {
            // Check if it's a duplicate entry error
            if ($e->getCode() == 23000) {
                // Duplicate entry for phone or email
                return redirect()->back()->withInput()->withErrors(['phone' => 'This phone number is already in use. Please enter a different phone number.']);
            }
    
            // For any other database error
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred. Please try again later.']);
        }
    }
    



   


    public function edit(Request $request, $id)
{
    // Check if user has permission to edit a Judge
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Judge', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(404);
    }

    // Retrieve the judge record
    $getRecord = JudgeModel::getSingle($id); // Retrieve the record
    if (!$getRecord) {
        return redirect('supreme/judge/list')->with('error', 'Judge not found.');
    }

    // Get current user role and ID
    $currentUserRoleId = Auth::user()->role_id;
    $currentUserId = Auth::user()->id;

    // Check if the current user is allowed to edit district_court_id and created_by
    $isUserAllowedToEdit = in_array($currentUserRoleId, [1, 2]);

    // Fetch the relevant District Courts that the user can manage based on their role
    if ($currentUserRoleId == 5) {
        // District Court user can only see their own district court
        $districtCourts = User::where('role_id', 5)
            ->where('created_by', $currentUserId) // Ensure it is a district court created by the user
            ->get();
    } elseif ($currentUserRoleId == 4) {
        // Temporary Bench user can see district courts that are managed by them
        $districtCourts = User::where('role_id', 5)
            ->whereIn('created_by', function ($subQuery) use ($currentUserId) {
                $subQuery->select('id')
                    ->from('users')
                    ->where('parent_id', $currentUserId); // Temporary Bench manages District Courts
            })
            ->get();
    } elseif ($currentUserRoleId == 3) {
        // High Court user can see district courts they manage or those created by temporary benches they manage
        $districtCourts = User::where('role_id', 5)
            ->whereIn('created_by', function ($subQuery) use ($currentUserId) {
                $subQuery->select('id')
                    ->from('users')
                    ->where('parent_id', $currentUserId) // High Court manages District Courts
                    ->orWhere('created_by', $currentUserId) // High Court can also manage its own district courts
                    ->where('role_id', 5); // District Court
            })
            ->get();
    } else {
        // For other roles, show all District Courts (you can modify this as needed)
        $districtCourts = User::where('role_id', 5)->get();
    }

    // If the user is allowed to edit, they can change the district_court_id and created_by
    if ($isUserAllowedToEdit && $request->isMethod('post')) {
        $judge = JudgeModel::find($id);
        $judge->district_court_id = $request->input('district_court_id');
        $judge->created_by = $request->input('district_court_id'); // Assuming this is the new created_by value
        $judge->save();
    }

    // Retrieve additional data
    $data['districts'] = District::all();
    $data['districtCourts'] = $districtCourts; // Updated to use the filtered districtCourts
    $data['highCourts'] = User::where('role_id', 3)->get();

    // Pass the data along with the record to the view
    return view('supreme.judge.edit', [
        'getRecord' => $getRecord, // Pass the judge record
        'header_title' => 'Edit Judge',
        'districts' => $data['districts'], // Pass districts data
        'districtCourts' => $data['districtCourts'], // Pass districtCourts data
        'highCourts' => $data['highCourts'], // Pass highCourts data
        'isUserAllowedToEdit' => $isUserAllowedToEdit, // Pass this flag to the view
    ]);
}




    public function update($id, Request $request)
    {
        // Check if user has permission to edit a Judge
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Judge', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }
    
        // Validate the input
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_appointment' => 'nullable|date',
            'gender' => 'nullable|in:0,1,2',
            'email' => 'nullable|email|unique:judge,email,' . $id, // Exclude current judge email from unique validation
            'phone' => 'required|string|max:15',
            'active_service_years' => 'nullable|string|max:255',
            'nin' => 'nullable|numeric|unique:judge,nin,' . $id, // Exclude current judge NIN from unique validation
            'citizenship_number' => 'nullable|string|max:50',
            'license_number' => 'nullable|string|max:50',
            'profile_pic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'citizenship_number_frontpic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'citizenship_number_backpic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'nin_pic' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'court_district' => 'nullable|string',
            'district_court_id' => 'nullable|integer',
            'status' => 'required|in:0,1,2,3,4,5',
            'date_of_retirement' => 'nullable|date|required_if:status,1',
            'date_of_transfer' => 'nullable|date|required_if:status,2',
            'transfer_court' => 'nullable|integer|required_if:status,2',
            'date_of_promotion' => 'nullable|date|required_if:status,3',
            'promotion_court' => 'nullable|integer|required_if:status,3',
            'date_of_resignation' => 'nullable|date|required_if:status,4',
            'resignation_cause' => 'nullable|string|required_if:status,4',
            'date_of_suspension' => 'nullable|date|required_if:status,5',
            'suspension_cause' => 'nullable|string|required_if:status,5',
        ]);
    
        // Retrieve the Judge record
        $judge = JudgeModel::getSingle($id);
        if (!$judge) {
            return redirect('supreme/judge/list')->with('error', 'Judge not found.');
        }
    
        // Update the Judge details
        $judge->first_name = $validated['first_name'];
        $judge->middle_name = $validated['middle_name'];
        $judge->last_name = $validated['last_name'];
        $judge->date_of_appointment = $validated['date_of_appointment'] ?? $judge->date_of_appointment;
        $judge->gender = $validated['gender'] ?? $judge->gender;
        $judge->email = $validated['email'] ?? $judge->email;
        $judge->phone = trim($validated['phone']);
        $judge->active_service_years = $validated['active_service_years'];
        $judge->nin = $validated['nin'] ?? $judge->nin;
        $judge->citizenship_number = $validated['citizenship_number'] ?? $judge->citizenship_number;
        $judge->license_number = $validated['license_number'] ?? $judge->license_number;
        $judge->court_district = $validated['court_district'] ?? $judge->court_district;
        $judge->district_court_id = $validated['district_court_id'] ?? $judge->district_court_id;
        $judge->status = $validated['status'];
    
        // Handle file uploads (if any)
        $uploadPaths = [
            'profile_pic' => 'profiles',
            'citizenship_number_frontpic' => 'citizenships/front',
            'citizenship_number_backpic' => 'citizenships/back',
            'nin_pic' => 'nins',
        ];
    
        try {
            // Handle file uploads
            foreach ($uploadPaths as $field => $path) {
                if ($request->hasFile($field)) {
                    // Delete the old file if it exists
                    if (!empty($judge->$field)) {
                        $oldFilePath = storage_path('app/public/' . $judge->$field);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }
    
                    // Store the new file
                    $file = $request->file($field);
                    $filename = strtolower(date('Ymdhis') . Str::random(20)) . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs($path, $filename, 'public');
    
                    // Save the new file path in the database
                    $judge->$field = $filePath; // Directly save it into the model field
                }
            }
    
            // Update status-specific fields
            if ($validated['status'] == 1) {
                $judge->date_of_retirement = $validated['date_of_retirement'];
            }
            if ($validated['status'] == 2) {
                $judge->date_of_transfer = $validated['date_of_transfer'];
                $judge->transfer_court = $validated['transfer_court'];
            }
            if ($validated['status'] == 3) {
                $judge->date_of_promotion = $validated['date_of_promotion'];
                $judge->promotion_court = $validated['promotion_court'];
            }
            if ($validated['status'] == 4) {
                $judge->date_of_resignation = $validated['date_of_resignation'];
                $judge->resignation_cause = $validated['resignation_cause'];
            }
            if ($validated['status'] == 5) {
                $judge->date_of_suspension = $validated['date_of_suspension'];
                $judge->suspension_cause = $validated['suspension_cause'];
            }
    
            // Save the updated Judge record
            $judge->save();
    
            return redirect('supreme/judge/list')->with('success', 'Judge successfully updated');
        } catch (QueryException $e) {
            // Check if it's a duplicate entry error
            if ($e->getCode() == 23000) {
                // Duplicate entry for phone or email
                return redirect()->back()->withInput()->withErrors(['phone' => 'This phone number is already in use. Please enter a different phone number.']);
            }
    
            // For any other database error
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred. Please try again later.']);
        }
    }
    

    public function delete($id)
    {

        // Check if user has permission to delete a Judge
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Judge', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }
        // Check if user has permission to delete a user


        $user = JudgeModel::getSingle($id); // Retrieve the user record
        if ($user) {
            $user->delete(); // Delete the user
            return redirect('supreme/judge/list')->with('success', 'Judge Information successfully deleted');
        }
        return redirect('supreme/judge/list')->with('error', 'Judge not found');
    }



    public function showUpdateRequestForm($id)
    {
        $judge = JudgeModel::findOrFail($id);
    
        return view('supreme.judge.update_request', compact('judge'));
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
                $path = $file->storeAs('judge_updates', $filename, 'public');
                $uploadedFiles[] = $path;
            }
        }
    
        // Save the update request
          JudgeUpdateRequest::create([
            'judge_id' => $id,
            'update_title' => $validated['update_title'],
            'update_request_details' => $validated['details'],
            'update_request_attachments' => json_encode($uploadedFiles), // Encode as JSON
            'update_requested_by' => Auth::id(),
            'update_requested_at' => now(),
            'update_request_status' => 0, // Pending
        ]);
    
        // Redirect to the view where the requests are shown
        return redirect()->route('judge.view_update_request', $id)
                         ->with('success', 'Update request has been submitted successfully.');
    }
    public function viewUpdateRequests($judgeId)
    {
        $judge = JudgeModel::findOrFail($judgeId);
    
        // Fetch the latest update request (if any)
        $latestUpdateRequest = $judge->updateRequests()->latest()->first();
    
        // Decode attachments for the latest request (if it exists)
        if ($latestUpdateRequest) {
            $latestUpdateRequest->attachments = json_decode($latestUpdateRequest->update_request_attachments, true);
        }
    
        // Fetch all previous update requests
        $updateRequests = $judge->updateRequests()->get();
    
        return view('supreme.judge.view_update_request', compact('latestUpdateRequest', 'updateRequests', 'judge'));
    }
    
    
        public function viewSingleUpdateRequest($requestId)
    {
        // Fetch the requested update
        $updateRequest = JudgeUpdateRequest::findOrFail($requestId);
    
        // Decode attachments (if stored as JSON)
        $updateRequest->attachments = json_decode($updateRequest->update_request_attachments, true);
    
        return view('supreme.judge.single_update_request', compact('updateRequest'));
    }
    
    public function updateRequestStatus(Request $request, $requestId)
    {
    // Fetch the update request by ID
    $updateRequest = JudgeUpdateRequest::findOrFail($requestId);
    
    // Validate the request input
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);
    
    // Update the status of the request
    $updateRequest->update_request_status = $request->input('update_request_status');
    $updateRequest->save();
    
    // Redirect back with a success message
    return redirect()->route('judge.view_single_update_request', $requestId)
                     ->with('success', 'Request status updated successfully.');
    }
    
    public function updateStatus(Request $request, $id)
    {
    // Validate the incoming request
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);
    
    // Find the update request by ID
    $updateRequest = JudgeUpdateRequest::findOrFail($id);
    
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
