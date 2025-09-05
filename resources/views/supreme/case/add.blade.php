@extends('supreme.layouts.app')
@section('content')
<style>
    .dynamic-form-container {
        display: flex;
        flex-wrap: wrap;
    }

    .form-row {
        display: flex;
        width: 100%;
        margin-bottom: 15px;
    }

    .form-column {
        flex: 1 1 33%;
        /* Ensure 3 items in a row */
        padding: 0 15px;
    }

    .form-column input,
    .form-column select {
        width: 100%;
    }

    @media (max-width: 768px) {
        .form-column {
            flex: 1 1 100%;
            /* On smaller screens, stack the columns */
        }
    }
</style>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="text-align:center;">
                            <h4>Case Form</h4>
                        </div>

                        <form action="{{ route('case.insert') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div>
                                    <h6 align="center">case Information</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="name">Case Name<span style="color:red;">*</span></label>
                                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="case_number">Case Number<span style="color:red;">*</span></label>
                                            <input type="text" name="case_number" id="case_number" value="{{ old('case_number') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('case_number') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="filling_date">Filling Date<span style="color:red;">*</span></label>
                                            <input type="date" name="filling_date" id="filling_date" value="{{ old('filling_date') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('filling_date') }}</small>
                                        </div>

                                    </div>

                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="plaintiff_name">Plaintiff Name<span style="color:red;">*</span></label>
                                            <input type="text" name="plaintiff_name" id="plaintiff_name" value="{{ old('plaintiff_name') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('plaintiff_name') }}</small>
                                        </div>
                                     
                                        <!-- Witnesses -->
                                        <div class="form-column">
                                            <label for="witnesses" style="display: block; margin-bottom: 5px;">Witnesses</label>
                                            <input type="text" name="witnesses" id="witnesses" value="{{ old('witnesses') }}" class="form-control" style="width: 100%;">
                                            <small class="text-danger">{{ $errors->first('witnesses') }}</small>
                                        </div>



                                        <div class="form-column">
                                            <label for="courtroom_number">Courtroom Number<span style="color:red;">*</span></label>
                                            <input type="text" name="courtroom_number" id="courtroom_number" value="{{ old('courtroom_number') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('courtroom_number') }}</small>
                                        </div>




                                    </div>
                                    
                                    <div class="form-row">
 
