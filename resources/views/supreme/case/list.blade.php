@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 style="margin: 0px 0px -30px 15px;">Search Case</h4>
                        </div>
                        <form method="get" action="">
    <div class="card-body">
        <div class="row">
            <div class="form-column" style="margin:0px 0px 0px 30px;">
                <label for="case-province">Case Province</label>
                <select class="form-control" name="case_province" id="case-province">
                    <option value="">Select Province</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->id }}" {{ request('case_province') == $province->id ? 'selected' : '' }}>
                            {{ $province->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger">{{ $errors->first('case_province') }}</small>
            </div>

            <div class="form-column" style="margin:0px 0px 0px 30px;">
                <label for="case-district">Case District</label>
                <select class="form-control" name="case_district" id="case-district">
                    <option value="">Select Province First</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}" {{ request('case_district') == $district->id ? 'selected' : '' }}>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger">{{ $errors->first('case_district') }}</small>
            </div>

            <div class="form-column" style="margin:0px 0px 0px 30px;">
                <label for="case-municipality">Case Municipality</label>
                <select class="form-control" name="case_municipality" id="case-municipality">
                    <option value="">Select District First</option>
                    @foreach ($municipalities as $municipality)
                        <option value="{{ $municipality->id }}" {{ request('case_municipality') == $municipality->id ? 'selected' : '' }}>
                            {{ $municipality->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger">{{ $errors->first('case_municipality') }}</small>
            </div>

            <div class="form-column" style="margin:0px 0px 0px 30px;">
                <label for="case-ward">Case Ward</label>
                <select class="form-control" name="case_ward" id="case-ward">
                    <option value="">Select Municipality First</option>
                    @foreach ($wards as $ward)
                        <option value="{{ $ward->id }}" {{ request('case_ward') == $ward->id ? 'selected' : '' }}>
                            {{ $ward->ward_number }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger">{{ $errors->first('case_ward') }}</small>
            </div>

            <div class="form-group" style="margin: 30px 0px 0px 50px;">
                <button class="btn btn-primary" type="submit">Search</button>
                <a href="{{url('supreme/case/list')}}" class="btn btn-success">Reset</a>
            </div>
        </div>
    </div>
</form>

                    </div>
                    @include('_message')

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Case List</h4>
                            @if ($PermissionAdd)
                                <a class="btn btn-primary btn-sm" href="{{ url('supreme/case/add') }}" style="padding: 5px 25px;">Add</a>
                            @endif
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Case Name</th>
                                            <th>District Court</th>
                                            <th>Created By</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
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
                                                    @if ($value->case_priority == 0)
                                                        <div class="badge badge-secondary badge-shadow">High</div>
                                                    @elseif ($value->case_priority == 1)
                                                        <div class="badge badge-warning badge-shadow">Medium</div>
                                                    @else
                                                        <div class="badge badge-success badge-shadow">Low</div>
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

                                                @if ($PermissionEdit || $PermissionDelete|| $PermissionView)
                                                    <td align="center">
                                                        <div class="dropdown">
                                                            <button class="btn btn-link text-dark" data-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                @if ($PermissionView)
                                                                    <a href="{{ route('case.view', $value->id) }}" class="dropdown-item">
                                                                        <i class="fas fa-eye"></i> View
                                                                    </a>
                                                                @endif
                                                                @if ($value->hasUpdateRequest)
                                                                    <a href="{{ route('case.view_update_request', $value->id) }}" class="dropdown-item">
                                                                        <i class="fas fa-eye"></i> View Update Request
                                                                    </a>
                                                                @endif
                                                                @if ($PermissionEdit)
                                                                    <a href="{{ url('supreme/case/edit/' . $value->id) }}" class="dropdown-item">
                                                                        <i class="fas fa-edit"></i> Edit
                                                                    </a>
                                                                @endif
                                                                @if ($PermissionDelete)
                                                                    <a href="{{ url('supreme/case/delete/' . $value->id) }}" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this case?')">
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

<script>
    $(document).ready(function () {
        // Fetch districts based on temporary province
        $('#case-province').on('change', function () {
            var provinceId = this.value;
            $("#case-district").html('<option value="">Select District</option>');
            $("#case-municipality").html('<option value="">Select District First</option>');
            $("#case-ward").html('<option value="">Select Municipality First</option>');

            if (provinceId) {
                $.ajax({
                    url: "{{ url('get-districts-by-province') }}",
                    type: "POST",
                    data: {
                        province_id: provinceId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.districts, function (key, value) {
                            $("#case-district").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch municipalities based on temporary district
        $('#case-district').on('change', function () {
            var districtId = this.value;
            $("#case-municipality").html('<option value="">Select Municipality</option>');
            $("#case-ward").html('<option value="">Select Municipality First</option>');

            if (districtId) {
                $.ajax({
                    url: "{{ url('get-municipalities-by-district') }}",
                    type: "POST",
                    data: {
                        district_id: districtId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.municipalities, function (key, value) {
                            $("#case-municipality").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch wards based on temporary municipality
        $('#case-municipality').on('change', function () {
            var municipalityId = this.value;
            $("#case-ward").html('<option value="">Select Ward</option>');

            if (municipalityId) {
                $.ajax({
                    url: "{{ url('get-wards-by-municipality') }}",
                    type: "POST",
                    data: {
                        municipality_id: municipalityId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.wards, function (key, value) {
                            $("#case-ward").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                        });
                    }
                });
            }
        });
    });
</script>

@endsection
