@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    @include('_message')

                
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Case Sub Category  List</h4>
                            
                                @if ($PermissionAdd)
                                <a class="btn btn-primary btn-sm" href="{{ url('supreme/case_subcategory/add') }}"
                                style="padding: 5px 25px;">Add</a>                          
                                  @endif
                        </div>

                    <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Sub Category Name</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
                                            <th scope="col" style="text-align:center;">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($getRecord->count() > 0)
                                        @foreach($getRecord as $key => $value)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->caseCategory->name ?? 'N/A' }}</td>
                                                <td>
                                                        @if ($value->status == 0)
                                                            <div class="badge badge-primary badge-shadow">Active</div>
                                                        @else
                                                            <div class="badge badge-dark badge-shadow">Inactive</div>
                                                        @endif
                                                    </td>

                                                <td>{{ $value->created_at->format('d M, Y') }}</td>
                                                @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
                                                
                                                <td align="center">
                                                        <div class="dropdown">
                                                            <button class="btn btn-link text-dark" data-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <!-- View permission -->
                                                                @if ($PermissionView)
                                                                    <a href="{{ route('case_subcategory.view', $value->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="fas fa-eye"></i> View
                                                                    </a>
                                                                @endif
                                                                        <a href="{{ route('case_subcategory.update_request', $value->id) }}"
                                                                            class="dropdown-item">
                                                                            <i class="fas fa-edit"></i> Edit Request
                                                                        </a>
                                                                <!-- Check if update_requested_at is not null -->
                                                                @if ($value->hasUpdateRequest)
                                                                    @if ($PermissionView)
                                                                        <a href="{{ route('case_subcategory.view_update_request', $value->id) }}" class="dropdown-item">
                                                                            <i class="fas fa-eye"></i>   View Update Request
                                                                        </a>
                                                                    @endif
                                                                @endif
                                                                @if ($PermissionEdit)
                                                                        <a href="{{ url('supreme/case_subcategory/edit/' . $value->id) }}"
                                                                            class="dropdown-item">
                                                                            <i class="fas fa-edit"></i> Edit
                                                                        </a>
                                                                    @endif
                                                                <!-- Edit permission separator -->
                                                                @if ($PermissionEdit && $PermissionDelete)
                                                                    <div class="dropdown-divider"></div>
                                                                @endif

                                                                <!-- Delete permission -->
                                                                @if ($PermissionDelete)
                                                                    <a href="{{ url('supreme/case_subcategory/delete/' . $value->id) }}"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="return confirm('Are you sure you want to delete this case sub category?')">
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                            @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" align="center">No records found</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                             <!-- Pagination Section -->
                             <nav aria-label="User pagination">
                                <ul class="pagination justify-content-end"> <!-- Changed to justify-content-end -->
                                    @if ($getRecord->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $getRecord->previousPageUrl() }}">Previous</a>
                                        </li>
                                    @endif

                                    @foreach ($getRecord->getUrlRange(1, $getRecord->lastPage()) as $page => $url)
                                        <li class="page-item {{ $page == $getRecord->currentPage() ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }} <span
                                                    class="sr-only">(current)</span></a>
                                        </li>
                                    @endforeach

                                    @if ($getRecord->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $getRecord->nextPageUrl() }}">Next</a>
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
    </section>
</div>

@endsection