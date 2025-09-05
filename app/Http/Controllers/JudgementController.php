<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccuseModel; // Import the AccuseModel to fetch accused data
use App\Models\PermissionRoleModel;
use App\Models\User;
use App\Models\CaseModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JudgementController extends Controller
{
    public function list()
    {
        // Check if the user has permission to view Judgements
        $PermissionJudgement = PermissionRoleModel::getPermission('Judgement', Auth::user()->role_id);
        if (empty($PermissionJudgement)) {
            abort(404);
        }
    
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Judgement', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Judgement', Auth::user()->role_id);
    
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionView'] = $PermissionView;
    
        // Get the court_id, bench_id, and citizenship_number filter from the request
        $courtId = request('court_id');
        $benchId = request('bench_id');
        $citizenshipNumber = request('citizenship_number'); // Capture the citizenship_number filter
    
        // Fetch records based on role and hierarchy for judgement list
        $judgements = AccuseModel::when(!in_array(Auth::user()->role_id, [1, 2]), function ($query) {
            $currentUserId = Auth::id();
            $currentUserRoleId = Auth::user()->role_id;
    
            $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
                if ($currentUserRoleId == 5) {
                    $query->where('court_id', $currentUserId);
                } elseif ($currentUserRoleId == 4) {
                    $query->whereIn('court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 5);
                    });
                } elseif ($currentUserRoleId == 3) {
                    $query->whereIn('court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where(function ($subSubQuery) use ($currentUserId) {
                                $subSubQuery->where('parent_id', $currentUserId)
                                    ->orWhereIn('parent_id', function ($innerQuery) use ($currentUserId) {
                                        $innerQuery->select('id')
                                            ->from('users')
                                            ->where('parent_id', $currentUserId)
                                            ->where('role_id', 4);
                                    });
                            })
                            ->where('role_id', 5);
                    });
                }
            });
        })
        ->when($courtId, function ($query) use ($courtId) {
            $query->where('court_id', $courtId);
        })
        ->when($benchId, function ($query) use ($benchId) {
            $query->whereIn('court_id', function ($subQuery) use ($benchId) {
                $subQuery->select('id')
                    ->from('users')
                    ->where('parent_id', $benchId)
                    ->where('role_id', 5);
            });
        })
        ->when($citizenshipNumber, function ($query) use ($citizenshipNumber) {
            $query->where('citizenship_number', 'LIKE', '%' . $citizenshipNumber . '%'); // Add filter for citizenship_number
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
    
        // Fetch district courts and temporary benches for the dropdowns
        $districtCourts = User::where('role_id', 5)
            ->when(Auth::user()->role_id == 5, function ($query) {
                $query->where('id', Auth::id());
            })
            ->when(Auth::user()->role_id == 4, function ($query) {
                $query->where('parent_id', Auth::id());
            })
            ->when(Auth::user()->role_id == 3, function ($query) {
                // High Court: Show district courts related to this high court, 
                // including those related to its Temporary Benches
                $query->where(function ($query) {
                    $query->where('parent_id', Auth::id()) // Direct parent relationship
                        ->orWhereIn('parent_id', function ($subQuery) {
                            // Include district courts under Temporary Benches
                            $subQuery->select('id')
                                ->from('users')
                                ->where('role_id', 4) // Temporary Bench role
                                ->where('parent_id', Auth::id()); // Temporary Bench under High Court
                        });
                });
            })
            ->get();
    
        $temporaryBenches = User::where('role_id', 4)
            ->when(Auth::user()->role_id == 3, function ($query) {
                $query->where('parent_id', Auth::id());
            })
            ->get();
    
        $highCourts = User::where('role_id', 3)
            ->get();
    
        $data['districtCourts'] = $districtCourts;
        $data['temporaryBenches'] = $temporaryBenches;
        $data['highCourts'] = $highCourts;
        $data['judgements'] = $judgements;
        $data['header_title'] = "Judgement List";
    
        return view('supreme.judgement.list', $data);
    }
    


    
    public function view($id)
{
    // Check if the user has permission to view an Accused
    $PermissionView = PermissionRoleModel::getPermission('View Judgement', Auth::user()->role_id);
    if (empty($PermissionView)) {
        abort(404);
    }

    // Fetch the accused record
    $accused = AccuseModel::getSingle($id);
    if (!$accused) {
        return redirect('supreme/judgement/list')->with('error', 'Judgement not found.');
    }

    $data['cases'] = CaseModel::all();

    // Pass the data to the view
    return view('supreme.judgement.view', [
        'cases' => $data['cases'],
        'header_title' => 'View Accused Details',
    ]);
}

    
    public function edit($id)
{
    // Check if user has permission to edit an Accused
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Judgement', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(404);
    }

    // Fetch the accused record
    $accused = AccuseModel::getSingle($id);
    if (!$accused) {
        return redirect('supreme/judgement/list')->with('error', 'Judgement not found.');
    }
    $data['cases'] = CaseModel::all();

    // Fetch district courts (role_id=5) and judges based on the accused's court_id
    $districtCourts = User::where('role_id', 5)->get();  // Fetch district courts (role_id = 5)

    // Pass the accused and other necessary data into the view
    return view('supreme.judgement.edit', [
        'accused' => $accused,
        'cases' => $data['cases'],
        'districtCourts' => $districtCourts,  // Pass district courts data
        'header_title' => 'Edit Judgement',
     
    ]);
}


public function update($id, Request $request)
{
    // Check if the user has permission to edit an accused
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Judgement', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(403, 'Unauthorized action.');
    }

    // Find the accused by ID
    $accused = AccuseModel::find($id);
    if (!$accused) {
        return redirect('supreme/judgement/list')->with('error', 'Judgement not found.');
    }

    // Validate the request
    $validated = $request->validate([
        'case_id' => 'nullable|exists:case,id',
        'attachments.*' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048', // Validate multiple files
        'court_id' => 'nullable',
        'penalty_type' => 'nullable|string|max:50',
        'fine_amount' => 'nullable|string|max:50',
        'imprisonment_duration' => 'nullable|string|max:50',
        'probation_period' => 'nullable|string|max:50',
        'community_service_period' => 'nullable|string|max:50',
        'compensation_victim' => 'nullable|string|max:50',
        'compensation_amount' => 'nullable|string|max:50',
        'restitution_amount' => 'nullable|string|max:50',
        'judgement_date' => 'nullable|date',
        'status' => 'required|integer|in:0,1,2,3',
    ]);

    // Handle multiple file uploads
    if ($request->hasFile('attachments')) {
        $uploadedFiles = $request->file('attachments');
        $attachments = [];

        foreach ($uploadedFiles as $uploadedFile) {
            // Generate a unique file name
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();

            // Move the file to the `uploads` directory
            $uploadedFile->move(public_path('uploads'), $fileName);

            // Store file details
            $attachments[] = [
                'file_name' => $fileName,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'file_path' => 'uploads/' . $fileName,
            ];
        }

        // Store the attachments as JSON in the database
        $accused->judgement_attachments = json_encode($attachments);
    }

    // Update other fields
    $accused->update($validated);

    return redirect('supreme/judgement/list')->with('success', 'Judgement information has been updated successfully.');
}

}
