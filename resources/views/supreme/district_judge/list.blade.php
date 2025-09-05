@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    @include('_message') <!-- Include messages for success or error -->

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Judge List</h4>
                            @if ($PermissionAdd)
                                <a class="btn btn-primary btn-sm" href="{{ url('supreme/district_judge/add') }}">Add</a>
                            @endif
                        </div>

                        <div class="card-body">
                            @if ($getRecord->isEmpty())
                                <div class="text-center">
                                    <p>No records found.</p>
                                </div>
                            @else
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">District Judge</th>
                                            <th scope="col">Team Members</th>
                                            <th scope="col">Team names</th>
                                            <th scope="col">Court</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Date</th>
                                            @if ($PermissionEdit || $PermissionDelete)
                                                <th scope="col">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($getRecord as $index => $value)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <!-- District Judge Name -->
                                                <td>{{ $value->name }}</td>
                                                <!-- Team Members -->
                                                <td>
                    @foreach($value->judge_pics as $pic)
                        @if($pic)
                            <img src="{{ $pic }}" 
                                 alt="Profile Picture" 
                                 style="height: 50px; width:50px; border-radius:50%; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); margin-right: 5px;">
                        @else
                            <span>No Picture</span>
                        @endif
                    @endforeach
                </td>
                                                <td>
                                                    @foreach ($value->judges as $judge)
                                                        {{ $judge->first_name }} {{ $judge->middle_name ?? '' }} {{ $judge->last_name }}<br>
                                                    @endforeach
                                                </td>
                                                <!-- Court Name -->
                                                <td>{{ $value->court->name ?? 'No Court Assigned' }}</td>
                                                <!-- Status -->
                                                <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>
                                                <!-- Date -->
                                                <td>{{ $value->created_at->format('d M, Y') }}</td>
                                                <!-- Actions -->
                                                @if ($PermissionEdit || $PermissionDelete)
                                                    <td>
                                                        @if ($PermissionEdit)
                                                            <a href="{{ url('supreme/district_judge/edit/' . $value->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                        @endif
                                                        @if ($PermissionDelete)
                                                            <a href="{{ url('supreme/district_judge/delete/' . $value->id) }}"
                                                               class="btn btn-sm btn-danger"
                                                               onclick="return confirm('Are you sure you want to delete this District Judge?')">Delete</a>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <!-- Pagination Section -->
                                <nav aria-label="Pagination">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item {{ $getRecord->onFirstPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $getRecord->previousPageUrl() }}">Previous</a>
                                        </li>
                                        @foreach ($getRecord->getUrlRange(1, $getRecord->lastPage()) as $page => $url)
                                            <li class="page-item {{ $page == $getRecord->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endforeach
                                        <li class="page-item {{ $getRecord->hasMorePages() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $getRecord->nextPageUrl() }}">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

@endsection