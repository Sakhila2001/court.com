<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccuseModel;
use App\Models\CaseModel;
use App\Models\JudgeModel;
use App\Models\CaseUpdateRequest;
use App\Models\CaseCategoryUpdateRequest;
use App\Models\JudgeUpdateRequest;
use App\Models\CaseSubCategoryUpdateRequest;
use App\Models\AccuseUpdateRequest;
use App\Models\CaseCategoryModel;
use App\Models\CaseSubCategoryModel;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    
    public function dashboard(Request $request)
    {
        if (Auth::user()->role_id == 6) {
            // Redirect to a separate dashboard for role_id 6
            return redirect()->route('user.dashboard');
        }
    
        $currentUserId = Auth::id();
        $currentUserRoleId = Auth::user()->role_id;
    
        // Total accused records based on role-based filtering
        $totalAccused = AccuseModel::when(!in_array($currentUserRoleId, [1, 2]), function ($query) use ($currentUserId, $currentUserRoleId) {
            $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
                if ($currentUserRoleId == 5) {
                    // District Court: Only see cases they created
                    $query->where('created_by', $currentUserId);
                } elseif ($currentUserRoleId == 4) {
                    // Temporary Bench: See cases created by themselves or district courts under them
                    $query->where('created_by', $currentUserId)
                        ->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                            $subQuery->select('id')
                                ->from('users')
                                ->where('parent_id', $currentUserId)
                                ->where('role_id', 5); // District Court
                        });
                } elseif ($currentUserRoleId == 3) {
                    // High Court: See cases created by district courts and temporary benches under them
                    $query->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 5); // District Court
                    });
                    $query->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 4); // Temporary Bench
                    });
                    $query->orWhereIn('created_by', function ($nestedQuery) use ($currentUserId) {
                        $nestedQuery->select('id')
                            ->from('users')
                            ->whereIn('parent_id', function ($benchSubQuery) use ($currentUserId) {
                                $benchSubQuery->select('id')
                                    ->from('users')
                                    ->where('parent_id', $currentUserId)
                                    ->where('role_id', 4); // Temporary Bench
                            })
                            ->where('role_id', 5); // District Court under Temporary Bench
                    });
                }
            });
        })->count();
    


        $loggedInUserId = Auth::id(); // Get the logged-in user ID
        $loggedInUserRoleId = Auth::user()->role_id; // Get the logged-in user's role ID
        
        $caseCategories = CaseCategoryUpdateRequest::whereNotNull('update_requested_at')
            ->when(!in_array($loggedInUserRoleId, [1, 2]), function ($query) use ($loggedInUserId) {
                $query->where('update_requested_by', $loggedInUserId);
            })
            ->orderBy('update_requested_at', 'desc')
            ->get();
        
        $caseSubCategories = CaseSubCategoryUpdateRequest::whereNotNull('update_requested_at')
            ->when(!in_array($loggedInUserRoleId, [1, 2]), function ($query) use ($loggedInUserId) {
                $query->where('update_requested_by', $loggedInUserId);
            })
            ->orderBy('update_requested_at', 'desc')
            ->get();
        
        $cases = CaseUpdateRequest::whereNotNull('update_requested_at')
            ->when(!in_array($loggedInUserRoleId, [1, 2]), function ($query) use ($loggedInUserId) {
                $query->where('update_requested_by', $loggedInUserId);
            })
            ->orderBy('update_requested_at', 'desc')
            ->get();
        
        $judges = JudgeUpdateRequest::whereNotNull('update_requested_at')
            ->when(!in_array($loggedInUserRoleId, [1, 2]), function ($query) use ($loggedInUserId) {
                $query->where('update_requested_by', $loggedInUserId);
            })
            ->orderBy('update_requested_at', 'desc')
            ->get();
        
        $accuses = AccuseUpdateRequest::whereNotNull('update_requested_at')
            ->when(!in_array($loggedInUserRoleId, [1, 2]), function ($query) use ($loggedInUserId) {
                $query->where('update_requested_by', $loggedInUserId);
            })
            ->orderBy('update_requested_at', 'desc')
            ->get();
        
        // Merge the collections and sort by the most recent `update_requested_at`
        $merged = collect()
            ->merge($caseCategories)
            ->merge($caseSubCategories)
            ->merge($cases)
            ->merge($judges)
            ->merge($accuses)
            ->sortByDesc('update_requested_at');
        
        // Paginate the merged collection manually
        $currentPage1 = LengthAwarePaginator::resolveCurrentPage('page1'); // Use 'page1'
        $perPage = 10; // Set the number of items per page
        $offset1 = ($currentPage1 - 1) * $perPage; // Calculate the offset
        
        // Slice the collection to paginate
        $paginatedItems = $merged->slice($offset1, $perPage)->values(); // Slice the collection for pagination
        
        // Create a new paginator instance
        $allRequests = new LengthAwarePaginator($paginatedItems, $merged->count(), $perPage, $currentPage1, [
            'path' => LengthAwarePaginator::resolveCurrentPath(), // Maintain the current path for pagination links
            'pageName' => 'page1', // Set page name for first card
        ]);
        


        // Total cases in the case table
     $totalCases = CaseModel::count();
     $totalJudges = JudgeModel::count();
     $citizenshipNumber = request('citizenship_number'); // Capture the citizenship_number filter

    
    
        // Fetch accused records with pagination
        $data['accused'] = AccuseModel::when(!in_array(Auth::user()->role_id, [1, 2]), function ($query) use ($currentUserId, $currentUserRoleId) {
            $query->where(function ($query) use ($currentUserId, $currentUserRoleId) {
                if ($currentUserRoleId == 5) {
                    $query->where('created_by', $currentUserId);
                } elseif ($currentUserRoleId == 4) {
                    $query->where('created_by', $currentUserId)
                        ->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                            $subQuery->select('id')
                                ->from('users')
                                ->where('parent_id', $currentUserId)
                                ->where('role_id', 5);
                        });
                } elseif ($currentUserRoleId == 3) {
                    $query->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 5); // District Court
                    });
                    $query->orWhereIn('created_by', function ($subQuery) use ($currentUserId) {
                        $subQuery->select('id')
                            ->from('users')
                            ->where('parent_id', $currentUserId)
                            ->where('role_id', 4); // Temporary Bench
                    });
                    $query->orWhereIn('created_by', function ($nestedQuery) use ($currentUserId) {
                        $nestedQuery->select('id')
                            ->from('users')
                            ->whereIn('parent_id', function ($benchSubQuery) use ($currentUserId) {
                                $benchSubQuery->select('id')
                                    ->from('users')
                                    ->where('parent_id', $currentUserId)
                                    ->where('role_id', 4); // Temporary Bench
                            })
                            ->where('role_id', 5); // District Court under Temporary Bench
                    });
                }
            });
        })
        ->when($citizenshipNumber, function ($query) use ($citizenshipNumber) {
            $query->where('citizenship_number', 'LIKE', '%' . $citizenshipNumber . '%'); // Add filter for citizenship_number
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

        $loggedUserId = Auth::id(); // Get the logged-in user ID
        $loggedUserRoleId = Auth::user()->role_id; // Get the logged-in user's role ID
        
        // Get recent Case Categories with trashed records and deletedBy relationship
        $recentCaseCategories = CaseCategoryModel::with(['createdBy', 'deletedBy'])
            ->when(!in_array($loggedUserRoleId, [1, 2]), function ($query) use ($loggedUserId) {
                $query->where('created_by', $loggedUserId);
            })
            ->withTrashed()
            ->get();
        
        // Get recent Case Sub Categories with trashed records and deletedBy relationship
        $recentCaseSubCategories = CaseSubCategoryModel::with(['createdBy', 'deletedBy'])
            ->when(!in_array($loggedUserRoleId, [1, 2]), function ($query) use ($loggedUserId) {
                $query->where('created_by', $loggedUserId);
            })
            ->withTrashed()
            ->get();
        
        // Get recent Cases with trashed records and deletedBy relationship
        $recentCases = CaseModel::with(['createdBy', 'deletedBy'])
            ->when(!in_array($loggedUserRoleId, [1, 2]), function ($query) use ($loggedUserId) {
                $query->where('created_by', $loggedUserId);
            })
            ->withTrashed()
            ->get();
            $recentAccuses = AccuseModel::with(['createdBy', 'deletedBy'])
            ->when(!in_array($loggedUserRoleId, [1, 2]), function ($query) use ($loggedUserId) {
                $query->where('created_by', $loggedUserId);
            })
            ->withTrashed()
            ->get();
            $recentJudges = JudgeModel::with(['createdBy', 'deletedBy'])
            ->when(!in_array($loggedUserRoleId, [1, 2]), function ($query) use ($loggedUserId) {
                $query->where('created_by', $loggedUserId);
            })
            ->withTrashed()
            ->get();
        
        // Merge and sort the collections
        $merged = collect()
            ->merge($recentCaseCategories)
            ->merge($recentCaseSubCategories)
            ->merge($recentCases)
            ->merge($recentAccuses)
            ->merge($recentJudges)
            ->sortByDesc(function ($item) {
                // Determine the most relevant date based on the conditions
                $date = $item->deleted_at 
                    ?? ($item->updated_at > $item->created_at ? $item->updated_at : $item->created_at);
                
                // Return the date for sorting in descending order
                return $date;
            });
        
        // Manually paginate the merged collection
        $currentPage2 = LengthAwarePaginator::resolveCurrentPage('page2');
        $perPage = 11;
        $paginatedItems = $merged->slice(($currentPage2 - 1) * $perPage, $perPage)->values();
        
        $alladditions = new LengthAwarePaginator($paginatedItems, $merged->count(), $perPage, $currentPage2, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'pageName' => 'page2', // Set page name for second card
        ]);

    
        $data['totalAccused'] = $totalAccused;
        $data['totalCases'] = $totalCases;
        $data['totalJudges'] = $totalJudges;        
        $data['allRequests'] = $allRequests;
        $data['recentCaseCategories'] = $recentCaseCategories;
        $data['alladditions'] = $alladditions;

    
        return view('supreme.dashboard', $data);
    }
    
    public function userDashboard(Request $request)
    {
        $data['header_title'] = "User Dashboard";

        // Check if a search query is provided
        $citizenshipNumber = $request->input('citizenship_number');
        if ($citizenshipNumber) {
            $data['accusedList'] = AccuseModel::where('citizenship_number', $citizenshipNumber)
                ->where('status', 3)
                ->with('createdBy')
                ->get();

            if ($data['accusedList']->isEmpty()) {
                $data['no_records'] = 'No records found for the provided citizenship number.';
            }
        }

        return view('supreme.user_dashboard', $data);
    }

    

}
