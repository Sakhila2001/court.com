@extends('supreme.layouts.app')
@section('content')
<div class="main-content">
    <section class="section">
        @if(Auth::user()->role_id != 6)

            <div class="row ">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="card">
                        <div class="card-statistic-4">
                            <div class="align-items-center justify-content-between">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                        <div class="card-content">
                                            <h5 class="font-15">Total Accused</h5>
                                            <h2 class="mb-3 font-18">{{ $totalAccused }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                        <div class="banner-img">
                                            <img src="{{ url('') }}/assets/img/banner/1.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="card">
                        <div class="card-statistic-4">
                            <div class="align-items-center justify-content-between">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                        <div class="card-content">
                                            <h5 class="font-15">Total Cases</h5>
                                            <h2 class="mb-3 font-18">{{ $totalCases }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                        <div class="banner-img">
                                            <img src="{{ url('') }}/assets/img/banner/2.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Total Judges</h5>
                          <h2 class="mb-3 font-18">{{ $totalJudges }}</h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="{{ url('') }}/assets/img/banner/3.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

                
            </div>

            <section class="section">
                <div class="section-body">
                    <div class="row">
                        <div class="col-12">
                            @include('_message')

                            <div class="card">
                                <div class="card-body">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4>Accused List</h4>
                                        <div class="card-header-form">
                                            <form action="{{ route('dashboard') }}" method="GET" class="d-flex">


                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="citizenship_number"
                                                        placeholder="Search by Citizenship Number" size="30"
                                                        value="{{ request('citizenship_number') }}" placeholder="Search">
                                                    <div class="input-group-btn">
                                                        <button type="submit" class="btn btn-primary"><i
                                                                class="fas fa-search"></i></button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Image</th>
                                                    <th>Judgement</th>
                                                    <th>Date</th>
                                                    <th>Created By</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($accused as $key => $accusedItem)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $accusedItem->name ?? 'N/A' }}</td>
                                                        <td>
                                                            @if (!empty($accusedItem->profile_pic) && file_exists(storage_path('app/public/' . $accusedItem->profile_pic)))
                                                                <img src="{{ asset('storage/app/public/' . $accusedItem->profile_pic) }}"
                                                                    alt="Profile Picture"
                                                                    style="height: 50px; width:50px; border-radius:50%;">
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>
                                            @if (is_null($accusedItem->status) || $accusedItem->status === '')
                                                <div class="badge badge-light badge-shadow" style="background-color: #f8f9fa; color: #6c757d;">No Status Given</div>
                                            @elseif ($accusedItem->status == 0)
                                                <div class="badge badge-secondary badge-shadow" style="background-color: #6c757d; color: white;">Clean Cheat</div>
                                            @elseif ($accusedItem->status == 1)
                                                <div class="badge badge-warning badge-shadow" style="background-color: #ffc107; color: black;">Suffering</div>
                                            @elseif ($accusedItem->status == 2)
                                                <div class="badge badge-success badge-shadow" style="background-color: #28a745; color: white;">Contactless</div>
                                            @elseif ($accusedItem->status == 3)
                                                <div class="badge badge-danger badge-shadow" style="background-color: #dc3545; color: white;">Criminal</div>
                                            @endif
                                        </td>
                                                        <td>{{ $accusedItem->created_at ? $accusedItem->created_at->format('Y-m-d H:i:s') : 'N/A' }}
                                                        </td>
                                                        <td>
                                                            @if ($accusedItem->createdBy)
                                                                {{ $accusedItem->createdBy->name }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td align="center">
                                                        <a href="{{ url('supreme/accused/view/'.$accusedItem->id) }}" class="btn btn-primary">View</a>
                                                    
                                                    </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center">No records found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                        <!-- Pagination Section -->
                                        <nav aria-label="User pagination">
                                            <ul class="pagination justify-content-end">
                                                <!-- Changed to justify-content-end -->
                                                @if ($accused->onFirstPage())
                                                    <li class="page-item disabled">
                                                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                                                    </li>
                                                @else
                                                    <li class="page-item">
                                                        <a class="page-link"
                                                            href="{{ $accused->previousPageUrl() }}">Previous</a>
                                                    </li>
                                                @endif

                                                @foreach ($accused->getUrlRange(1, $accused->lastPage()) as $page => $url)
                                                    <li
                                                        class="page-item {{ $page == $accused->currentPage() ? 'active' : '' }}">
                                                        <a class="page-link" href="{{ $url }}">{{ $page }} <span
                                                                class="sr-only">(current)</span></a>
                                                    </li>
                                                @endforeach

                                                @if ($accused->hasMorePages())
                                                    <li class="page-item">
                                                        <a class="page-link" href="{{ $accused->nextPageUrl() }}">Next</a>
                                                    </li>
                                                @else
                                                    <li class="page-item disabled">
                                                        <a class="page-link" href="#">Next</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                    <div class="card ">
                        <div class="card-header">
                            <h4>Accused chart</h4>

                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-9">
                                    <div id="chart1"></div>
                                    <div class="row mb-0">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="list-inline text-center">
                                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                                        class="col-green"></i>
                                                    <h5 class="m-b-0">6</h5>
                                                    <p class="text-muted font-14 m-b-0">Weekly Rise</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="list-inline text-center">
                                                <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                                        class="col-orange"></i>
                                                    <h5 class="m-b-0">87</h5>
                                                    <p class="text-muted font-14 m-b-0">Monthly Rise</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="list-inline text-center">
                                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                                        class="col-green"></i>
                                                    <h5 class="mb-0 m-b-0">965</h5>
                                                    <p class="text-muted font-14 m-b-0">Yearly Rise</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="row mt-5">
                                        <div class="col-7 col-xl-7 mb-3">Total Accused</div>
                                        <div class="col-5 col-xl-5 mb-3">
                                            <span class="text-big">257</span>
                                            <sup class="col-green">+09%</sup>
                                        </div>
                                        <div class="col-7 col-xl-7 mb-3">Total Case</div>
                                        <div class="col-5 col-xl-5 mb-3">
                                            <span class="text-big">857</span>
                                            <sup class="text-danger">-18%</sup>
                                        </div>
                                        <div class="col-7 col-xl-7 mb-3">Case completed</div>
                                        <div class="col-5 col-xl-5 mb-3">
                                            <span class="text-big">528</span>
                                            <sup class="col-green">+16%</sup>
                                        </div>
                                        <div class="col-7 col-xl-7 mb-3">Total Judge</div>
                                        <div class="col-5 col-xl-5 mb-3">
                                            <span class="text-big">287</span>
                                            <sup class="col-green">+09%</sup>
                                        </div>
                                        <div class="col-7 col-xl-7 mb-3">New Users</div>
                                        <div class="col-5 col-xl-5 mb-3">
                                            <span class="text-big">684</span>
                                            <sup class="col-green">+22%</sup>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Chart</h4>
                        </div>
                        <div class="card-body">
                            <div id="chart4" class="chartsh"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Chart</h4>
                        </div>
                        <div class="card-body">
                            <div class="summary">
                                <div class="summary-chart active" data-tab-group="summary-tab" id="summary-chart">
                                    <div id="chart3" class="chartsh"></div>
                                </div>
                                <div data-tab-group="summary-tab" id="summary-text">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Chart</h4>
                        </div>
                        <div class="card-body">
                            <div id="chart2" class="chartsh"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="row">
            <div class="col-md-6 col-lg-12 col-xl-6">
        <div class="card" id="activity-section">
            <div class="card-header">
                <h4>Activity</h4>
                <form class="card-header-form">
                    <input type="text" name="search" class="form-control" placeholder="Search">
                </form>
            </div>

            <div class="card-body">
                @foreach($allRequests as $request)
                    @if($request->update_requested_at)
                        <div class="support-ticket media pb-1 mb-3">
                            <!-- <img src="{{ url('') }}/assets/img/users/user-{{ $loop->index + 1 }}.png" class="user-img mr-2"
                                alt=""> -->
                            <div class="media-body ml-3">
                                <div class="badge badge-pill badge-warning mb-1 float-right">
                                    @if($request instanceof App\Models\CaseCategoryUpdateRequest)
                                    <a href="{{ url('case_category/update_request', $request->id) }}" class="text-white">Update Request</a>
                                    @elseif($request instanceof App\Models\CaseSubCategoryUpdateRequest)
                                    <a href="{{ url('case_subcategory/update_request', $request->id) }}" class="text-white">Update Request</a>
                                    @elseif($request instanceof App\Models\CaseUpdateRequest)
                                    <a href="{{ url('case/update_request', $request->id) }}" class="text-white">Update Request</a>
                                     @elseif($request instanceof App\Models\JudgeUpdateRequest)
                                     <a href="{{ url('judge/update_request', $request->id) }}" class="text-white">Update Request</a>
                                     @elseif($request instanceof App\Models\AccuseUpdateRequest)
                                     <a href="{{ url('accused/update_request', $request->id) }}" class="text-white">Update Request</a>
                                    @endif
                                </div>
                               
                                @if($request instanceof App\Models\CaseCategoryUpdateRequest)
                                    @php
                                        $caseCategory = App\Models\CaseCategoryModel::find($request->case_category_id);
                                    @endphp
                                    Case Category:
                                    <span class="font-weight-bold">
                                        {{ $caseCategory->name ?? 'N/A' }}
                                    </span>
                                @elseif($request instanceof App\Models\CaseSubCategoryUpdateRequest)
                                @php
                                        $caseSubCategory = App\Models\CaseSubCategoryModel::find($request->case_subcategory_id);
                                    @endphp
                                    Case Sub Category:
                                    <span class="font-weight-bold">
                                        {{ $caseSubCategory->name ?? 'N/A' }}
                                    </span>
                                 @elseif($request instanceof App\Models\CaseUpdateRequest)
                                @php
                                        $case = App\Models\CaseModel::find($request->case_id);
                                    @endphp
                                    Case:
                                    <span class="font-weight-bold">
                                        {{ $case->name ?? 'N/A' }}
                                    </span>
                                    @elseif($request instanceof App\Models\JudgeUpdateRequest)
                                @php
                                        $judge = App\Models\JudgeModel::find($request->judge_id);
                                    @endphp
                                    Judge:
                                    <span class="font-weight-bold">{{ trim(($judge->first_name ?? '') . ' ' . ($judge->middle_name ?? '') . ' ' . ($judge->last_name ?? '')) }}</span><br>

                                    @elseif($request instanceof App\Models\AccuseUpdateRequest)
                                @php
                                        $accused = App\Models\AccuseModel::find($request->accused_id);
                                    @endphp
                                    Accuse:
                                    <span class="font-weight-bold">{{ trim(($accused->name ?? '') . ' ' . ($accused->mname ?? '') . ' ' . ($accused->lname ?? '')) }}</span><br>
                                @endif


                               Title: {{ $request->update_title }}<br>
                                <!-- {{ $request->update_request_details }} -->

                                <p class="my-1">
                                    Requested by
                                    <span class="font-weight-bold font-13">
                                        @if($request->update_requested_by)
                                            {{ $request->requestedBy->name ?? 'Unknown' }}
                                        @endif
                                    </span>
                                    , <span class="font-weight-bold font-13">
                                        {{ \Carbon\Carbon::parse($request->update_requested_at)->format('F j, Y, g:i a') }}
                                    </span>
                                </p>

                                <!-- Display the Request Status -->
                                <p class="my-1">
                                    Status:
                                    @if($request->update_request_status == 0)
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($request->update_request_status == 1)
                                        <span class="badge badge-success">Approved</span>
                                    @elseif($request->update_request_status == 2)
                                        <span class="badge badge-danger">Rejected</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                    <hr>
                @endforeach
            </div>

            <!-- Pagination Section -->
            <nav aria-label="Pagination">
                <ul class="pagination justify-content-end">
                    <li class="page-item {{ $allRequests->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $allRequests->previousPageUrl() }}#activity-section">Previous</a>
                    </li>
                    @foreach ($allRequests->getUrlRange(1, $allRequests->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $allRequests->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}#activity-section">{{ $page }}</a>
                        </li>
                    @endforeach
                    <li class="page-item {{ $allRequests->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $allRequests->nextPageUrl() }}#activity-section">Next</a>
                    </li>
                </ul>
            </nav>


        </div>
        </div>
        <div class="col-md-6 col-lg-12 col-xl-6">
        <div class="card" id="activity2-section">
            <div class="card-header">
                <h4>Activity</h4>
                <form class="card-header-form">
                    <input type="text" name="search" class="form-control" placeholder="Search">
                </form>
            </div>

            <div class="card-body">
    @foreach($alladditions as $addition)
        @if($addition instanceof App\Models\CaseCategoryModel || $addition instanceof App\Models\CaseSubCategoryModel || $addition instanceof App\Models\CaseModel|| $addition instanceof App\Models\AccuseModel|| $addition instanceof App\Models\JudgeModel)
            <div class="support-ticket media pb-1 mb-3">
                <!-- <img src="{{ url('') }}/assets/img/users/user-{{ $loop->index + 1 }}.png" class="user-img mr-2" alt=""> -->

                <div class="media-body ml-3">
                    <!-- Check if the record is deleted -->
                    @if($addition->trashed())
                        <div class="badge badge-pill badge-danger mb-1 float-right">
                            <span class="text-white">Deleted</span>
                        </div>

                        <!-- Show deleted information -->
                        <p class="my-1">
                            Deleted by:
                            <span class="font-weight-bold">
                                {{ $addition->deletedBy ? $addition->deletedBy->name : 'Unknown' }}
                            </span>
                        </p>
                        <p class="my-1">
                            Deleted at: {{ \Carbon\Carbon::parse($addition->deleted_at)->format('F j, Y, g:i a') }}
                        </p>
                    @else
                        <!-- Show if the record is edited -->
                    
                                @if($addition->updated_at > $addition->created_at)
                                <div class="badge badge-pill badge-info mb-1 float-right">
                                   <span class="text-white"></span>
                                    Edited
                                    </span>
                                 </div>
                                @else
                                <div class="badge badge-pill badge-success mb-1 float-right">
                                  <span class="text-white"></span>
                                    Added
                                    </span>
                                  </div>
                                @endif
                            
                    @endif

                    <!-- Case Name and Created/Deleted Info -->
                    @if($addition instanceof App\Models\CaseCategoryModel)
                        Case Category Name: {{ $addition->name }}
                    @elseif($addition instanceof App\Models\CaseSubCategoryModel)
                        Case Sub Category Name: {{ $addition->name }}
                    @elseif($addition instanceof App\Models\CaseModel)
                        Case Name: {{ $addition->name }}  
                    @elseif($addition instanceof App\Models\AccuseModel)
                        Accuse Name: {{ trim(($addition->name ?? '') . ' ' . ($addition->mname ?? '') . ' ' . ($addition->lname ?? '')) }}
                     @elseif($addition instanceof App\Models\JudgeModel)
                        Judge Name: {{ trim(($addition->first_name ?? '') . ' ' . ($addition->middle_name ?? '') . ' ' . ($addition->last_name ?? '')) }}
                    @endif

                    <!-- Created by and Created/Updated Dates -->
                 
                    <p class="my-1">
                        Created by:
                        <span class="font-weight-bold">{{ $addition->createdBy->name ?? 'Unknown' }}</span>
                        {{ \Carbon\Carbon::parse($addition->created_at)->format('F j, Y, g:i a') }}
                    </p>

                    @if($addition->updated_at && $addition->updated_at != $addition->created_at)
                        <p class="my-1">
                            Last Updated at: 
                            <span class="font-weight-bold">
                                {{ \Carbon\Carbon::parse($addition->updated_at)->format('F j, Y, g:i a') }}
                            </span>
                        </p>
                    @endif

                </div>
            </div>
        @endif
        <hr>
    @endforeach
</div>




                <!-- Pagination Section -->
                <nav aria-label="Pagination">
                <ul class="pagination justify-content-end">
                    <li class="page-item {{ $alladditions->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $alladditions->previousPageUrl() }}#activity2-section">Previous</a>
                    </li>
                    @foreach ($alladditions->getUrlRange(1, $alladditions->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $alladditions->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}#activity2-section">{{ $page }}</a>
                        </li>
                    @endforeach
                    <li class="page-item {{ $alladditions->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $alladditions->nextPageUrl() }}#activity2-section">Next</a>
                    </li>
                </ul>
            </nav>



        </div>
        </div>
        </div>

    </section>

</div>
@endsection