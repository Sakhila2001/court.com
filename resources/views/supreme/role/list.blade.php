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
                            <h4>Role List</h4>
                            @if ($PermissionAdd)
                            <a class="btn btn-primary btn-sm" href="{{ url('supreme/role/add') }}" style="padding: 5px 25px;">Add</a>
                            @endif
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Date</th>
                                        @if ($PermissionEdit || $PermissionDelete)
                                        <th scope="col">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($getRecord as $index => $value)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <!-- This will show the serial number starting from 1 -->
                                            <td>{{ $value->name }}</td>
                                            <td>{{ $value->created_at }}</td>
                                            @if ($PermissionEdit || $PermissionDelete)
                                                <td align="center">
                                                    @if ($PermissionEdit)
                                                        <a href="{{ url('supreme/role/edit/'.$value->id) }}" class="btn btn-primary">Edit</a>
                                                    @endif
                                                    @if ($PermissionDelete)
                                                        <a href="{{ url('supreme/role/delete/'.$value->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                                    @endif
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
