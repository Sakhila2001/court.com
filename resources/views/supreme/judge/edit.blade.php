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
                            <h4>Edit Judge Form</h4>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div>
                                    <h6 align="center">Edit Judge Information</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="first_name">First Name<span style="color:red;">*</span></label>
                                            <input type="text" name="first_name" id="first_name" value="{{$getRecord->first_name }}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('first_name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="mname">Middle Name</label>
                                            <input type="text" name="middle_name" id="middle_name" value="{{ $getRecord->middle_name }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('middle_name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="last_name">Last Name<span style="color:red;">*</span></label>
                                            <input type="text" name="last_name" id="last_name" value="{{ $getRecord->last_name }}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('last_name') }}</small>
                                        </div>




                                    </div>

                                    <!-- Second Row -->
                                    <div class="form-row">

                                    <div class="form-column">
                <label for="date_of_appointment">
                    Date of Appointment (A.D):- mm/dd/YYYY <span style="color:red;">*</span>
                </label>
                <input type="date" name="date_of_appointment" id="date_of_appointment"
                    value="{{ old('date_of_appointment', $getRecord->date_of_appointment) }}" class="form-control" required 
                    max="{{ \Carbon\Carbon::today()->toDateString() }}">
                <small class="text-danger">{{ $errors->first('date_of_appointment') }}</small>
            </div>

                                        <div class="form-column">
                                        <label class="d-block">Gender<span style="color:red;">*</span></label>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="Male"
                                                {{ (old('gender', $getRecord->gender) == '0') ? 'checked' : '' }} value="0" required="required">
                                            <label class="form-check-label" for="Male">Male</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="Female"
                                                {{ (old('gender', $getRecord->gender) == '1') ? 'checked' : '' }} value="1">
                                            <label class="form-check-label" for="Female">Female</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="Other"
                                                {{ (old('gender', $getRecord->gender) == '2') ? 'checked' : '' }} value="2">
                                            <label class="form-check-label" for="Other">Other</label>
                                        </div>
                                        <small class="text-danger">{{ $errors->first('gender') }}</small>
                                    </div>

                                    <div class="form-column">
                                            <label for="email">Email<span style="color:red;">*</span></label>
                                            <input type="email" name="email" id="email" value="{{$getRecord->email }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('email') }}</small>
                                        </div>

                                    </div>
                                
                                    <div class="form-row">
                                    <div class="form-column">
                                                <label for="profile_pic">Profile Picture</label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($getRecord->profile_pic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $getRecord->profile_pic) }}" 
                                                            alt="Profile Picture" 
                                                            style="max-width: 50px; max-height: 150px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current profile picture</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="profile_pic" id="profile_pic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('profile_pic') }}</small>
                                            </div>


                                        <div class="form-column">

                                        <label>Phone Number<span style="color:red;">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <i class="fas fa-phone"></i>
                                                    </div>
                                                </div>
                                                <input type="text" value="{{ $getRecord->phone }}" name="phone"
                                                    class="form-control phone-number" required>
                                            </div>
                                            <small class="text-danger">{{ $errors->first('phone') }}</small>
                                        </div>
                                        <div class="form-column">
                                    <label for="active_service_years">Active Service Years<span style="color:red;">*</span></label>
                                    <input type="text" name="active_service_years" id="active_service_years" class="form-control" required readonly
                                        value="{{ old('active_service_years', $getRecord->active_service_years) }}">
                                    <small class="text-danger">{{ $errors->first('active_service_years') }}</small>
                                </div>


                                    </div>
                                    <div class="form-row">
                                        <div class="form-column">
                                           
                                        </div>

                                        <div class="form-column">
           
                                       </div>
                                        <div class="form-column">
                                           
                                        </div>
                                    </div>
                                </div>

                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>
                                    <h6 align="center">Citizenship Deiails</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="nin">National Identity Number(NIN-Enter Only Digits)<span style="color:red;">*</span></label>
                                            <input type="text" name="nin" id="nin" value="{{ $getRecord->nin  }}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('nin') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="citizenship_number">Citizenship Number<span style="color:red;">*</span></label>
                                            <input type="text" name="citizenship_number" id="citizenship_number" value="{{ $getRecord->citizenship_number  }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('citizenship_number') }}</small>
                                        </div>
                                       
                                        <div class="form-column">
                                            <label for="license_number">License Number</label>
                                            <input type="text" name="license_number" id="license_number" value="{{ $getRecord->license_number  }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('license_number') }}</small>
                                        </div>



                                    </div>

                                   
                                    <div class="form-row">
                                   
                                    <div class="form-column">
                                                        <label for="citizenship_number_frontpic">Citizenship Number Front Pic<span style="color:red;">*</span></label>

                                                        <!-- Display the previously uploaded image -->
                                                        @if(!empty($getRecord->citizenship_number_frontpic))
                                                            <div class="mb-2">
                                                                <img src="{{ asset('storage/app/public/' . $getRecord->citizenship_number_frontpic) }}" 
                                                                    alt="Profile Picture" 
                                                                    style="max-width: 50px; max-height: 150px; border: 1px solid #ddd;">
                                                            </div>
                                                        @endif
                                                        @if(!empty($getRecord->citizenship_number_frontpic))

                                                        <!-- File input for uploading a new image -->
                                                        <input type="file" name="citizenship_number_frontpic" id="citizenship_number_frontpic" class="form-control">
                                                        @endif
                                                        
                                                      
                                                        <small class="text-danger">{{ $errors->first('citizenship_number_frontpic') }}</small>
                                                    </div>
                                                    <div class="form-column">
                                                        <label for="citizenship_number_backpic">Citizenship Number Back Pic<span style="color:red;">*</span></label>

                                                        <!-- Display the previously uploaded image -->
                                                        @if(!empty($getRecord->citizenship_number_backpic))
                                                            <div class="mb-2">
                                                                <img src="{{ asset('storage/app/public/' . $getRecord->citizenship_number_backpic) }}" 
                                                                    alt="Profile Picture" 
                                                                    style="max-width: 50px; max-height: 150px; border: 1px solid #ddd;">
                                                            </div>
                                                        @endif
                                                        @if(!empty($getRecord->citizenship_number_backpic))

                                                        <!-- File input for uploading a new image -->
                                                        <input type="file" name="citizenship_number_backpic" id="citizenship_number_backpic" class="form-control">
                                                        @endif
                                                        
                                                      
                                                        <small class="text-danger">{{ $errors->first('citizenship_number_backpic') }}</small>
                                                    </div>


                                                    <div class="form-column">
                                                        <label for="nin_pic">NIN pic</label>

                                                        <!-- Display the previously uploaded image -->
                                                        @if(!empty($getRecord->nin_pic))
                                                            <div class="mb-2">
                                                                <img src="{{ asset('storage/app/public/' . $getRecord->nin_pic) }}" 
                                                                    alt="Profile Picture" 
                                                                    style="max-width: 50px; max-height: 150px; border: 1px solid #ddd;">
                                                            </div>
                                                        @endif
                                                        @if(!empty($getRecord->nin_pic))

                                                        <!-- File input for uploading a new image -->
                                                        <input type="file" name="nin_pic" id="nin_pic" class="form-control">
                                                        @endif
                                                        
                                                      
                                                        <small class="text-danger">{{ $errors->first('nin_pic') }}</small>
                                                    </div>
                                    </div>

                                    
                                </div>

                              <br>
                              <br>
                            
      

               <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
               <div>
                                 
      

                                  <div>
                                    <h6 align="center">Court Details</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                   <!-- First Row -->
                                    <div class="form-row">
                                
                                           <div class="form-column">
                                        <label for="court_district">Court District<span style="color:red;">*</span></label>
                                        <select class="form-control select2" name="court_district" id="court_district">
                                            <option value="">Select District</option>
                                            @foreach($districts as $district)
                                                <option value="{{ $district->name }}" {{ old('court_district', $getRecord->court_district) == $district->name ? 'selected' : '' }}>
                                                    {{ $district->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if($isUserAllowedToEdit)

                                    <div class="form-column">
                                        <label for="district_court_id">District Court</label>
                                        <select id="district_court_id" name="district_court_id" class="form-control">
                                            <option value="">Select</option>
                                            @foreach ($districtCourts as $districtCourt)
                                                <option value="{{ $districtCourt->id }}" {{ old('district_court_id', $getRecord->district_court_id) == $districtCourt->id ? 'selected' : '' }}>
                                                    {{ $districtCourt->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                  



                                <div class="form-column">
                                       <label for="status">Status<span style="color:red;">*</span></label>
                                     <select class="form-control" name="status" id="status">
                                       <option value="">Select Status</option>
                                       <option {{(old('status', $getRecord->status) === '0') ? 'selected' : ''}} value="0">In service</option>
                                       <option {{(old('status', $getRecord->status) === '1') ? 'selected' : ''}} value="1">Retired</option>
                                    <option {{(old('status', $getRecord->status) === '2') ? 'selected' : ''}} value="2">Transfered</option>
                                    <option {{(old('status', $getRecord->status) === '3') ? 'selected' : ''}} value="3">Promoted</option>
                                    <option {{(old('status', $getRecord->status) === '4') ? 'selected' : ''}} value="4">Resignation</option>
                                    <option {{(old('status', $getRecord->status) === '5') ? 'selected' : ''}} value="5">Suspended</option>
                                    
                                    
                                    </select>
                               <small class="text-danger">{{ $errors->first('status') }}</small>
                                  </div>
                                  </div>
                                  </div>

                            </div>
                            <div id="status-dependent-fields">
    <!-- Date of Retirement -->

    <div class="form-row">
                            <div class="form-column"></div>
                            <div class="form-column"></div>
                            <div class="form-column">
                            <div id="retirement-fields" style="display: none;">
        <label for="date_of_retirement">Date of Retirement<span style="color:red;">*</span></label>
        <input type="date" name="date_of_retirement" id="date_of_retirement" class="form-control" value="{{ old('date_of_retirement', $getRecord->date_of_retirement) }}">
        <small class="text-danger">{{ $errors->first('date_of_retirement') }}</small>
    </div>
</div>
    

                                 <!-- Date of Retirement -->
    
                            </div>
    

    <!-- Date of Transfer and Transfer Court -->
    <div id="transfer-fields" style="display: none;">


    <div class="form-row">
                           <div class="form-column"></div>
                            <div class="form-column"> 
                            <label for="date_of_transfer">Date of Transfer<span style="color:red;">*</span></label>
        <input type="date" name="date_of_transfer" id="date_of_transfer" class="form-control" value="{{ old('date_of_transfer', $getRecord->date_of_transfer) }}">
        <small class="text-danger">{{ $errors->first('date_of_transfer') }}</small>
    </div> <div class="form-column">
        
    <label for="transfer_court">Transfer Court</label>
        <select id="transfer_court" name="transfer_court" class="form-control">
            <option value="">Select</option>
            @foreach ($districtCourts as $districtCourt)
                <option value="{{ $districtCourt->id }}" {{ old('transfer_court', $getRecord->transfer_court) == $districtCourt->id ? 'selected' : '' }}>
                    {{ $districtCourt->name }}
                </option>
            @endforeach
        </select>
        <small class="text-danger">{{ $errors->first('transfer_court') }}</small></div>
                       
                           
        
                            </div>
       

    </div>

    <!-- Date of Promotion and Promotion Court -->
    <div id="promotion-fields" style="display: none;">
    <div class="form-row">
                           <div class="form-column"></div>
                            <div class="form-column">
        <label for="date_of_promotion">Date of Promotion<span style="color:red;">*</span></label>
        <input type="date" name="date_of_promotion" id="date_of_promotion" class="form-control" value="{{ old('date_of_promotion', $getRecord->date_of_promotion) }}">
        <small class="text-danger">{{ $errors->first('date_of_promotion') }}</small>
        </div>
        <div class="form-column">
        <label for="promotion_court">Promotion Court</label>
        <select id="promotion_court" name="promotion_court" class="form-control">
            <option value="">Select</option>
            @foreach ($highCourts as $highCourt)
                <option value="{{ $highCourt->id }}" {{ old('promotion_court', $getRecord->promotion_court) == $highCourt->id ? 'selected' : '' }}>
                    {{ $highCourt->name }}
                </option>
            @endforeach
        </select>
        <small class="text-danger">{{ $errors->first('promotion_court') }}</small>
        </div>
        </div>
    </div>

    <!-- Date of Resignation and Resignation Cause -->
    <div id="resignation-fields" style="display: none;">
    <div class="form-row">
                           <div class="form-column"></div>
                            <div class="form-column">
        <label for="date_of_resignation">Date of Resignation<span style="color:red;">*</span></label>
        <input type="date" name="date_of_resignation" id="date_of_resignation" class="form-control" value="{{ old('date_of_resignation', $getRecord->date_of_resignation) }}">
        <small class="text-danger">{{ $errors->first('date_of_resignation') }}</small>
        </div>
        <div class="form-column">
        <label for="resignation_cause">Resignation Cause<span style="color:red;">*</span></label>
        <input type="text" name="resignation_cause" id="resignation_cause" class="form-control" value="{{ old('resignation_cause', $getRecord->resignation_cause) }}">
        <small class="text-danger">{{ $errors->first('resignation_cause') }}</small>
        </div>
        </div>
    </div>

    <!-- Date of Suspension and Suspension Cause -->
    <div id="suspension-fields" style="display: none;">
    <div class="form-row">
                           <div class="form-column"></div>
                            <div class="form-column">
        <label for="date_of_suspension">Date of Suspension<span style="color:red;">*</span></label>
        <input type="date" name="date_of_suspension" id="date_of_suspension" class="form-control" value="{{ old('date_of_suspension', $getRecord->date_of_suspension) }}">
        <small class="text-danger">{{ $errors->first('date_of_suspension') }}</small>
        </div>
        <div class="form-column">
        <label for="suspension_cause">Suspension Cause<span style="color:red;">*</span></label>
        <input type="text" name="suspension_cause" id="suspension_cause" class="form-control" value="{{ old('suspension_cause', $getRecord->suspension_cause) }}">
        <small class="text-danger">{{ $errors->first('suspension_cause') }}</small>
        </div>
        </div>
    </div>
</div>

<!-- Footer Buttons -->
<div class="card-footer text-right">
    <button class="btn btn-primary" type="submit">Update</button>
    <a href="{{ url('supreme/judge/list') }}" class="btn btn-secondary">Cancel</a>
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
        const allFields = ['retirement-fields', 'transfer-fields', 'promotion-fields', 'resignation-fields', 'suspension-fields'];
        allFields.forEach(id => document.getElementById(id).style.display = 'none');

        // Show fields based on selected status
        if (statusValue === '1') {
            document.getElementById('retirement-fields').style.display = 'block';
        } else if (statusValue === '2') {
            document.getElementById('transfer-fields').style.display = 'block';
        } else if (statusValue === '3') {
            document.getElementById('promotion-fields').style.display = 'block';
        } else if (statusValue === '4') {
            document.getElementById('resignation-fields').style.display = 'block';
        } else if (statusValue === '5') {
            document.getElementById('suspension-fields').style.display = 'block';
        }
    });

    // Call once to apply the appropriate fields based on existing status
    document.getElementById('status').dispatchEvent(new Event('change'));
</script>

<script>
        // Function to calculate active service time
        function calculateActiveService() {
            const dateOfAppointment = document.getElementById('date_of_appointment').value;
            const activeServiceField = document.getElementById('active_service_years');

            if (!dateOfAppointment) return;

            const appointmentDate = new Date(dateOfAppointment);
            const today = new Date();

            if (appointmentDate > today) {
                activeServiceField.value = '';
                alert("The Date of Appointment cannot be in the future.");
                return;
            }

            // Calculate the difference in years and months
            let years = today.getFullYear() - appointmentDate.getFullYear();
            let months = today.getMonth() - appointmentDate.getMonth();

            if (months < 0) {
                years--;
                months += 12;
            }

            // Format the output based on the number of years and months
            let yearsText = years === 1 ? "Year" : "Years";
            let monthsText = months === 1 ? "Month" : "Months";

            if (years > 0) {
                activeServiceField.value = `${years} ${yearsText} ${months} ${monthsText}`;
            } else {
                activeServiceField.value = `${months} ${monthsText}`;
            }
        }

        // Event listener to trigger calculation when date_of_appointment changes
        document.getElementById('date_of_appointment').addEventListener('input', calculateActiveService);

        // Initial calculation on page load if the value is prefilled
        document.addEventListener('DOMContentLoaded', calculateActiveService);
    </script>
<button type="button" onclick="addField()">Add New Row</button>


@endsection