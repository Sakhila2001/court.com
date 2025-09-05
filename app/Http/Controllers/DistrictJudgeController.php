<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DistrictJudgeModel;
use App\Models\JudgeModel;
use App\Models\PermissionRoleModel;
use App\Models\District;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DistrictJudgeController extends Controller
{
    public function list()
    {
        // Check permission
        $PermissionJudge = PermissionRoleModel::getPermission('District Judge', Auth::user()->role_id);
        if (empty($PermissionJudge)) {
            abort(403, 'Unauthorized action.');
        }
    
        $data = [
            'PermissionAdd' => PermissionRoleModel::getPermission('Add District Judge', Auth::user()->role_id),
            'PermissionEdit' => PermissionRoleModel::getPermission('Edit District Judge', Auth::user()->role_id),
            'PermissionDelete' => PermissionRoleModel::getPermission('Delete District Judge', Auth::user()->role_id),
            'getRecord' => DistrictJudgeModel::with('court') // Load court relationship
                ->whereNotNull('name')
                ->whereNotNull('district_court_id')
                ->paginate(10)
                ->through(function ($record) {
                    $judgeIds = json_decode($record->judge_id, true);
                    $record->judges = is_array($judgeIds) && !empty($judgeIds)
                        ? JudgeModel::whereIn('id', $judgeIds)->get()
                        : collect();
    
                    // Collect profile picture URLs for each judge
                    $record->judge_pics = $record->judges->map(function ($judge) {
                        return $judge->profile_pic && file_exists(storage_path('app/public/' . $judge->profile_pic))
                            ? asset('storage/app/public/' . $judge->profile_pic)
                            : null;
                    });
    
                    return $record;
                }),
            'header_title' => "District Judge List",
        ];
    
        return view('supreme.district_judge.list', $data);
    }
    

    public function add(Request $request)
{
    // Check permission
    $PermissionAdd = PermissionRoleModel::getPermission('Add District Judge', Auth::user()->role_id);
    if (empty($PermissionAdd)) {
        abort(403, 'Unauthorized action.');
    }

    // Get all judges and courts
    $courts = User::where('role_id', 5)->get(); // Get users with the 'court' role

    // Filter judges based on district court selection (if any)
    $judges = JudgeModel::whereIn('status', [1, 3, 4]);

    // If a district court is selected, filter judges by district_court_id
    if ($request->has('district_court_id')) {
        $judges = $judges->where('district_court_id', $request->district_court_id);
    }

    // Get the judges and pass the data to the view
    $judges = $judges->get();

    $data = [
        'header_title' => "Add District Judge",
        'judges' => $judges,
        'courts' => $courts, // Get courts for selection
    ];

    return view('supreme.district_judge.add', $data);
}
public function getJudgesByCourt(Request $request)
{
    $districtCourtId = $request->district_court_id;

    // Get judges belonging to the selected district court
    $judges = JudgeModel::where('district_court_id', $districtCourtId)
        ->whereIn('status', [1, 3, 4])
        ->get();

    // Return the judges as JSON
    return response()->json([
        'success' => true,
        'judges' => $judges->map(function ($judge) {
            return [
                'id' => $judge->id,
                'name' => $judge->first_name . ' ' . $judge->middle_name . ' ' . $judge->last_name,
            ];
        })
    ]);
}


   
    public function insert(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'district_court_id' => 'required|exists:users,id',
            'judge_id' => 'required|array',
            'judge_id.*' => 'exists:judge,id',
            'status' => 'required|in:0,1',
        ]);
    
        // Create a new District Judge record
        $districtJudge = new DistrictJudgeModel();
        $districtJudge->name = $request->name;
        $districtJudge->district_court_id = $request->district_court_id;
        $districtJudge->judge_id = json_encode($request->judge_id); // Store as JSON
        $districtJudge->status = $request->status;
        $districtJudge->save();
    
        return redirect('supreme/district_judge/list')->with('success', 'District Judge successfully added.');
    }
    public function edit($id)
{
    // Check permission
    $PermissionEdit = PermissionRoleModel::getPermission('Edit District Judge', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(403, 'Unauthorized action.');
    }

    // Fetch the District Judge record
    $getRecord = DistrictJudgeModel::find($id);
    if (!$getRecord) {
        return redirect('supreme/district_judge/list')->with('error', 'District Judge not found.');
    }

    // Get all judges and courts
    // Get the judges based on the selected district_court_id (same logic as in AJAX call)
    $judges = JudgeModel::where('district_court_id', $getRecord->district_court_id)
                        ->whereIn('status', [1, 3, 4]) // Filter by active or appropriate status judges
                        ->get();
    $courts = User::where('role_id', 5)->get(); // Get users with the 'court' role

    $data = [
        'header_title' => "Edit District Judge",
        'judges' => $judges,
        'courts' => $courts,
        'getRecord' => $getRecord, // Existing record to be edited
    ];
    
    return view('supreme.district_judge.edit', $data);
}

    
public function update($id, Request $request)
{
    // Check permission
    $PermissionEdit = PermissionRoleModel::getPermission('Edit District Judge', Auth::user()->role_id);
    if (empty($PermissionEdit)) {
        abort(403, 'Unauthorized action.');
    }

    // Validate the incoming request
    $request->validate([
        'name' => 'required|string|max:255',
        'district_court_id' => 'required|exists:users,id',
        'judge_id' => 'required|array',
        'judge_id.*' => 'exists:judge,id',
        'status' => 'required|in:0,1',
    ]);

    // Fetch the District Judge record
    $districtJudge = DistrictJudgeModel::find($id);
    if (!$districtJudge) {
        return redirect('supreme/district_judge/list')->with('error', 'District Judge not found.');
    }

    // Update the record
    $districtJudge->name = $request->name;
    $districtJudge->district_court_id = $request->district_court_id;
    $districtJudge->judge_id = json_encode($request->judge_id); // Store as JSON
    $districtJudge->status = $request->status;
    $districtJudge->save();

    return redirect('supreme/district_judge/list')->with('success', 'District Judge successfully updated.');
}

    

    public function delete($id)
    {

        // Check if user has permission to delete a Judge
        $PermissionDelete = PermissionRoleModel::getPermission('Delete District Judge', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }
        // Check if user has permission to delete a user


        $districtjudge = DistrictJudgeModel::find($id); // Retrieve the user record
        if ($districtjudge) {
            $districtjudge->delete(); // Delete the user
            return redirect('supreme/district_judge/list')->with('success', 'District Judge successfully deleted.');
        }
        return redirect('supreme/district_judge/list')->with('error', 'District Judge not found.');
    }
}