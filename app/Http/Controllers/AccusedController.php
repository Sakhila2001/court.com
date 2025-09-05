<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccuseModel;
use App\Models\District;
use Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\PermissionRoleModel;
use Illuminate\Support\Str;
use App\Models\Province;
use App\Models\Municipality;
use App\Models\CaseCategoryModel;
use App\Models\CaseSubCategoryModel;
use App\Models\CaseModel;
use App\Models\Ward;
use App\Models\User;
use App\Models\JudgeModel;
use App\Models\Nationality;
use App\Models\AccuseUpdateRequest;
use Illuminate\Support\Facades\DB;






class AccusedController extends Controller
{
 
    public function list()
{
    // Check if user has permission to view Accused
    $PermissionAccused = PermissionRoleModel::getPermission('Accused', Auth::user()->role_id);
    if (empty($PermissionAccused)) {
        abort(404);
    }

    $PermissionAdd = PermissionRoleModel::getPermission('Add Accused', Auth::user()->role_id);
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused', Auth::user()->role_id);
    $PermissionDelete = PermissionRoleModel::getPermission('Delete Accused', Auth::user()->role_id);
    $PermissionView = PermissionRoleModel::getPermission('View Accused', Auth::user()->role_id);

    $data['PermissionAdd'] = $PermissionAdd;
    $data['PermissionEdit'] = $PermissionEdit;
    $data['PermissionDelete'] = $PermissionDelete;
    $data['PermissionView'] = $PermissionView;

    // Get the court_id and bench_id filter from the request
    $courtId = request('court_id');
    $benchId = request('bench_id'); // This will be used for filtering temporary benches
    $citizenshipNumber = request('citizenship_number'); // Capture the citizenship_number filter


    // Fetch records based on role and hierarchy for accused list
    $accused = AccuseModel::when(!in_array(Auth::user()->role_id, [1, 2]), function ($query) {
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

    // Check for update requests for each case
    foreach ($accused as $accuse) {
        $accuse->hasUpdateRequest = DB::table('accuse_update_requests')
            ->where('accused_id', $accuse->id)
            ->exists();
    }

    // Fetch the district courts and temporary benches for the dropdowns
    $districtCourts = User::where('role_id', 5)
        ->when(Auth::user()->role_id == 5, function ($query) {
            $query->where('id', Auth::id()); // If role_id is 5, show only the user's district court
        })
        ->when(Auth::user()->role_id == 4, function ($query) {
            $query->where('parent_id', Auth::id()); // Temporary Bench: Show district courts related to this bench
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
    $data['accused'] = $accused;
    $data['header_title'] = "Accused List";

    return view('supreme.accused.list', $data);
}

    
    



    public function add()
{
    // Check if user has permission to add an Accused
    $PermissionAdd = PermissionRoleModel::getPermission('Add Accused', Auth::user()->role_id);
    if (empty($PermissionAdd)) {
        abort(404);
    }

    // Fetch all the data for the dropdowns
    $data['districts'] = District::all();
    $data['provinces'] = Province::all();
    $data['municipalities'] = Municipality::all();
    $data['wards'] = Ward::all();
    $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
    $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
    $data['cases'] = CaseModel::all();
    $data['nationalities'] = Nationality::all();
    $data['header_title'] = "Add Accused";

    // Fetch the district courts and judges based on user role
    $currentUserId = Auth::user()->id;
    $currentUserRoleId = Auth::user()->role_id;

    if ($currentUserRoleId == 5) {
        // If the user's role_id is 5 (District Court user), show their assigned district court only
        $districtCourt = User::find($currentUserId);
        if ($districtCourt) {
            $data['districtCourts'] = [$districtCourt]; // Pass the logged-in user's district court
            $data['selectedCourtId'] = $districtCourt->district_court_id; // Automatically assign the district court ID

            // Fetch judges belonging to the same district court
            $data['judges'] = JudgeModel::where('district_court_id', $districtCourt->district_court_id)
                                         ->where('status', 0) // Active judges
                                         ->get();
        } else {
            $data['districtCourts'] = []; // No district court found for the user
            $data['selectedCourtId'] = null;
            $data['judges'] = []; // No judges
        }
    } elseif ($currentUserRoleId == 4) {
        // Temporary Bench user can see district courts where parent_id matches their user ID
        $data['districtCourts'] = User::where('role_id', 5)
            ->where('parent_id', $currentUserId) // District Court's parent_id matches the Temporary Bench user's ID
            ->get();
        $data['selectedCourtId'] = null; // No default court_id selected

        // Fetch active judges for those district courts
        $data['judges'] = JudgeModel::whereIn('district_court_id', $data['districtCourts']->pluck('district_court_id'))
                                     ->where('status', 0) // Active judges
                                     ->get();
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

        // Fetch active judges for those district courts
        $data['judges'] = JudgeModel::whereIn('district_court_id', $data['districtCourts']->pluck('district_court_id'))
                                     ->where('status', 0) // Active judges
                                     ->get();
    } else {
        // For other roles, show all District Courts (modify as needed)
        $data['districtCourts'] = User::where('role_id', 5)->get();
        $data['selectedCourtId'] = null; // No default court_id selected

        // Fetch all active judges
        $data['judges'] = JudgeModel::where('status', 0)->get();
    }

    // Pass the data to the view
    return view('supreme.accused.add', $data);
}

public function getCasesByCourt(Request $request)
{
    if ($request->ajax()) {
       
        $cases = CaseModel::where('district_court_id', $request->district_court_id)->get();
        return response()->json(['cases' => $cases]);
    }
}

public function insert(Request $request)
{
    // Check if the user has permission
    $PermissionAdd = PermissionRoleModel::getPermission('Add Accused', Auth::user()->role_id);
    if (empty($PermissionAdd)) {
        abort(404);
    }

    // Validate request
    $validated = $request->validate([
        'name' => 'nullable|string|max:255',
        'mname' => 'nullable|string|max:255',
        'lname' => 'nullable|string|max:255',
        'date_of_birth' => 'nullable|date',
        'date_of_birth_in_bs' => 'nullable|date',
        'age' => 'nullable|integer',
        'gender' => 'nullable|integer|in:0,1,2',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:15',
        'marital_status' => 'nullable|integer|in:0,1,2,3,4',
        'occupation' => 'nullable|string|max:255',
        'nin' => 'nullable|integer',
        'citizenship_number' => 'nullable|string|max:50',
        'date_of_citizenship_issue' => 'nullable|date',
        'place_of_citizenship_issue' => 'nullable|string|max:255',
        'passport_number' => 'nullable|string|max:50',
        'license_number' => 'nullable|string|max:50',
        'citizenship_number_frontpic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'citizenship_number_backpic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'nin_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'father_name' => 'nullable|string|max:255',
        'father_mname' => 'nullable|string|max:255',
        'father_lname' => 'nullable|string|max:255',
        'father_citizenship_number' => 'nullable|string|max:20',
        'father_nin' => 'nullable|integer',
        'mother_name' => 'nullable|string|max:255',
        'mother_mname' => 'nullable|string|max:255',
        'mother_lname' => 'nullable|string|max:255',
        'mother_citizenship_number' => 'nullable|string|max:20',
        'mother_nin' => 'nullable|integer',
        'spouse_gender' => 'nullable|integer',
        'spouse_name' => 'nullable|string|max:255',
        'spouse_citizenship_number' => 'nullable|string|max:20',
        'spouse_nin' => 'nullable|integer',
        'accused_permanent_phone' => 'nullable|string|max:15',
        'accused_permanent_email' => 'nullable|email|max:255',
        'accused_permanent_landmark' => 'nullable|string|max:15',
        'accused_permanent_street' => 'nullable|string|max:15',
        'accused_permanent_ward' => 'required|string|max:255',
        'accused_permanent_province' => 'required|string|max:255',
        'accused_permanent_district' => 'required|string|max:255',
        'accused_permanent_municipality' => 'required|string|max:255',
        'accused_temporary_phone' => 'nullable|string|max:15',
        'accused_temporary_email' => 'nullable|email|max:255',
        'accused_temporary_landmark' => 'nullable|string|max:255',
        'accused_temporary_street' => 'nullable|string|max:255',
        'accused_temporary_ward' => 'nullable|string|max:255',
        'accused_temporary_province' => 'nullable|string|max:255',
        'accused_temporary_district' => 'nullable|string|max:255',
        'accused_temporary_municipality' => 'nullable|string|max:255',
        'blood_group' => 'nullable|string|max:255',
        'nationality' => 'nullable|integer',
        'under_age_verification' => 'nullable|integer',
        'date_of_nin_issue' => 'nullable|string|max:255',
        'name_of_citizenship_issuing_office' => 'nullable|string|max:255',
        'birth_certificate_no' => 'nullable|string|max:255',
        'date_of_birth_certificate_issue' => 'nullable|string|max:255',
        'pan_no' => 'nullable|string|max:255',
        'birth_certificate_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    'case_id' => 'nullable|exists:case,id',
        'file' => 'nullable|mimes:pdf,csv,xls,xlsx,doc,docx|max:2048',
        'court_id' => 'nullable',
    'district_judge_id' => 'nullable',
    ]);
// Automatically set court_id to the user's id if role_id is 5

    // Handle other file uploads
    $uploadPaths = [
        'profile_pic' => 'profiles',
        'citizenship_number_frontpic' => 'citizenships/front',
        'citizenship_number_backpic' => 'citizenships/back',
        'nin_pic' => 'nins',
        'birth_certificate_pic' => 'birthCertificatePics',
    ];

    foreach ($uploadPaths as $field => $path) {
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $filename = strtolower(date('Ymdhis') . Str::random(20)) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($path, $filename, 'public');
            $validated[$field] = $filePath;
        }
    }

    // Create a new Accused instance
    $accused = new AccuseModel();
    $accused->fill($validated);


    if ($request->hasFile('file')) {
        $uploadedFile = $request->file('file');

        // Generate unique file name
        $fileName = time() . '.' . $uploadedFile->extension();
        $fileOriginalName = $uploadedFile->getClientOriginalName();

        // Move file to public/uploads directory
        $uploadedFile->move(public_path('uploads'), $fileName);

        // Update file details in the case record
        $accused->file_name = $fileName;
        $accused->file_original_name = $fileOriginalName;
    }
    $accused->created_by = Auth::user()->id;
    $accused->save();

    return redirect('supreme/accused/list')->with('success', 'Accused information has been added successfully.');
}

    
    

    public function view($id)
{
    // Check if the user has permission to view an Accused
    $PermissionView = PermissionRoleModel::getPermission('View Accused', Auth::user()->role_id);
    if (empty($PermissionView)) {
        abort(404);
    }

    // Fetch the accused record
    $accused = AccuseModel::getSingle($id);
    if (!$accused) {
        return redirect('supreme/accused/list')->with('error', 'Accused not found.');
    }

    // Fetch additional data for the view
    $data['districts'] = District::all();
    $data['provinces'] = Province::all();
    $data['municipalities'] = Municipality::all();
    $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
    $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
    $data['cases'] = CaseModel::all();
    $data['wards'] = Ward::all(); // Add Wards data
    $data['nationalities'] = Nationality::all();

    // Pass the data to the view
    return view('supreme.accused.view', [
        'accused' => $accused,
        'districts' => $data['districts'],
        'provinces' => $data['provinces'],
        'municipalities' => $data['municipalities'],
        'categorys' => $data['categorys'],
        'subcategorys' => $data['subcategorys'],
        'cases' => $data['cases'],
        'wards' => $data['wards'],  // Add wards to the data
        'header_title' => 'View Accused Details',
    ]);
}

    
    public function edit($id)
{
    // Check if user has permission to edit an Accused
    $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(404);
    }

    // Fetch the accused record
    $accused = AccuseModel::getSingle($id);
    if (!$accused) {
        return redirect('supreme/accused/list')->with('error', 'Accused not found.');
    }

    // Fetch all required data for the form
    $data['districts'] = District::all();
    $data['provinces'] = Province::all();
    $data['municipalities'] = Municipality::all();
    $data['wards'] = Ward::all();
    $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
    $data['subcategorys'] = CaseSubCategoryModel::where('status', 0)->get();
    $data['nationalities'] = Nationality::all();
    $data['cases'] = CaseModel::all();

    // Fetch district courts (role_id=5) and judges based on the accused's court_id
    $districtCourts = User::where('role_id', 5)->get();  // Fetch district courts (role_id = 5)
    $judges = JudgeModel::where('district_court_id', $accused->court_id)->get();  // Fetch judges based on current court

    // Pass the accused and other necessary data into the view
    return view('supreme.accused.edit', [
        'accused' => $accused,
        'districts' => $data['districts'],
        'provinces' => $data['provinces'],
        'municipalities' => $data['municipalities'],
        'nationalities' => $data['nationalities'],
        'wards' => $data['wards'],
        'categorys' => $data['categorys'],
        'subcategorys' => $data['subcategorys'],
        'cases' => $data['cases'],
        'districtCourts' => $districtCourts,  // Pass district courts data
        'judges' => $judges,  // Pass judges data
        'header_title' => 'Edit Accused',
        
        // Ensure old values are passed for address fields (permanent and temporary addresses)
        'old_province' => old('accused_permanent_province', $accused->accused_permanent_province),
        'old_district' => old('accused_permanent_district', $accused->accused_permanent_district),
        'old_municipality' => old('accused_permanent_municipality', $accused->accused_permanent_municipality),
        'old_ward' => old('accused_permanent_ward', $accused->accused_permanent_ward),
        'old_house_no' => old('accused_permanent_house_no', $accused->accused_permanent_house_no),
        
        'old_temporary_province' => old('accused_temporary_province', $accused->accused_temporary_province),
        'old_temporary_district' => old('accused_temporary_district', $accused->accused_temporary_district),
        'old_temporary_municipality' => old('accused_temporary_municipality', $accused->accused_temporary_municipality),
        'old_temporary_ward' => old('accused_temporary_ward', $accused->accused_temporary_ward),
        'old_temporary_house_no' => old('accused_temporary_house_no', $accused->accused_temporary_house_no),
    ]);
}


    public function update($id, Request $request)
    {
        // Check if the user has permission to edit an accused
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Accused', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(403, 'Unauthorized action.');
        }
    
        // Find the accused by ID
        $accused = AccuseModel::find($id);
        if (!$accused) {
            return redirect('supreme/accused/list')->with('error', 'Accused not found.');
        }
    
        // Validate the request
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'date_of_birth_in_bs' => 'nullable|date',
            'age' => 'nullable|integer',
            'gender' => 'nullable|integer|in:0,1,2',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
            'marital_status' => 'nullable|integer|in:0,1,2,3,4',
            'occupation' => 'nullable|string|max:255',
            'nin' => 'nullable|integer',
            'citizenship_number' => 'nullable|string|max:50',
            'date_of_citizenship_issue' => 'nullable|date',
            'place_of_citizenship_issue' => 'nullable|string|max:255',
            'passport_number' => 'nullable|string|max:50',
            'license_number' => 'nullable|string|max:50',
            'citizenship_number_frontpic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'citizenship_number_backpic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nin_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'father_name' => 'nullable|string|max:255',
            'father_mname' => 'nullable|string|max:255',
            'father_lname' => 'nullable|string|max:255',
            'father_citizenship_number' => 'nullable|string|max:20',
            'father_nin' => 'nullable|integer',
            'mother_name' => 'nullable|string|max:255',
            'mother_mname' => 'nullable|string|max:255',
            'mother_lname' => 'nullable|string|max:255',
            'mother_citizenship_number' => 'nullable|string|max:20',
            'mother_nin' => 'nullable|integer',
            'spouse_gender' => 'nullable|integer',
            'spouse_name' => 'nullable|string|max:255',
            'spouse_citizenship_number' => 'nullable|string|max:20',
            'spouse_nin' => 'nullable|integer',
            'accused_permanent_phone' => 'nullable|string|max:15',
            'accused_permanent_email' => 'nullable|email|max:255',
            'accused_permanent_landmark' => 'nullable|string|max:15',
            'accused_permanent_street' => 'nullable|string|max:15',
            'accused_permanent_ward' => 'required|string|max:255',
            'accused_permanent_province' => 'required|string|max:255',
            'accused_permanent_district' => 'required|string|max:255',
            'accused_permanent_municipality' => 'required|string|max:255',
            'accused_temporary_phone' => 'nullable|string|max:15',
            'accused_temporary_email' => 'nullable|email|max:255',
            'accused_temporary_landmark' => 'nullable|string|max:255',
            'accused_temporary_street' => 'nullable|string|max:255',
            'accused_temporary_ward' => 'nullable|string|max:255',
            'accused_temporary_province' => 'nullable|string|max:255',
            'accused_temporary_district' => 'nullable|string|max:255',
            'accused_temporary_municipality' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:255',
            'nationality' => 'nullable|integer',
            'under_age_verification' => 'nullable|integer',
            'date_of_nin_issue' => 'nullable|string|max:255',
            'name_of_citizenship_issuing_office' => 'nullable|string|max:255',
            'birth_certificate_no' => 'nullable|string|max:255',
            'date_of_birth_certificate_issue' => 'nullable|string|max:255',
            'pan_no' => 'nullable|string|max:255',
            'birth_certificate_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'case_id' => 'nullable|exists:case,id',
            'file' => 'nullable|mimes:pdf,csv,xls,xlsx,doc,docx|max:2048',
            'court_id' => 'nullable',
        'district_judge_id' => 'nullable',
            'status' => 'nullable|integer|in:0,1,2,3',
        ]);
    
