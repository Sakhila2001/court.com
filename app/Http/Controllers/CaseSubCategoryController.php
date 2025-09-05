<?php

namespace App\Http\Controllers;

use App\Models\CaseSubCategoryModel;
use App\Models\CaseSubCategoryUpdateRequest;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\PermissionRoleModel;
use App\Models\CaseCategoryModel;
use Illuminate\Support\Facades\Auth;

class CaseSubCategoryController extends Controller
{
    public function list()
    {
        // Check if user has permission to view Case
        $PermissionCase = PermissionRoleModel::getPermission('Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionCase)) {
            abort(404);
        }

        $PermissionAdd = PermissionRoleModel::getPermission('Add Case Sub Category', Auth::user()->role_id);
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Sub Category', Auth::user()->role_id);
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Case Sub Category', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Case Sub Category', Auth::user()->role_id);

        $data['PermissionAdd'] = $PermissionAdd;
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionDelete'] = $PermissionDelete;
        $data['PermissionView'] = $PermissionView;

        // Fetch all case categories
        $caseSubCategories = CaseSubCategoryModel::paginate(10);
    
        // Check for update requests for each case category
        foreach ($caseSubCategories as $caseSubCategory) {
            $caseSubCategory->hasUpdateRequest = DB::table('case_sub_category_update_requests')
                    ->where('case_subcategory_id', $caseSubCategory->id)
                    ->exists();

        }
    
        $data['getRecord'] = $caseSubCategories; // Pass the case categories with the update request flag

        $data['header_title'] = "Case Sub Category List";

        return view('supreme.case_subcategory.list', $data);
    }

    public function add()
    {
        // Check if user has permission to add a Case
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }
        $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
        $data['header_title'] = "Add Case Sub Category";

        return view('supreme.case_subcategory.add', $data);
    }

    public function insert(Request $request)
    {
        // Check if user has permission to add a Case
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionAdd)) {
            abort(404);
        }

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'case_category_id' => 'required|integer',
        ]);

        // Create Case Sub Category
        $case = new CaseSubCategoryModel;

        $case->name = $request->name;
        $case->status = $request->status;
        $case->case_category_id = $request->case_category_id;
        $case->created_by = Auth::user()->id;

        $case->save();

        return redirect('supreme/case_subcategory/list')->with('success', 'Case Sub Category Successfully Created');
    }
    public function view($id)
    {
        // Check if the user has permission to view a Case Sub Category
        $PermissionView = PermissionRoleModel::getPermission('View Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionView)) {
            abort(404);
        }
    
        // Fetch the record with its category relationship
        $record = CaseSubCategoryModel::with('caseCategory')->findOrFail($id);
    
        return view('supreme.case_subcategory.view', compact('record'));
    }
    
    
    public function edit($id)
    {
        // Check if user has permission to edit a Case Sub Category
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }
        $data['getRecord'] = CaseSubCategoryModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['categorys'] = CaseCategoryModel::where('status', 0)->get();
            $data['header_title'] = "Edit Case Sub Category";
            return view('supreme.case_subcategory.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        // Check if user has permission to edit a Case Sub Category
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }

        // Validate the input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'case_category_id' => 'required|integer',
        ]);

        // Retrieve the Case Sub Category record
        $case = CaseSubCategoryModel::getSingle($id);
        if (!$case) {
            return redirect('supreme/case_subcategory/list')->with('error', 'Case Sub Category not found.');
        }

        $case->name = $request->name;
        $case->status = $request->status;
        $case->case_category_id = $request->case_category_id;
        $case->save();

        return redirect('supreme/case_subcategory/list')->with('success', 'Case Sub Category successfully updated');
    }
    public function delete($id)
    {
        // Check if user has permission to delete
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Case Sub Category', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }
    
        // Retrieve the record
        $case = CaseSubCategoryModel::getSingle($id); // Get Case Category
    
        if ($case) {
            // Soft delete without updating updated_at
            $case->deleteWithoutUpdatingTimestamps();
            return redirect('supreme/case_subcategory/list')->with('success', 'Case Sub Category successfully deleted');
        }
    
        return redirect('supreme/case_subcategory/list')->with('error', 'Case Sub Category not found');
    }
    
   
    public function showUpdateRequestForm($id)
    {
        $caseSubCategory = CaseSubCategoryModel::findOrFail($id);
    
        return view('supreme.case_subcategory.update_request', compact('caseSubCategory'));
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
                $path = $file->storeAs('case_subcategory_updates', $filename, 'public');
                $uploadedFiles[] = $path;
            }
        }
    
        // Save the update request
        CaseSubCategoryUpdateRequest::create([
            'case_subcategory_id' => $id,
            'update_title' => $validated['update_title'],
            'update_request_details' => $validated['details'],
            'update_request_attachments' => json_encode($uploadedFiles), // Encode as JSON
            'update_requested_by' => Auth::id(),
            'update_requested_at' => now(),
            'update_request_status' => 0, // Pending
        ]);
    
        // Redirect to the view where the requests are shown
        return redirect()->route('case_subcategory.view_update_request', $id)
                         ->with('success', 'Update request has been submitted successfully.');
    }
    public function viewUpdateRequests($caseSubCategoryId)
{
    $caseSubCategory = CaseSubCategoryModel::findOrFail($caseSubCategoryId);

    // Fetch the latest update request (if any)
    $latestUpdateRequest = $caseSubCategory->updateRequests()->latest()->first();

    // Decode attachments for the latest request (if it exists)
    if ($latestUpdateRequest) {
        $latestUpdateRequest->attachments = json_decode($latestUpdateRequest->update_request_attachments, true);
    }

    // Fetch all previous update requests
    $updateRequests = $caseSubCategory->updateRequests()->get();

    return view('supreme.case_subcategory.view_update_request', compact('latestUpdateRequest', 'updateRequests', 'caseSubCategory'));
}


    public function viewSingleUpdateRequest($requestId)
{
    // Fetch the requested update
    $updateRequest = CaseSubCategoryUpdateRequest::findOrFail($requestId);

    // Decode attachments (if stored as JSON)
    $updateRequest->attachments = json_decode($updateRequest->update_request_attachments, true);

    return view('supreme.case_subcategory.single_update_request', compact('updateRequest'));
}

public function updateRequestStatus(Request $request, $requestId)
{
    // Fetch the update request by ID
    $updateRequest = CaseSubCategoryUpdateRequest::findOrFail($requestId);

    // Validate the request input
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);

    // Update the status of the request
    $updateRequest->update_request_status = $request->input('update_request_status');
    $updateRequest->save();

    // Redirect back with a success message
    return redirect()->route('case_subcategory.view_single_update_request', $requestId)
                     ->with('success', 'Request status updated successfully.');
}

public function updateStatus(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);

    // Find the update request by ID
    $updateRequest = CaseSubCategoryUpdateRequest::findOrFail($id);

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
