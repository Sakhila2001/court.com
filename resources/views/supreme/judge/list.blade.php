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
                            <h4>Judge List</h4>
                            @if ($PermissionAdd)
                            <a class="btn btn-primary btn-sm" href="{{ url('supreme/judge/add') }}">Add</a>
                            @endif
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Created By</th> <!-- New Column for Created By -->

                                        @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
                                            <th scope="col"  style="text-align:center;">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($getRecord as $index => $value)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <!-- This will show the serial number starting from 1 -->
                                            <td>{{ trim(($value->first_name ?? '') . ' ' . ($value->middle_name ?? '') . ' ' . ($value->last_name ?? '')) }}</td>
                                              <!-- Profile Picture -->
                                              <td>
                                                    @if (!empty($value->profile_pic) && file_exists(storage_path('app/public/' . $value->profile_pic)))
                                                        <img src="{{ asset('storage/app/public/' . $value->profile_pic) }}" 
                                                            alt="Profile Picture" 
                                                            style="height: 50px; width:50px; border-radius:50%; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">
                                                    
                                                    @endif
                                                    </td>
                                                    </td>

                                                    <!-- Status -->
                                                    <td>
                                                        @if ($value->status == 0)
                                                            <div class="badge badge-primary badge-shadow">In Service</div>
                                                        @elseif ($value->status == 1)
                                                            <div class="badge badge-danger badge-shadow">Retired</div>
                                                        @elseif ($value->status == 2)
                                                            <div class="badge badge-info badge-shadow">Transferred</div>
                                                        @elseif ($value->status == 3)
                                                            <div class="badge badge-success badge-shadow">Promoted</div>
                                                        @elseif ($value->status == 4)
                                                            <div class="badge badge-warning badge-shadow">Resigned</div>
                                                        @else
                                                            <div class="badge badge-dark badge-shadow">Suspended</div>
                                                        @endif
                                                    </td>


                                            <td>{{ $value->created_at }}</td>
                                            <td>
            @if ($value->createdBy)
                {{ $value->createdBy->name }}
            @else
                N/A
            @endif
        </td>
                                                
                                                @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
                                               
                                                <td align="center">
                                                        <div class="dropdown">
                                                            <button class="btn btn-link text-dark" data-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <!-- View permission -->
                                                                @if ($PermissionView)
                                                                    <a href="{{ route('judge.view', $value->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="fas fa-eye"></i> View
                                                                    </a>
                                                                @endif
                                                                        <a href="{{ route('judge.update_request', $value->id) }}"
                                                                            class="dropdown-item">
                                                                            <i class="fas fa-edit"></i> Edit Request
                                                                        </a>
                                                                <!-- Check if update_requested_at is not null -->
                                                                @if ($value->hasUpdateRequest)
                                                                    @if ($PermissionView)
                                                                        <a href="{{ route('judge.view_update_request', $value->id) }}" class="dropdown-item">
                                                                            <i class="fas fa-eye"></i>   View Update Request
                                                                        </a>
                                                                    @endif
                                                                @endif
                                                                @if ($PermissionEdit)
                                                                        <a href="{{ url('supreme/judge/edit/' . $value->id) }}"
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
                                                                    <a href="{{ url('supreme/judge/delete/' . $value->id) }}"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="return confirm('Are you sure you want to delete this judge?')">
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                            @endif
                                        </tr>
                                    @endforeach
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
