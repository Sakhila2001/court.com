<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HighCourtController;
use App\Http\Controllers\TemporaryBenchController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\AccusedController;
use App\Http\Controllers\DistrictMunicipalityController;
use App\Http\Controllers\DistrictJudgeController;
use App\Http\Controllers\CaseCategoryController;
use App\Http\Controllers\CaseSubCategoryController;
use App\Http\Controllers\UserSideController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\districtProvinceWardController;
use App\Http\Controllers\JudgementController;
use App\Http\Controllers\CaseSlideController;
use App\Http\Controllers\AccuseSlideController;

















Route::get('/',[AuthController::class,'login']);
Route::post('/',[AuthController::class,'auth_login']);
Route::get('logout', action: [AuthController::class, 'logout']);
Route::get('/save-district-data', [districtProvinceWardController::class, 'saveData']);


Route::group(['middleware' => 'supreme'], function () {
    Route::get('supreme/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');


    Route::get('supreme/user_dashboard/list', [DashboardController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('supreme/search-accused', [DashboardController::class, 'searchAccused'])->name('searchAccused');



    Route::get('supreme/role',[RoleController::class,'list']);
    Route::get('supreme/role/add',[RoleController::class,'add']);
    Route::post('supreme/role/add',[RoleController::class,'insert']);
    Route::get('supreme/role/edit/{id}',[RoleController::class,'edit']);
    Route::post('supreme/role/edit/{id}',[RoleController::class,'update']);
    Route::get('supreme/role/delete/{id}',[RoleController::class,'delete']);

    Route::get('supreme/user/list', [UserController::class, 'list'])->name('user.list');
    Route::get('supreme/user/add',[UserController::class,'add']);
    Route::post('supreme/user/add',[UserController::class,'insert']);
    Route::get('supreme/user/edit/{id}',[UserController::class,'edit']);
    Route::post('supreme/user/edit/{id}',[UserController::class,'update']);
    Route::get('supreme/user/delete/{id}',[UserController::class,'delete']);



    //supreme/high_court/list

    Route::get('supreme/high_court/list', [HighCourtController::class, 'list']);
    Route::get('supreme/high_court/add',[HighCourtController::class,'add']);
    Route::post('supreme/high_court/add',[HighCourtController::class,'insert']);
    Route::get('supreme/high_court/edit/{id}',[HighCourtController::class,'edit']);
    Route::post('supreme/high_court/edit/{id}',[HighCourtController::class,'update']);
    Route::get('supreme/high_court/delete/{id}',[HighCourtController::class,'delete']);


     //supreme/temporary_bench/list

     Route::get('supreme/temporary_bench/list', [TemporaryBenchController::class, 'list']);
     Route::get('supreme/temporary_bench/add',[TemporaryBenchController::class,'add']);
     Route::post('supreme/temporary_bench/add',[TemporaryBenchController::class,'insert']);
     Route::get('supreme/temporary_bench/edit/{id}',[TemporaryBenchController::class,'edit']);
     Route::post('supreme/temporary_bench/edit/{id}',[TemporaryBenchController::class,'update']);
     Route::get('supreme/temporary_bench/delete/{id}',[TemporaryBenchController::class,'delete']);


     //supreme/district_court/list

     Route::get('supreme/district_court/list', [DistrictController::class, 'list']);
     Route::get('supreme/district_court/add',[DistrictController::class,'add']);
     Route::post('supreme/district_court/add',[DistrictController::class,'insert']);
     Route::get('supreme/district_court/edit/{id}',[DistrictController::class,'edit']);
     Route::post('supreme/district_court/edit/{id}',[DistrictController::class,'update']);
     Route::get('supreme/district_court/delete/{id}',[DistrictController::class,'delete']);
     Route::get('supreme/district_court/parents/{roleId}', [DistrictController::class, 'getParents']);


     //supreme/judge/list

     Route::get('supreme/judge/list', [JudgeController::class, 'list']);
     Route::get('supreme/judge/add',[JudgeController::class,'add']);
     Route::post('supreme/judge/add',[JudgeController::class,'insert'])->name('judge.insert');
     Route::get('supreme/judge/edit/{id}',[JudgeController::class,'edit']);
     Route::post('supreme/judge/edit/{id}',[JudgeController::class,'update']);
     Route::get('supreme/judge/delete/{id}',[JudgeController::class,'delete']);
     Route::get('supreme/judge/view/{id}', [JudgeController::class, 'view'])->name('judge.view');

// Route for showing update request form
Route::get('supreme/judge/update_request/{id}', [JudgeController::class, 'showUpdateRequestForm'])
    ->name('judge.update_request');

// Route for submitting the update request
Route::post('supreme/judge/update_request/{id}', [JudgeController::class, 'storeUpdateRequest'])
    ->name('judge.update_request_submit');

// Route to view all update requests
Route::get('/judge/{judgeId}/update_requests', [JudgeController::class, 'viewUpdateRequests'])->name('judge.view_update_request');

// Route for updating the status of the request
Route::get('/judge/update_request/{requestId}', [JudgeController::class, 'viewSingleUpdateRequest'])
    ->name('judge.view_single_update_request');

    Route::put('/judge/update_request/{requestId}', [JudgeController::class, 'updateRequestStatus'])
    ->name('judge.update_request_status');

    Route::put('/judge-update-requests/{id}/update-status', [JudgeController::class, 'updateStatus'])->name('judge.update_status');


  

     //supreme/district_judge/list

     Route::get('supreme/district_judge/list', [DistrictJudgeController::class, 'list']);
     Route::get('supreme/district_judge/add',[DistrictJudgeController::class,'add']);
     Route::post('supreme/district_judge/add',[DistrictJudgeController::class,'insert'])->name('district_judge.insert');
     Route::get('supreme/district_judge/edit/{id}',[DistrictJudgeController::class,'edit']);
     Route::put('supreme/district_judge/edit/{id}',[DistrictJudgeController::class,'update'])->name('district_judge.update');
     Route::get('supreme/district_judge/delete/{id}',[DistrictJudgeController::class,'delete']);
     Route::get('district_judge/getJudgesByCourt', [DistrictJudgeController::class, 'getJudgesByCourt'])->name('district_judge.getJudgesByCourt');


     //supreme/case/list

     Route::get('supreme/case/list', [CaseController::class, 'list']);
     Route::get('supreme/case/add',[CaseController::class,'add']);
     Route::post('supreme/case/add',[CaseController::class,'insert'])->name('case.insert');
     Route::get('supreme/case/edit/{id}', [CaseController::class, 'edit'])->name('case.edit');
     Route::post('supreme/case/edit/{id}', [CaseController::class, 'update'])->name('case.update');     
     Route::get('supreme/case/delete/{id}',[CaseController::class,'delete']);
     Route::get('supreme/case/view/{id}',  [CaseController::class, 'view'])->name('case.view');
     Route::get('/api/subcategories', [CaseController::class, 'getSubcategories'])->name('api.subcategories');

// Route for showing update request form
Route::get('supreme/case/update_request/{id}', [CaseController::class, 'showUpdateRequestForm'])
    ->name('case.update_request');

// Route for submitting the update request
Route::post('supreme/case/update_request/{id}', [CaseController::class, 'storeUpdateRequest'])
    ->name('case.update_request_submit');

// Route to view all update requests
Route::get('/case/{caseId}/update_requests', [CaseController::class, 'viewUpdateRequests'])->name('case.view_update_request');

// Route for updating the status of the request
Route::get('/case/update_request/{requestId}', [CaseController::class, 'viewSingleUpdateRequest'])
    ->name('case.view_single_update_request');

    Route::put('/case/update_request/{requestId}', [CaseController::class, 'updateRequestStatus'])
    ->name('case.update_request_status');

    Route::put('/case-update-requests/{id}/update-status', [CaseController::class, 'updateStatus'])->name('case.update_status');





     // Route to get subcategories dynamically
    //  Route::get('supreme/case/get-subcategories', [CaseController::class, 'getSubcategories']);


      //supreme/case_category/list

      Route::get('supreme/case_category/list', [CaseCategoryController::class, 'list']);
      Route::get('supreme/case_category/add',[CaseCategoryController::class,'add']);
      Route::post('supreme/case_category/add',[CaseCategoryController::class,'insert'])->name('case_category.insert');
      Route::get('supreme/case_category/edit/{id}',[CaseCategoryController::class,'edit']);
      Route::post('supreme/case_category/edit/{id}',[CaseCategoryController::class,'update']);
      Route::get('supreme/case_category/delete/{id}',[CaseCategoryController::class,'delete']);
      Route::get('supreme/case_category/view/{id}',  [CaseCategoryController::class, 'view'])->name('case_category.view');

// Route for showing update request form
Route::get('supreme/case_category/update_request/{id}', [CaseCategoryController::class, 'showUpdateRequestForm'])
    ->name('case_category.update_request');

// Route for submitting the update request
Route::post('supreme/case_category/update_request/{id}', [CaseCategoryController::class, 'storeUpdateRequest'])
    ->name('case_category.update_request_submit');

// Route to view all update requests
Route::get('/case_category/{caseCategoryId}/update_requests', [CaseCategoryController::class, 'viewUpdateRequests'])->name('case_category.view_update_request');

// Route for updating the status of the request
Route::get('/case_category/update_request/{requestId}', [CaseCategoryController::class, 'viewSingleUpdateRequest'])
    ->name('case_category.view_single_update_request');

    Route::put('/case_category/update_request/{requestId}', [CaseCategoryController::class, 'updateRequestStatus'])
    ->name('case_category.update_request_status');

    Route::put('/case-category-update-requests/{id}/update-status', [CaseCategoryController::class, 'updateStatus'])->name('case_category.update_status');



      //supreme/case_subcategory/list

      Route::get('supreme/case_subcategory/list', [CaseSubCategoryController::class, 'list']);
      Route::get('supreme/case_subcategory/add',[CaseSubCategoryController::class,'add']);
      Route::post('supreme/case_subcategory/add',[CaseSubCategoryController::class,'insert'])->name('case_subcategory.insert');
      Route::get('supreme/case_subcategory/edit/{id}',[CaseSubCategoryController::class,'edit']);
      Route::post('supreme/case_subcategory/edit/{id}',[CaseSubCategoryController::class,'update']);
      Route::get('supreme/case_subcategory/delete/{id}',[CaseSubCategoryController::class,'delete']);
      Route::get('supreme/case_subcategory/view/{id}',  [CaseSubCategoryController::class, 'view'])->name('case_subcategory.view');


// Route for showing update request form
Route::get('supreme/case_subcategory/update_request/{id}', [CaseSubCategoryController::class, 'showUpdateRequestForm'])
    ->name('case_subcategory.update_request');

// Route for submitting the update request
Route::post('supreme/case_subcategory/update_request/{id}', [CaseSubCategoryController::class, 'storeUpdateRequest'])
    ->name('case_subcategory.update_request_submit');

// Route to view all update requests
Route::get('/case_subcategory/{caseSubCategoryId}/update_requests', [CaseSubCategoryController::class, 'viewUpdateRequests'])->name('case_subcategory.view_update_request');

// Route for updating the status of the request
Route::get('/case_subcategory/update_request/{requestId}', [CaseSubCategoryController::class, 'viewSingleUpdateRequest'])
    ->name('case_subcategory.view_single_update_request');

    Route::put('/case_subcategory/update_request/{requestId}', [CaseSubCategoryController::class, 'updateRequestStatus'])
    ->name('case_subcategory.update_request_status');

    Route::put('/case-subcategory-update-requests/{id}/update-status', [CaseSubCategoryController::class, 'updateStatus'])->name('case_subcategory.update_status');





     //supreme/accused/list

     Route::get('supreme/accused/list', [AccusedController::class, 'list']);
     Route::get('supreme/accused/add',[AccusedController::class,'add']);
     Route::post('supreme/accused/add',[AccusedController::class,'insert'])->name('accused.insert');
     Route::get('supreme/accused/edit/{id}',[AccusedController::class,'edit']);
     Route::post('supreme/accused/edit/{id}',[AccusedController::class,'update']);
     Route::get('supreme/accused/delete/{id}',[AccusedController::class,'delete']);
     Route::get('supreme/accused/view/{id}',  [AccusedController::class, 'view'])->name('accused.view');
// Routes for getting cases and judges based on the selected district court
Route::get('/get-cases-by-court', [AccusedController::class, 'getCasesByCourt'])->name('case.getCasesByCourt');
// Route::get('/get-judges-by-court', [AccusedController::class, 'getJudgesByCourt'])->name('district_judge.getJudgesByCourt');

// Route for showing update request form
Route::get('supreme/accused/update_request/{id}', [AccusedController::class, 'showUpdateRequestForm'])
    ->name('accused.update_request');

// Route for submitting the update request
Route::post('supreme/accused/update_request/{id}', [AccusedController::class, 'storeUpdateRequest'])
    ->name('accused.update_request_submit');

// Route to view all update requests
Route::get('/accused/{accusedId}/update_requests', [AccusedController::class, 'viewUpdateRequests'])->name('accused.view_update_request');

// Route for updating the status of the request
Route::get('/accused/update_request/{requestId}', [AccusedController::class, 'viewSingleUpdateRequest'])
    ->name('accused.view_single_update_request');

    Route::put('/accused/update_request/{requestId}', [AccusedController::class, 'updateRequestStatus'])
    ->name('accused.update_request_status');

    Route::put('/accused-update-requests/{id}/update-status', [AccusedController::class, 'updateStatus'])->name('accused.update_status');



     Route::post('get-districts-by-province', [AccusedController::class, 'getDistrictsByProvince']);
Route::post('get-municipalities-by-district', [AccusedController::class, 'getMunicipalitiesByDistrict']);
Route::post('get-wards-by-municipality', [AccusedController::class, 'getWardsByMunicipality']);
    
     Route::get('supreme/district/add',[DistrictMunicipalityController::class,'add']);
     Route::post('supreme/district/add',[DistrictMunicipalityController::class,'insert']);



     Route::get('supreme/judgement/list', [JudgementController::class, 'list']);
     Route::get('supreme/judgement/edit/{id}',[JudgementController::class,'edit']);
     Route::post('supreme/judgement/edit/{id}',[JudgementController::class,'update']);
     Route::get('supreme/judgement/delete/{id}',[JudgementController::class,'delete']);
     Route::get('supreme/judgement/view/{id}',  [JudgementController::class, 'view'])->name('judgement.view');

     Route::get('supreme/case_slide/list', [CaseSlideController::class, 'list']);
     Route::get('supreme/case_slide/edit/{id}',[CaseSlideController::class,'edit']);
     Route::post('supreme/case_slide/edit/{id}',[CaseSlideController::class,'update']);
     Route::get('supreme/case_slide/delete/{id}',[CaseSlideController::class,'delete']);
     Route::get('supreme/case_slide/view/{id}',  [CaseSlideController::class, 'view'])->name('case_slide.view');

     Route::get('supreme/accused_slide/list', [AccuseSlideController::class, 'list']);
     Route::get('supreme/accused_slide/edit/{id}',[AccuseSlideController::class,'edit']);
     Route::post('supreme/accused_slide/edit/{id}',[AccuseSlideController::class,'update']);
     Route::get('supreme/accused_slide/delete/{id}',[AccuseSlideController::class,'delete']);
     Route::get('supreme/accused_slide/view/{id}',  [AccuseSlideController::class, 'view'])->name('accused_slide.view');

     
     //supreme/userSide/list
     Route::get('supreme/userSide/list', [UserSideController::class, 'list']);
     Route::get('supreme/userSide/search',[UserSideController::class,'search']);
//supreme/setting/list
     Route::get('supreme/setting/index',[SettingController::class,'index']);
    

});