      // Handle file uploads (similar to insert method)
    if ($request->hasFile('file')) {
        $uploadedFile = $request->file('file');

        // Generate a unique file name
        $fileName = time() . '.' . $uploadedFile->extension();
        $fileOriginalName = $uploadedFile->getClientOriginalName();

        // Move the file to public/uploads directory
        $uploadedFile->move(public_path('uploads'), $fileName);

        // Update the file details in the accused record
        $accused->file_name = $fileName;
        $accused->file_original_name = $fileOriginalName;
    }
    
       // Handle image uploads for specific fields
    $imageFields = [
        'profile_pic' => 'profiles',
        'citizenship_number_frontpic' => 'citizenships/front',
        'citizenship_number_backpic' => 'citizenships/back',
        'nin_pic' => 'nins',
        'birth_certificate_pic' => 'birthCertificatePics',

    ];
    
    foreach ($imageFields as $field => $directory) {
        if ($request->hasFile($field)) {
            // Remove the old file if it exists
            if (!empty($accused->$field)) {
                $oldFilePath = storage_path('app/public/' . $accused->$field);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $file = $request->file($field);
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs($directory, $filename, 'public');
            $validated[$field] = $filePath;
        }
    }
    
        // Update province, district, municipality, and ward fields
        $accused->accused_permanent_province = $validated['accused_permanent_province'] ?? $accused->accused_permanent_province;
        $accused->accused_permanent_district = $validated['accused_permanent_district'] ?? $accused->accused_permanent_district;
        $accused->accused_permanent_municipality = $validated['accused_permanent_municipality'] ?? $accused->accused_permanent_municipality;
        $accused->accused_permanent_ward = $validated['accused_permanent_ward'] ?? $accused->accused_permanent_ward;
    
        $accused->accused_temporary_province = $validated['accused_temporary_province'] ?? $accused->accused_temporary_province;
        $accused->accused_temporary_district = $validated['accused_temporary_district'] ?? $accused->accused_temporary_district;
        $accused->accused_temporary_municipality = $validated['accused_temporary_municipality'] ?? $accused->accused_temporary_municipality;
        $accused->accused_temporary_ward = $validated['accused_temporary_ward'] ?? $accused->accused_temporary_ward;
    
        // Update other fields
        $accused->update($validated);
    
        return redirect('supreme/accused/list')->with('success', 'Accused information has been updated successfully.');
    }
    
