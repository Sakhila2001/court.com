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
                                                class="form-control" readonly>
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="case_number">Case Number<span style="color:red;">*</span></label>
                                            <input type="text" name="case_number" id="case_number" value="{{ $getRecord->case_number}}"
                                                class="form-control" readonly>
                                            <small class="text-danger">{{ $errors->first('case_number') }}</small>
                                        </div>
                                      
                                    </div>

                                  

                                    <div class="form-row">

                                        <div class="form-column">
                                        <label for="case_category_id">Case Category<span style="color:red;">*</span></label>
                                        <select class="form-control" id="case-category-dropdown" name="case_category_id" disabled>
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
                                            <select class="form-control" id="case-sub-category-dropdown" name="case_sub_category_id" disabled>
                                                <option value="">Select Case Sub Category</option>
                                                @foreach ($subcategorys as $subcategory)
                                                    <option value="{{ $subcategory->id }}" {{ $getRecord->case_sub_category_id == $subcategory->id ? 'selected' : '' }}>
                                                        {{ $subcategory->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

</div>



                                    <div class="form-row">
                                        
                                                                            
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
                                    <a href="{{ url('supreme/case_slide/list') }}" class="btn btn-secondary">Cancel</a>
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




<button type="button" onclick="addField()">Add New Row</button>


@endsection