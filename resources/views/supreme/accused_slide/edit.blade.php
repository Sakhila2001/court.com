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
                            <h4>Accused Form</h4>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="name">First Name</label>
                                            <input type="text" name="name" id="name" value="{{ $accused->name }}" class="form-control" readonly>
                                        </div>
                                        <div class="form-column">
                                            <label for="mname">Middle Name</label>
                                            <input type="text" name="mname" id="mname" value="{{ $accused->mname }}" class="form-control" readonly>
                                        </div>
                                        <div class="form-column">
                                            <label for="lname">Last Name</label>
                                            <input type="text" name="lname" id="lname" value="{{ $accused->lname }}" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <!-- Second Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="profile_pic">Profile Picture</label>
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/app/public/' . $accused->profile_pic) }}"
                                                    alt="Profile Picture"
                                                    style="max-width: 100px; max-height: 100px; border: 1px solid #ddd;">
                                            </div>
                                            <small>Current profile picture (cannot be changed)</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="citizenship_number">Citizenship Number</label>
                                            <input type="text" name="citizenship_number" id="citizenship_number" value="{{ $accused->citizenship_number }}" class="form-control" readonly>
                                        </div>
                                        <div class="form-column">
                                            <label for="nin">National Identity Number(NIN-Enter Only Digits)</label>
                                            <input type="text" name="nin" id="nin" value="{{$accused->nin}}"
                                                class="form-control" readonly>
                                            <small class="text-danger">{{ $errors->first('nin') }}</small>
                                        </div>

                                    </div>



                                    <div class="form-row">
                                   <!-- District Court Dropdown -->
<div class="form-column">
    <label for="court_id">District Court</label>
    <select class="form-control" name="court_id" id="court_id" required>
        <option value="">Select District Court</option>
        @foreach ($districtCourts as $districtCourt)
            <option value="{{ $districtCourt->id }}" 
                {{ (old('court_id', $accused->court_id ?? '') == $districtCourt->id) ? 'selected' : '' }}>
                {{ $districtCourt->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('court_id') }}</small>
</div>

<!-- Case Dropdown -->
<div class="form-column">
    <label for="case_id">Case Name</label>
    <select class="form-control select2" name="case_id"
    id="case_id">
        <option value="">Select Case List</option>
        @foreach ($cases as $case)
            <option value="{{ $case->id }}" 
                {{ (old('case_id', $accused->case_id ?? '') == $case->id) ? 'selected' : '' }}>
                {{ $case->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('case_id') }}</small>
</div>
<div class="form-column">

</div>
        </div>
                                


                            <!-- Footer Buttons -->
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Update</button>
                                <a href="{{ url('supreme/accused_slide/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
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



@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // When a district court is selected, update the Case dropdown
        $('#court_id').change(function() {
            var courtId = $(this).val();

            if (courtId) {
                // Fetch Cases related to the selected District Court
                $.ajax({
                    url: "{{ route('case.getCasesByCourt') }}",
                    type: 'GET',
                    data: { district_court_id: courtId },
                    success: function(data) {
                        // Clear previous case options and append new ones
                        $('#case_id').html('<option value="">Select Case List</option>');
                        $.each(data.cases, function(key, value) {
                            $('#case_id').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                        });
                    }
                });
            } else {
                // If no district court selected, clear the Case dropdown
                $('#case_id').html('<option value="">Select Case List</option>');
            }
        });

        // Trigger the change event to load cases on page load if a district court is already selected
        var preSelectedCourtId = $('#court_id').val();
        if (preSelectedCourtId) {
            $('#court_id').trigger('change');
        }
    });
</script>
@endpush



<button type="button" onclick="addField()">Add New Row</button>


@endsection