<div class="form-column">
                                    <label for="case_category_id">Case Category<span style="color:red;">*</span></label>
        <select class="form-control" id="case-category-dropdown" name="case_category_id">
            <option value="">Select Case Category</option>
            @foreach ($categorys as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-column">
    <label for="case_sub_category_id">Case Sub Category</label>
        <select class="form-control" id="case-sub-category-dropdown" name="case_sub_category_id">
            <option value="">Select Case Sub Category</option>
        </select>
        </div>
                  
<!-- Case Priority -->
<div class="form-column">
    <label for="case_priority" style="display: block; margin-bottom: 5px;">Case Priority <span style="color: red;">*</span></label>
    <select class="form-control" name="case_priority" id="case_priority" style="width: 100%;">
        <option value="">Select Priority</option>
        <option {{ (old('case_priority') == '0') ? 'selected' : '' }} value="0">High</option>
        <option {{ (old('case_priority') == '1') ? 'selected' : '' }} value="1">Medium</option>
        <option {{ (old('case_priority') == '2') ? 'selected' : '' }} value="2">Low</option>
    </select>
    <small class="text-danger">{{ $errors->first('case_priority') }}</small>
</div>
</div>

                                    <div class="form-row">

                                     
         <!-- Case Summary -->
         <div class="form-column" style="flex:80;" >
         <label for="case_summary" style="display: block; margin-bottom: 5px;">Case Summary</label>
    <textarea name="case_summary" id="case_summary" cols="30" rows="4" style="width: 100%;">{{ old('case_summary') }}</textarea>
    <small class="text-danger">{{ $errors->first('case_summary') }}</small>
</div>
<div class="form-column">
</div>
</div>
<div class="form-row">
        
        <div class="form-column">
    <label for="case-province">Case Province<span style="color:red;">*</span></label>
    <select class="form-control" name="case_province" id="case-province">
        <option value="">Select Province</option>
        @foreach ($provinces as $province)
            <option value="{{ $province->id }}" {{ old('case_province') == $province->id ? 'selected' : '' }}>
                {{ $province->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('case_province') }}</small>
</div>

<div class="form-column">
    <label for="case-district">Case District<span style="color:red;">*</span></label>
    <select class="form-control" name="case_district" id="case-district">
        <option value="">Select Province First</option>
    </select>
    <small class="text-danger">{{ $errors->first('case_district') }}</small>
</div>
       
        <div class="form-column">
    <label for="case-municipality">Case Municipality</label>
    <select class="form-control" name="case_municipality" id="case-municipality">
        <option value="">Select District First</option>
    </select>
    <small class="text-danger">{{ $errors->first('case_municipality') }}</small>
</div>
</div>
<div class="form-row">

<div class="form-column">
    <label for="case-ward">Case Ward<span style="color:red;">*</span></label>
    <select class="form-control" name="case_ward" id="case-ward">
        <option value="">Select Municipality First</option>
    </select>
    <small class="text-danger">{{ $errors->first('case_ward') }}</small>
</div>

<div class="form-column">
    <label for="case_street">Case Street<span style="color:red;">*</span></label>
    <input type="text" name="case_street" id="case_street" class="form-control">
    <small class="text-danger">{{ $errors->first('case_street') }}</small>
</div>
<div class="form-column">

</div>
      </div>
      <div class="form-row">


        
         <div class="form-column" style="flex:80;" >
                                            <label for="address">Case Landmark<span style="color:red;">*</span></label>
                                            <input type="text" name="address" id="address" value="{{old('address')}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('address') }}</small>
                                        </div>
                                                                  
<div class="form-column">
    <label for="district_court_id">District Court</label>
    <select name="district_court_id" id="district_court_id" class="form-control">
        <option value="">Select District Court</option>
        @foreach ($districtCourts as $districtCourt)
            <option value="{{ $districtCourt->id }}" 
                    {{ old('district_court_id', $selectedCourtId) == $districtCourt->id ? 'selected' : '' }}>
                {{ $districtCourt->name }}
            </option>
        @endforeach
    </select>
</div>
</div>
                                    <div class="form-row">
                                        
                                        <div class="form-column">
                                            <label for="hearing_date">Hearing Date<span style="color:red;">*</span></label>
                                            <input type="date" name="hearing_date" id="hearing_date" value="{{old('hearing_date')}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('hearing_date') }}</small>
                                        </div>
                                        <div class="form-column">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                            <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                            </symbol>

                            <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                            </symbol>
                        </svg>

                        {{-- Display alert message --}}
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible d-flex align-items-center" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                                    <use xlink:href="#check-circle-fill" />
                                </svg>
                                <div>
                                    {{ Session::get('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                        @elseif (Session::has('error'))
                            <div class="alert alert-danger d-flex alert-dismissible align-items-center" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>
                                <div>
                                    {{ Session::get('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                        @endif


                                <label> File </label>
                                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                                            @error('file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror

                        </div>
                                        <div class="form-column">
                                            <label for="status">Status<span style="color:red;">*</span></label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="">Select Status</option>
                                                <option {{(old('status') == '0') ? 'selected' : ''}} value="0">Pending
                                                </option>
                                                <option {{(old('status') == '1') ? 'selected' : ''}} value="1">Under
                                                    Trial</option>
                                                <option {{(old('status') == '2') ? 'selected' : ''}} value="2">Dismissed
                                                </option>
                                                <option {{(old('status') == '3') ? 'selected' : ''}} value="3">Concluded
                                                </option>
                                                <option {{(old('status') == '4') ? 'selected' : ''}} value="4">Reopened
                                                </option>


                                            </select>
                                            <small class="text-danger">{{ $errors->first('status') }}</small>
                                        </div>

                                </div>


                                </div>


                                <div id="status-dependent-fields">



<div id="dissmissed-fields" style="display: none;">
<div class="form-row">
<div class="form-column"></div>
<div class="form-column"> 
    <label for="dismissed_date">Dismissed Date<span style="color:red;">*</span></label>
<input type="date" name="dismissed_date" id="dismissed_date" class="form-control" value="{{ old('dismissed_date') }}">
<small class="text-danger">{{ $errors->first('dismissed_date') }}</small>
</div> <div class="form-column"><label for="dismissed_reason">Reason for dissmissal</label>
       <input type="text" name="dismissed_reason" id="dismissed_reason" class="form-control" value="{{ old('dismissed_reason')}}">
        <small class="text-danger">{{ $errors->first('dismissed_reason') }}</small></div>



</div>


     <!-- Date of Retirement -->

</div>







<!-- Date of Promotion and Promotion Court -->
<div id="concluded-fields" style="display: none;">
<div class="form-row">
<div class="form-column"></div>
<div class="form-column">
<label for="concluded_date">Date of Conclusion<span style="color:red;">*</span></label>
<input type="date" name="concluded_date" id="concluded_date" class="form-control" value="{{ old('concluded_date') }}">
<small class="text-danger">{{ $errors->first('concluded_date') }}</small>

</div>
<div class="form-column">
<label for="concluded_decision">Concluded Decision<span style="color:red;">*</span></label>
<input type="text" name="concluded_decision" id="concluded_decision" class="form-control" value="{{ old('concluded_decision') }}">
<small class="text-danger">{{ $errors->first('concluded_decision') }}</small>
</div>
</div>
</div>

<!-- Date of Resignation and Resignation Cause -->
<div id="reopened-fields" style="display: none;">
<div class="form-row">
<div class="form-column">
<label for="reopened_date">Reopened Date<span style="color:red;">*</span></label>
<input type="date" name="reopened_date" id="reopened_date" class="form-control" value="{{ old('reopened_date') }}">
<small class="text-danger">{{ $errors->first('reopened_date') }}</small>
</div>
<div class="form-column">
<label for="reopened_by">Reopened By<span style="color:red;">*</span></label>
<input type="text" name="reopened_by" id="reopened_by" class="form-control" value="{{ old('reopened_by') }}">
<small class="text-danger">{{ $errors->first('reopened_by') }}</small>
</div>

<div class="form-column">
<label for="reopened_reason">Reopened Reason<span style="color:red;">*</span></label>
<input type="text" name="reopened_reason" id="reopened_reason" class="form-control" value="{{ old('reopened_reason') }}">
<small class="text-danger">{{ $errors->first('reopened_reason') }}</small>
</div>
</div>
</div>

<!-- Date of Suspension and Suspension Cause -->

</div>


                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>
                                    <!-- <h6 align="center">Citizenship Deiails</h6> -->
                                </div>
                                <!-- Container for Dynamic Form -->



                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>




                                </div>



                                <!-- Footer Buttons -->
                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" type="submit">Submit</button>
                                    <a href="{{ url('supreme/case/list') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    function addField() {
        const formRow = document.createElement('div');
        formRow.classList.add('form-row');

        // Add 3 columns
        for (let i = 0; i < 3; i++) {
            const formColumn = document.createElement('div');
            formColumn.classList.add('form-column');

            // Create a new input field (just as an example)
            const input = document.createElement('input');
            input.type = 'text';
            input.name = `new_field_${Date.now()}`; // Unique name for each field
            input.classList.add('form-control');
            formColumn.appendChild(input);

            formRow.appendChild(formColumn);
        }

        // Add the form row to the container
        document.querySelector('.dynamic-form-container').appendChild(formRow);
    }
</script>
<script>
    document.getElementById('status').addEventListener('change', function () {
        const statusValue = this.value;

        // Hide all fields initially
        document.getElementById('dissmissed-fields').style.display = 'none';
        document.getElementById('concluded-fields').style.display = 'none';
        document.getElementById('reopened-fields').style.display = 'none';

        // Show fields based on selected status
        if (statusValue === '2') {
            document.getElementById('dissmissed-fields').style.display = 'block';
        } else if (statusValue === '3') {
            document.getElementById('concluded-fields').style.display = 'block';
        } else if (statusValue === '4') {
            document.getElementById('reopened-fields').style.display = 'block';
        }
    });
</script>
<script>
    $(document).ready(function () {
        $('#case-category-dropdown').on('change', function () {
            var caseCategoryId = this.value;
            $("#case-sub-category-dropdown").html('');
            if (caseCategoryId) {
                $.ajax({
                    url: "{{ route('api.subcategories') }}",
                    type: "GET",
                    data: { category_id: caseCategoryId },
                    dataType: 'json',
                    success: function (response) {
                        $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
                        $.each(response, function (key, value) {
                            $('#case-sub-category-dropdown').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
            }
        });
    });
</script>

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

<button type="button" onclick="addField()">Add New Row</button>


@endsection