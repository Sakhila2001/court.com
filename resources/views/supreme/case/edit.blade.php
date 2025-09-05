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

                        <form action="" method="post" enctype="multipart/form-data">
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
                                            <input type="text" name="name" id="name" value="{{ $getRecord->name}}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="case_number">Case Number<span style="color:red;">*</span></label>
                                            <input type="text" name="case_number" id="case_number" value="{{ $getRecord->case_number}}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('case_number') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="filling_date">Filling Date<span style="color:red;">*</span></label>
                                            <input type="date" name="filling_date" id="filling_date" value="{{$getRecord->filling_date}}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('filling_date') }}</small>
                                        </div>




                                    </div>

                                    
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="plaintiff_name">Plaintiff Name<span style="color:red;">*</span></label>
                                            <input type="text" name="plaintiff_name" id="plaintiff_name" value="{{$getRecord->plaintiff_name}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('plaintiff_name') }}</small>
                                        </div>
                                        <!-- Witnesses -->
                                    <div class="form-column">
                                        <label for="witnesses" style="display: block; margin-bottom: 5px;">Witnesses</label>
                                        <input type="text" name="witnesses" id="witnesses" value="{{ old('witnesses', $getRecord->witnesses) }}" class="form-control" style="width: 100%;">
                                        <small class="text-danger">{{ $errors->first('witnesses') }}</small>
                                    </div>
                                        
                                        <div class="form-column">
                                            <label for="courtroom_number">Courtroom Number<span style="color:red;">*</span></label>
                                            <input type="text" name="courtroom_number" id="courtroom_number" value="{{$getRecord->courtroom_number}}"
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
                                                <option value="{{ $category->id }}" {{ $getRecord->case_category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="form-column">
                                        <label for="case_sub_category_id">Case Sub Category</label>
                                            <select class="form-control" id="case-sub-category-dropdown" name="case_sub_category_id">
                                                <option value="">Select Case Sub Category</option>
                                                @foreach ($subcategorys as $subcategory)
                                                    <option value="{{ $subcategory->id }}" {{ $getRecord->case_sub_category_id == $subcategory->id ? 'selected' : '' }}>
                                                        {{ $subcategory->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
<!-- Case Priority -->
<div class="form-column">
    <label for="case_priority" style="display: block; margin-bottom: 5px;">Case Priority <span style="color: red;">*</span></label>
    <select class="form-control" name="case_priority" id="case_priority" style="width: 100%;">
        <option value="">Select Priority</option>
        <option {{ (old('case_priority', $getRecord->case_priority) == '0') ? 'selected' : '' }} value="0">High</option>
        <option {{ (old('case_priority', $getRecord->case_priority) == '1') ? 'selected' : '' }} value="1">Medium</option>
        <option {{ (old('case_priority', $getRecord->case_priority) == '2') ? 'selected' : '' }} value="2">Low</option>
    </select>
    <small class="text-danger">{{ $errors->first('case_priority') }}</small>
</div>
</div>

<div class="form-row" style="display: flex; gap: 15px; flex-wrap: wrap;">
  <!-- Case Summary -->
<div class="form-column" style="flex: 1;">
    <label for="case_summary" style="display: block; margin-bottom: 5px;">Case Summary</label>
    <textarea name="case_summary" id="case_summary" cols="30" rows="4" style="width: 100%;">{{ old('case_summary', $getRecord->case_summary) }}</textarea>
    <small class="text-danger">{{ $errors->first('case_summary') }}</small>
</div>




</div>
<div class="form-row">


                                        <div class="form-column">
    <label for="case-province">Case Province<span style="color:red;">*</span></label>
    <select class="form-control" name="case_province" id="case-province">
        <option value="">Select Province</option>
        @foreach ($provinces as $province)
            <option value="{{ $province->id }}" 
                    {{ $old_case_province == $province->id ? 'selected' : '' }}>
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
        @foreach ($districts as $district)
            <option value="{{ $district->id }}" 
                    {{ $old_case_district == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('case_district') }}</small>
</div>
                                       
                                    <div class="form-column">
    <label for="case-municipality">Case Municipality</label>
    <select class="form-control" name="case_municipality" id="case-municipality">
        <option value="">Select District First</option>
        @foreach ($municipalities as $municipality)
            <option value="{{ $municipality->id }}" 
                    {{ $old_case_municipality == $municipality->id ? 'selected' : '' }}>
                {{ $municipality->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('case_municipality') }}</small>
</div>
</div>
<div class="form-row">

<div class="form-column">
    <label for="case-ward">Case Ward<span style="color:red;">*</span></label>
    <select class="form-control" name="case_ward" id="case-ward">
        <option value="">Select Municipality First</option>
        @foreach ($wards as $ward)
            <option value="{{ $ward->id }}" 
                    {{ $old_case_ward == $ward->id ? 'selected' : '' }}>
                {{ $ward->ward_number }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('case_ward') }}</small>
</div>
<div class="form-column">
                                            <label for="case_street">Case Street/Village<span style="color:red;">*</span></label>
                                            <input type="text" name="case_street" id="case_street" value="{{$getRecord->case_street}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('case_street') }}</small>
                                        </div>
                                        <div class="form-column">
                                           
                                        </div>
</div>
<div class="form-row">

<div class="form-column" style="flex:80;" >
<label for="address">Case Landmark<span style="color:red;">*</span></label>
                                            <input type="text" name="address" id="address" value="{{$getRecord->address}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('address') }}</small>
                                        </div>
                                       
<div class="form-column">
                <label for="district_court_id">District Court</label>
                <select name="district_court_id" id="district_court_id" class="form-control">
                    <option value="">Select District Court</option>
                    @foreach ($districtCourts as $districtCourt)
                        <option value="{{ $districtCourt->id }}"
                                {{ old('district_court_id', $getRecord->district_court_id) == $districtCourt->id ? 'selected' : '' }}>
                            {{ $districtCourt->name }}
                        </option>
                    @endforeach
                </select>
            </div>
                                    </div>

                                    <div class="form-row">
                                        
                                        <div class="form-column">
                                            <label for="hearing_date">Hearing Date<span style="color:red;">*</span></label>
                                            <input type="date" name="hearing_date" id="hearing_date" value="{{$getRecord->hearing_date}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('hearing_date') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label>File</label>
                                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                                            @if ($getRecord->file_name)
                                                <p>Current File: <a href="{{ url('public/uploads/' . $getRecord->file_name) }}" target="_blank">{{ $getRecord->file_original_name }}</a></p>
                                            @endif
                                            @error('file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-column">
                                            <label for="status">Status<span style="color:red;">*</span></label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="">Select Status</option>
                                                <option {{(old('status',$getRecord->status) == '0') ? 'selected' : ''}} value="0">Pending
                                                </option>
                                                <option {{(old('status',$getRecord->status) == '1') ? 'selected' : ''}} value="1">Under
                                                    Trial</option>
                                                <option {{(old('status',$getRecord->status) == '2') ? 'selected' : ''}} value="2">Dismissed
                                                </option>
                                                <option {{(old('status',$getRecord->status) == '3') ? 'selected' : ''}} value="3">Concluded
                                                </option>
                                                <option {{(old('status',$getRecord->status) == '4') ? 'selected' : ''}} value="4">Reopened
                                                </option>


                                            </select>
                                            <small class="text-danger">{{ $errors->first('status') }}</small>
                                        </div>

                                </div>

                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
</div>
                                <div id="status-dependent-fields">



<div id="dissmissed-fields" style="display: none;">
<div class="form-row">
<div class="form-column"></div>
<div class="form-column"> 
    <label for="dismissed_date">Dismissed Date<span style="color:red;">*</span></label>
<input type="date" name="dismissed_date" id="dismissed_date" class="form-control" value="{{ old('dismissed_date', $getRecord->dismissed_date) }}">
<small class="text-danger">{{ $errors->first('dismissed_date') }}</small>
</div> 
<div class="form-column"><label for="dismissed_reason">Reason for dissmissal</label>
       <input type="text" name="dismissed_reason" id="dismissed_reason" class="form-control" value="{{ old('dismissed_reason', $getRecord->dismissed_reason)}}">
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
<input type="date" name="concluded_date" id="concluded_date" class="form-control" value="{{ old('concluded_date', $getRecord->concluded_date) }}">
<small class="text-danger">{{ $errors->first('concluded_date') }}</small>

</div>
<div class="form-column">
<label for="concluded_decision">Concluded Decision<span style="color:red;">*</span></label>
<input type="text" name="concluded_decision" id="concluded_decision" class="form-control" value="{{ old('concluded_decision', $getRecord->concluded_decision) }}">
<small class="text-danger">{{ $errors->first('concluded_decision') }}</small>
</div>
</div>
</div>

<!-- Date of Resignation and Resignation Cause -->
<div id="reopened-fields" style="display: none;">
<div class="form-row">
<div class="form-column">
<label for="reopened_date">Reopened Date<span style="color:red;">*</span></label>
<input type="date" name="reopened_date" id="reopened_date" class="form-control" value="{{ old('reopened_date', $getRecord->reopened_date) }}">
<small class="text-danger">{{ $errors->first('reopened_date') }}</small>
</div>
<div class="form-column">
<label for="reopened_by">Reopened By<span style="color:red;">*</span></label>
<input type="text" name="reopened_by" id="reopened_by" class="form-control" value="{{ old('reopened_by', $getRecord->reopened_by) }}">
<small class="text-danger">{{ $errors->first('reopened_by') }}</small>
</div>

<div class="form-column">
<label for="reopened_reason">Reopened Reason<span style="color:red;">*</span></label>
<input type="text" name="reopened_reason" id="reopened_reason" class="form-control" value="{{ old('reopened_reason', $getRecord->reopened_reason) }}">
<small class="text-danger">{{ $errors->first('reopened_reason') }}</small>
</div>
</div>
</div>

<!-- Date of Suspension and Suspension Cause -->

</div>

                                    <!-- <h6 align="center">Citizenship Deiails</h6> -->
                                </div>
                                <!-- Container for Dynamic Form -->



                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>




                                </div>



                                <!-- Footer Buttons -->
                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" type="submit">Update</button>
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
    // Handle dynamic field display based on status selection
    document.getElementById('status').addEventListener('change', function () {
        const statusValue = this.value;

        // Hide all fields initially
        const allFields = ['dissmissed-fields', 'concluded-fields', 'reopened-fields'];
        allFields.forEach(id => document.getElementById(id).style.display = 'none');

        // Show fields based on selected status
        if (statusValue === '2') {
            document.getElementById('dissmissed-fields').style.display = 'block';
        } else if (statusValue === '3') {
            document.getElementById('concluded-fields').style.display = 'block';
        } else if (statusValue === '4') {
            document.getElementById('reopened-fields').style.display = 'block';
        } 
    });

    // Call once to apply the appropriate fields based on existing status
    document.getElementById('status').dispatchEvent(new Event('change'));
</script>


<script>
    $(document).ready(function () {
        // Fetch and populate subcategories based on selected category
        function loadSubcategories(categoryId, selectedSubcategoryId = null) {
            $("#case-sub-category-dropdown").html('');
            if (categoryId) {
                $.ajax({
                    url: "{{ route('api.subcategories') }}",
                    type: "GET",
                    data: { category_id: categoryId },
                    dataType: 'json',
                    success: function (response) {
                        $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
                        $.each(response, function (key, value) {
                            const isSelected = selectedSubcategoryId == value.id ? 'selected' : '';
                            $('#case-sub-category-dropdown').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
            }
        }

        // Initial load of subcategories based on the existing record
        const initialCategoryId = "{{ $getRecord->case_category_id }}";
        const initialSubcategoryId = "{{ $getRecord->case_sub_category_id }}";
        loadSubcategories(initialCategoryId, initialSubcategoryId);

        // Reload subcategories when category is changed
        $('#case-category-dropdown').on('change', function () {
            const categoryId = this.value;
            loadSubcategories(categoryId);
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const caseProvinceDropdown = document.getElementById('case-province');
        const caseDistrictDropdown = document.getElementById('case-district');
        const caseMunicipalityDropdown = document.getElementById('case-municipality');
        const caseWardDropdown = document.getElementById('case-ward');

        // Get the old values from the backend (use `old()` function)
        const oldCaseProvince = @json(old('case_province', $getRecord->case_province_id ?? ''));
        const oldCaseDistrict = @json(old('case_district', $getRecord->case_district_id ?? ''));
        const oldCaseMunicipality = @json(old('case_municipality', $getRecord->case_municipality_id ?? ''));
        const oldCaseWard = @json(old('case_ward', $getRecord->case_ward_id ?? ''));

        // Set the old values to the dropdowns if they exist
        if (oldCaseProvince) {
            caseProvinceDropdown.value = oldCaseProvince;
            loadCaseDistricts(oldCaseProvince);
        }

        if (oldCaseDistrict) {
            caseDistrictDropdown.value = oldCaseDistrict;
            loadCaseMunicipalities(oldCaseDistrict);
        }

        if (oldCaseMunicipality) {
            caseMunicipalityDropdown.value = oldCaseMunicipality;
            loadCaseWards(oldCaseMunicipality);
        }

        if (oldCaseWard) {
            caseWardDropdown.value = oldCaseWard;
        }

        // Function to load districts based on the selected province
        function loadCaseDistricts(provinceId) {
            caseDistrictDropdown.innerHTML = '<option value="">Loading...</option>';
            caseMunicipalityDropdown.innerHTML = '<option value="">Select District First</option>';
            caseWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

            if (provinceId) {
                fetch(`/api/districts/${provinceId}`)
                    .then(response => response.json())
                    .then(data => {
                        caseDistrictDropdown.innerHTML = '<option value="">Select District</option>';
                        data.forEach(district => {
                            caseDistrictDropdown.innerHTML += `<option value="${district.id}" ${district.id == oldCaseDistrict ? 'selected' : ''}>${district.name}</option>`;
                        });
                    });
            } else {
                caseDistrictDropdown.innerHTML = '<option value="">Select Province First</option>';
            }
        }

        // Function to load municipalities based on the selected district
        function loadCaseMunicipalities(districtId) {
            caseMunicipalityDropdown.innerHTML = '<option value="">Loading...</option>';
            caseWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

            if (districtId) {
                fetch(`/api/municipalities/${districtId}`)
                    .then(response => response.json())
                    .then(data => {
                        caseMunicipalityDropdown.innerHTML = '<option value="">Select Municipality</option>';
                        data.forEach(municipality => {
                            caseMunicipalityDropdown.innerHTML += `<option value="${municipality.id}" ${municipality.id == oldCaseMunicipality ? 'selected' : ''}>${municipality.name}</option>`;
                        });
                    });
            } else {
                caseMunicipalityDropdown.innerHTML = '<option value="">Select District First</option>';
            }
        }

        // Function to load wards based on the selected municipality
        function loadCaseWards(municipalityId) {
            caseWardDropdown.innerHTML = '<option value="">Loading...</option>';

            if (municipalityId) {
                fetch(`/api/wards/${municipalityId}`)
                    .then(response => response.json())
                    .then(data => {
                        caseWardDropdown.innerHTML = '<option value="">Select Ward</option>';
                        data.forEach(ward => {
                            caseWardDropdown.innerHTML += `<option value="${ward.id}" ${ward.id == oldCaseWard ? 'selected' : ''}>${ward.ward_number}</option>`;
                        });
                    });
            } else {
                caseWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';
            }
        }

        // Event listeners for dynamic updates
        caseProvinceDropdown.addEventListener('change', function () {
            const provinceId = this.value;
            loadCaseDistricts(provinceId);
        });

        caseDistrictDropdown.addEventListener('change', function () {
            const districtId = this.value;
            loadCaseMunicipalities(districtId);
        });

        caseMunicipalityDropdown.addEventListener('change', function () {
            const municipalityId = this.value;
            loadCaseWards(municipalityId);
        });
    });
</script>


<button type="button" onclick="addField()">Add New Row</button>


@endsection