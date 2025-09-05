<?php

namespace App\Http\Controllers;

use App\Models\CaseCategoryModel;
use Illuminate\Http\Request;
use App\Models\PermissionRoleModel;
use App\Models\CaseCategoryUpdateRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\RequestApprovedNotification;
use Illuminate\Support\Facades\DB;



class CaseCategoryController extends Controller
{
    public function list()
    {
        // Check if user has permission to view Case
        $PermissionCase = PermissionRoleModel::getPermission('Case Category', Auth::user()->role_id);
        if (empty($PermissionCase)) {
            abort(404);
        }
    
        $PermissionAdd = PermissionRoleModel::getPermission('Add Case Category', Auth::user()->role_id);
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Category', Auth::user()->role_id);
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Case Category', Auth::user()->role_id);
        $PermissionView = PermissionRoleModel::getPermission('View Case Category', Auth::user()->role_id);
        $PermissionRequest = PermissionRoleModel::getPermission('Update Request Case Category', Auth::user()->role_id);
    
        $data['PermissionAdd'] = $PermissionAdd;
        $data['PermissionEdit'] = $PermissionEdit;
        $data['PermissionDelete'] = $PermissionDelete;
        $data['PermissionView'] = $PermissionView;
        $data['PermissionRequest'] = $PermissionRequest;
    
        // Fetch all case categories
        $caseCategories = CaseCategoryModel::paginate(10);
    
        // Check for update requests for each case category
        foreach ($caseCategories as $caseCategory) {
            $caseCategory->hasUpdateRequest = DB::table('case_category_update_requests')
                ->where('case_category_id', $caseCategory->id)
                ->exists();
        }
    
        $data['getRecord'] = $caseCategories; // Pass the case categories with the update request flag
        $data['header_title'] = "Case Category List";
    
        return view('supreme.case_category.list', $data);
    }
    public function add()
    {
         // Check if user has permission to add a Case
         $PermissionAdd = PermissionRoleModel::getPermission('Add Case Category', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }

        return view('supreme.case_category.add');
    }

    public function insert(Request $request)
    {
        
         // Check if user has permission to add a Case
         $PermissionAdd = PermissionRoleModel::getPermission('Add Case Category', Auth::user()->role_id);
         if (empty($PermissionAdd)) {
             abort(404);
         }

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        // Create Case Category
        $case = new CaseCategoryModel;

        $case->name = $request->name;
        $case->status = $request->status;
        $case->created_by = Auth::user()->id;
        $case->save();

         
    
            return redirect('supreme/case_category/list')->with('success', 'Case Category Successfully Created');
    }


    public function view($id)
{

     // Check if user has permission to add a Case
     $PermissionView = PermissionRoleModel::getPermission('View Case Category', Auth::user()->role_id);
     if (empty($PermissionView)) {
         abort(404);
     }
    // Fetch the case category by its ID
    $caseCategory = CaseCategoryModel::find($id);
    
    // If not found, redirect back with an error message
    if (!$caseCategory) {
        return redirect()->back()->with('error', 'Case category not found.');
    }
    
    // Return the view with the case category details
    return view('supreme.case_category.view', compact('caseCategory'));
}

    public function edit($id)
    {


         // Check if user has permission to edit a High Court
         $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Category', Auth::user()->role_id);
         if (empty($PermissionEdit)) {
             abort(404);
         }
         $data['getRecord'] = CaseCategoryModel::getSingle($id);
         if(!empty($data['getRecord'])){
             $data['header_title'] = "Edit Case Category";
             return view('supreme.case_category.edit', $data);
         }else{
             abort(404);
 
         }
    }



    public function update($id, Request $request)
    {
        // Check if user has permission to edit a Judge
        $PermissionEdit = PermissionRoleModel::getPermission('Edit Case Category', Auth::user()->role_id);
        if (empty($PermissionEdit)) {
            abort(404);
        }

        // Validate the input
        $validated = $request->validate([
           'name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        // Retrieve the Judge record
        $case = CaseCategoryModel::getSingle($id);
        if (!$case) {
            return redirect('supreme/case_category/list')->with('error', 'Case Category not found.');
        }

        $case->name = $request->name;
        $case->status = $request->status;
        $case->save();
     

        // Save the updated Judge record
        $case->save();

        return redirect('supreme/case_category/list')->with('success', 'Case Category successfully updated');
    }

    public function delete($id)
    {
        // Check if user has permission to delete
        $PermissionDelete = PermissionRoleModel::getPermission('Delete Case Category', Auth::user()->role_id);
        if (empty($PermissionDelete)) {
            abort(404);
        }
    
        // Retrieve the record
        $case = CaseCategoryModel::getSingle($id); // Get Case Category
    
        if ($case) {
            // Soft delete without updating updated_at
            $case->deleteWithoutUpdatingTimestamps();
            return redirect('supreme/case_category/list')->with('success', 'Case Category successfully deleted');
        }
    
        return redirect('supreme/case_category/list')->with('error', 'Case Category not found');
    }
    
    
    

    public function showUpdateRequestForm($id)
    {
        $caseCategory = CaseCategoryModel::findOrFail($id);
    
        return view('supreme.case_category.update_request', compact('caseCategory'));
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
                $path = $file->storeAs('case_category_updates', $filename, 'public');
                $uploadedFiles[] = $path;
            }
        }
    
        // Save the update request
        CaseCategoryUpdateRequest::create([
            'case_category_id' => $id,
            'update_title' => $validated['update_title'],
            'update_request_details' => $validated['details'],
            'update_request_attachments' => json_encode($uploadedFiles), // Encode as JSON
            'update_requested_by' => Auth::id(),
            'update_requested_at' => now(),
            'update_request_status' => 0, // Pending
        ]);
    
        // Redirect to the view where the requests are shown
        return redirect()->route('case_category.view_update_request', $id)
                         ->with('success', 'Update request has been submitted successfully.');
    }
    
    public function viewUpdateRequests($caseCategoryId)
{
    $caseCategory = CaseCategoryModel::findOrFail($caseCategoryId);
    
    // Fetch the latest update request (if any)
    $latestUpdateRequest = $caseCategory->updateRequests()->latest()->first();

    // Decode attachments for the latest request (if it exists)
    if ($latestUpdateRequest) {
        $latestUpdateRequest->attachments = json_decode($latestUpdateRequest->update_request_attachments, true);
    }

    // Fetch all previous update requests
    $updateRequests = $caseCategory->updateRequests()->get();

    return view('supreme.case_category.view_update_request', compact('latestUpdateRequest', 'updateRequests', 'caseCategory'));
}

    public function viewSingleUpdateRequest($requestId)
{
    // Fetch the requested update
    $updateRequest = CaseCategoryUpdateRequest::findOrFail($requestId);

    // Decode attachments (if stored as JSON)
    $updateRequest->attachments = json_decode($updateRequest->update_request_attachments, true);

    return view('supreme.case_category.single_update_request', compact('updateRequest'));
}

public function updateRequestStatus(Request $request, $requestId)
{
    // Fetch the update request by ID
    $updateRequest = CaseCategoryUpdateRequest::findOrFail($requestId);

    // Validate the request input
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);

    // Update the status of the request
    $updateRequest->update_request_status = $request->input('update_request_status');
    $updateRequest->save();

    // Redirect back with a success message
    return redirect()->route('case_category.view_single_update_request', $requestId)
                     ->with('success', 'Request status updated successfully.');
}

public function updateStatus(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'update_request_status' => 'required|in:0,1,2',
    ]);

    // Find the update request by ID
    $updateRequest = CaseCategoryUpdateRequest::findOrFail($id);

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
