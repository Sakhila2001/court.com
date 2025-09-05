@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card card">
                   


                    </div>
                    @include('_message')

                    <div class="card">
                     
                    <div class="card-body">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4>Case Slide List</h4>
                                <div class="float-right" style="margin:0px 0px 0px 20px;">
    <form method="GET" action="{{ url('supreme/case_slide/list') }}">
        <div class="input-group">
            <input type="text" name="case_number" value="{{ request('case_number') }}" class="form-control" placeholder="Search By Case Number" size="20" style="border-radius:50px 0px 0px 50px;">
            <div class="input-group-append">
                <button class="btn btn-primary" style="border-radius:0px 50px 50px 0px;"><i class="fas fa-search"></i></button>
            </div>
        </div>
    </form>
</div>
                                </div>
                            <div class="table-responsive">
                            <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Case Name</th>
                                            <th>District Court</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            @if($PermissionEdit)

                                                <th scope="col" style="text-align:center;">Action</th>
                                                @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($getRecord as $key => $value)
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>
                                                    @if ($value->DistrictCourtID)
                                                        {{ $value->DistrictCourtID->name }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($value->createdBy)
                                                        {{ $value->createdBy->name }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                
                                                <td>
                                                    @if ($value->status == 0)
                                                        <div class="badge badge-secondary badge-shadow">Pending</div>
                                                    @elseif ($value->status == 1)
                                                        <div class="badge badge-warning badge-shadow">Under Trial</div>
                                                    @elseif ($value->status == 2)
                                                        <div class="badge badge-danger badge-shadow">Dismissed</div>
                                                    @elseif ($value->status == 3)
                                                        <div class="badge badge-info badge-shadow">Concluded</div>
                                                    @else
                                                        <div class="badge badge-success badge-shadow">Reopened</div>
                                                    @endif
                                                </td>
                                                <td>{{ $value->created_at->format('Y-m-d H:i:s') }}</td>

                                                <td style="text-align:center;">
                                            @if($PermissionEdit)
                                            <a href="{{ url('supreme/case_slide/edit', $value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            @endif

                                        </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <nav aria-label="Case pagination">
                                <ul class="pagination justify-content-end">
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
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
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