    public function getDistrictsByProvince(Request $request)
    {
        $districts = District::where('province_id', $request->province_id)->get();
        return response()->json(['districts' => $districts]);
    }
    
    public function getMunicipalitiesByDistrict(Request $request)
    {
        $municipalities = Municipality::where('district_id', $request->district_id)->get();
        return response()->json(['municipalities' => $municipalities]);
    }
    
    public function getWardsByMunicipality(Request $request)
    {
        $wards = Ward::where('municipality_id', $request->municipality_id)->get();
        return response()->json(['wards' => $wards]);
    }
    


    public function delete($id)
    {
        // Check if user has permission to delete a Accused
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Accused', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }

        $user = AccuseModel::getSingle($id); // Retrieve the user record
        if ($user) {
            $user->delete(); // Delete the user
            return redirect('supreme/accused/list')->with('success', 'Accused Information successfully deleted');
        }
        return redirect('supreme/accused/list')->with('error', 'Accused not found');
    }

   


 

public function showUpdateRequestForm($id)
{
    $accused = AccuseModel::findOrFail($id);

    return view('supreme.accused.update_request', compact('accused'));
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
            $path = $file->storeAs('accused_updates', $filename, 'public');
            $uploadedFiles[] = $path;
        }
    }

    // Save the update request
    AccuseUpdateRequest::create([
        'accused_id' => $id,
        'update_title' => $validated['update_title'],
        'update_request_details' => $validated['details'],
        'update_request_attachments' => json_encode($uploadedFiles), // Encode as JSON
        'update_requested_by' => Auth::id(),
        'update_requested_at' => now(),
        'update_request_status' => 0, // Pending
    ]);

    // Redirect to the view where the requests are shown
    return redirect()->route('accused.view_update_request', $id)
                     ->with('success', 'Update request has been submitted successfully.');
}
public function viewUpdateRequests($accusedId)
{
    $accused = AccuseModel::findOrFail($accusedId);

    // Fetch the latest update request (if any)
    $latestUpdateRequest = $accused->updateRequests()->latest()->first();

    // Decode attachments for the latest request (if it exists)
    if ($latestUpdateRequest) {
        $latestUpdateRequest->attachments = json_decode($latestUpdateRequest->update_request_attachments, true);
    }

    // Fetch all previous update requests
    $updateRequests = $accused->updateRequests()->get();

    return view('supreme.accused.view_update_request', compact('latestUpdateRequest', 'updateRequests', 'accused'));
}


    public function viewSingleUpdateRequest($requestId)
{
    // Fetch the requested update
    $updateRequest = AccuseUpdateRequest::findOrFail($requestId);

    // Decode attachments (if stored as JSON)
    $updateRequest->attachments = json_decode($updateRequest->update_request_attachments, true);

    return view('supreme.accused.single_update_request', compact('updateRequest'));
}

public function updateRequestStatus(Request $request, $requestId)
{
// Fetch the update request by ID
$updateRequest = AccuseUpdateRequest::findOrFail($requestId);

// Validate the request input
$request->validate([
    'update_request_status' => 'required|in:0,1,2',
]);

// Update the status of the request
$updateRequest->update_request_status = $request->input('update_request_status');
$updateRequest->save();

// Redirect back with a success message
return redirect()->route('accused.view_single_update_request', $requestId)
                 ->with('success', 'Request status updated successfully.');
}

public function updateStatus(Request $request, $id)
{
// Validate the incoming request
$request->validate([
    'update_request_status' => 'required|in:0,1,2',
]);

// Find the update request by ID
$updateRequest = AccuseUpdateRequest::findOrFail($id);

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
