<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccuseModel;
use App\Models\User;
use App\Models\PermissionRoleModel;
use App\Models\CaseCategoryModel;
use App\Models\CaseSubCategoryModel;
use App\Models\CaseModel;
use App\Models\JudgeModel;
use Illuminate\Support\Facades\Auth;


class AccuseSlideController extends Controller
{
   
    public function list()
    {
        // Check if user has permission to view Accused
        $PermissionAccusedSlide = PermissionRoleModel::getPermission('Accused Slide', Auth::user()->role_id);
        if (empty($PermissionAccusedSlide)) {
            abort(404);
        }
    
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused Slide', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Accused Slide', Auth::user()->role_id);
    
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionView'] = $PermissionView;
    
        // Get the court_id and bench_id filter from the request
        $courtId = request('court_id');
        $benchId = request('bench_id'); // This will be used for filtering temporary benches
        $citizenshipNumber = request('citizenship_number'); // Capture the citizenship_number filter
    
    
        // Fetch records based on role and hierarchy for accused list
        $accusedSlide = AccuseModel::when(!in_array(Auth::user()->role_id, [1, 2]), function ($query) {
            $currentUserId = Auth::id();
            $currentUserRoleId = Auth::user()->role_id;
    
    
            $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
                if ($currentUserRoleId == 5) {
                    // District Court: See accused where court_id matches their ID
                    $query->where('court_id', $currentUserId);
                } elseif ($currentUserRoleId == 4) {
                    // Temporary Bench: See accused where court_id matches related district courts
                    $query->whereIn('court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 5); // District Court
                    });
                } elseif ($currentUserRoleId == 3) {
                    // High Court: See accused where court_id matches district courts they manage
                    $query->whereIn('court_id', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where(function ($subSubQuery) use ($currentUserId) {
                                $subSubQuery->where('parent_id', $currentUserId)
                                    ->orWhereIn('parent_id', function ($innerQuery) use ($currentUserId) {
                                        // Temporary Bench courts managed by the high court
                                        $innerQuery->select('id')
                                            ->from('users')
                                            ->where('parent_id', $currentUserId)
                                            ->where('role_id', 4); // Temporary Bench
                                    });
                            })
                            ->where('role_id', 5); // District Court
                    });
                }
            });
        })->when($courtId, function ($query) use ($courtId) {
            $query->where('court_id', $courtId); // Apply the court_id filter if present
        })
        ->when($benchId, function ($query) use ($benchId) {
            $query->whereIn('court_id', function ($subQuery) use ($benchId) {
                // Fetch all district courts under the selected Temporary Bench
                $subQuery->select('id')
                    ->from('users')
                    ->where('parent_id', $benchId) // Temporary Bench has the parent_id as the bench_id
                    ->where('role_id', 5); // District Court
            });
        })
        ->when($citizenshipNumber, function ($query) use ($citizenshipNumber) {
            $query->where('citizenship_number', 'LIKE', '%' . $citizenshipNumber . '%'); // Add filter for citizenship_number
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
    
       
    
        // Fetch the district courts and temporary benches for the dropdowns
        $districtCourts = User::where('role_id', 5)
            ->when(Auth::user()->role_id == 5, function ($query) {
                $query->where('id', Auth::id()); // If role_id is 5, show only the user's district court
            })
            ->when(Auth::user()->role_id == 4, function ($query) {
                $query->where('parent_id', Auth::id()); // Temporary Bench: Show district courts related to this bench
            })
            ->when(Auth::user()->role_id == 3, function ($query) {
                // High Court: Show district courts related to this high court's parent bench
                $query->whereIn('parent_id', function ($subQuery) {
                    $subQuery->select('id')
                        ->from('users')
                        ->where('role_id', 4)
                        ->where('parent_id', Auth::id()); // Temporary Bench under the High Court
                });
            })
            ->get();
    
        $temporaryBenches = User::where('role_id', 4) // Temporary Bench
            ->when(Auth::user()->role_id == 3, function ($query) {
                // If role is High Court (role_id 3), show only the benches with parent_id matching the user's ID
                $query->where('parent_id', Auth::id());
            })
            ->get();
    
        // Fetch all High Courts for the dropdown (role_id 1 or 2 can see this)
        $highCourts = User::where('role_id', 3) // High Court
            ->get();
    
        $data['districtCourts'] = $districtCourts;
        $data['temporaryBenches'] = $temporaryBenches;
        $data['highCourts'] = $highCourts;
        $data['accusedSlide'] = $accusedSlide;
        $data['header_title'] = "Accuse Slide List";
    
        return view('supreme.accused_slide.list', $data);
    }


    public function edit($id)
    {
        // Check if user has permission to edit an Accused
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused Slide', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }
    
        // Fetch the accused record
        $accused = AccuseModel::getSingle($id);
        if (!$accused) {
            return redirect('supreme/accused_slide/list')->with('error', 'Accused not found.');
        }
    
        $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
        $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
        $data['cases'] = CaseModel::all();
    
        // Fetch the district courts based on user role
        $currentUserId = Auth::user()->id;
        $currentUserRoleId = Auth::user()->role_id;
    
        if ($currentUserRoleId == 5) {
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
        } else {
            // For other roles, show all District Courts
            $data['districtCourts'] = User::where('role_id', 5)->get();
            $data['selectedCourtId'] = null; // No default court_id selected
        }
    
    
        // Pass the accused and other necessary data into the view
        return view('supreme.accused_slide.edit', [
            'accused' => $accused,
            'categorys' => $data['categorys'],
            'subcategorys' => $data['subcategorys'],
            'cases' => $data['cases'],
            'districtCourts' => $data['districtCourts'],  // Pass district courts data
            'header_title' => 'Edit Accused',
        ]);
    }
    

    
public function getCasesByCourt(Request $request)
{
    if ($request->ajax()) {
        // Fetch cases related to the selected district court
        $cases = CaseModel::where('district_court_id', $request->district_court_id)->get();
        return response()->json(['cases' => $cases]);
    }
}

    
public function update($id, Request $request)
{
    // Check if the user has permission to edit an accused
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused Slide', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(403, 'Unauthorized action.');
    }

    // Find the accused by ID
    $accused = AccuseModel::find($id);
    if (!$accused) {
        return redirect('supreme/accused_slide/list')->with('error', 'Accused Slide not found.');
    }

    // Validate the request (Removed attachment & judgement_date validation)
    $validated = $request->validate([
        'case_id' => 'nullable|exists:case,id',
        'court_id' => 'nullable',
    ]);

    // Update the accused record
    $accused->update($validated);

    return redirect('supreme/accused_slide/list')->with('success', 'Accused Slide information has been updated successfully.');
}



    
}
