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
                            <h4>Edit Accused Form</h4>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div>
                                    <h6 style="text-align: center;">Accused Information</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="name">First Name<span style="color:red;">*</span></label>
                                            <input type="text" name="name" id="name" value="{{$accused->name}}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="mname">Middle Name</label>
                                            <input type="text" name="mname" id="mname" value="{{$accused->mname}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('mname') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="lname">Last Name<span style="color:red;">*</span></label>
                                            <input type="text" name="lname" id="lname" value="{{$accused->lname}}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('lname') }}</small>
                                        </div>




                                    </div>

                                    <!-- Second Row -->
                                    <div class="form-row">


                                        <div class="form-column">
                                            <label for="date_of_birth">Date of
                                                Birth(A.D):-mm/dd/YYYY<span style="color:red;">*</span></label>
                                            <input type="date" name="date_of_birth" id="date_of_birth"
                                                value="{{$accused->date_of_birth}}" class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('date_of_birth') }}</small>
                                        </div>

                                

                                        <div class="form-column">
                                            <label for="date_of_birth_in_bs">Date of Birth (B.S):-YYYY-MM-DD<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="date_of_birth_in_bs" id="date_of_birth_in_bs"
                                                class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                                pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format"
                                                value="{{$accused->date_of_birth_in_bs}}" required>
                                            <small
                                                class="text-danger">{{ $errors->first('date_of_birth_in_bs') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="age">Age<span style="color:red;">*</span></label>
                                            <input type="text" name="age" id="age" value="{{$accused->age}}"
                                                class="form-control" maxlength="3" required>
                                            <small class="text-danger">{{ $errors->first('age') }}</small>
                                        </div>


                                    </div>
                                    <div class="form-row">
                                       

                                        <div class="form-column">
                                            <label class="d-block">Gender<span style="color:red;">*</span></label>
                                            
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Male"
                                                    value="0" {{ old('gender', $accused->gender) === '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="Male">Male</label>
                                            </div>
                                            
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Female"
                                                    value="1" {{ old('gender', $accused->gender) === '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="Female">Female</label>
                                            </div>
                                            
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Other"
                                                    value="2" {{ old('gender', $accused->gender) === '2' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="Other">Other</label>
                                            </div>
                                            
                                            <small class="text-danger">{{ $errors->first('gender') }}</small>
                                        </div>

                                        <div class="form-column">
                                            <label for="email">Email<span style="color:red;">*</span></label>
                                            <input type="email" name="email" id="email" value="{{$accused->email}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('email') }}</small>
                                        </div>
                                          <div class="form-column">

                                            <label>Phone Number<span style="color:red;">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <i class="fas fa-phone"></i>
                                                    </div>
                                                </div>
                                                <input type="text" value="{{$accused->phone}}" name="phone"
                                                    class="form-control phone-number" required>
                                            </div>
                                            <small class="text-danger">{{ $errors->first('phone') }}</small>
                                        </div>
                                    </div>    
                                    <div class="form-row">

                                                                           
                                    

                                               


                                                    <div class="form-column">
                                                <label for="profile_pic">Profile Picture</label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($accused->profile_pic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $accused->profile_pic) }}" 
                                                            alt="Profile Picture" 
                                                            style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current profile picture</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="profile_pic" id="profile_pic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('profile_pic') }}</small>
                                            </div>





                                                   
                                        <div class="form-column">
                                            <label for="blood_group">Blood Group</label>
                                            <select class="form-control" name="blood_group" id="blood_group">
                                                <option value="">Select Blood Group</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'A+') ? 'selected' : '' }} value="A+">A positive (A+)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'A-') ? 'selected' : '' }} value="A-">A negative (A-)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'B+') ? 'selected' : '' }} value="B+">B positive (B+)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'B-') ? 'selected' : '' }} value="B-">B negative (B-)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'AB+') ? 'selected' : '' }} value="AB+">AB positive (AB+)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'AB-') ? 'selected' : '' }} value="AB-">AB negative (AB-)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'O+') ? 'selected' : '' }} value="O+">O positive (O+)</option>
                                                <option {{ (old('blood_group', $accused->blood_group) === 'O-') ? 'selected' : '' }} value="O-">O negative (O-)</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('blood_group') }}</small>
                                        </div>

                                      
                                        <div class="form-column">
                                            <label for="marital_status">Marital Status<span
                                                    style="color:red;">*</span></label>
                                            <select class="form-control" name="marital_status" id="marital_status">
                                                <option value="">Select Status</option>
                                                <option {{ old('marital_status', $accused->marital_status) === '0' ? 'selected' : '' }} value="0">Single</option>
                                                <option {{(old('marital_status', $accused->marital_status) === '1') ? 'selected' : ''}} value="1">Married</option>
                                                <option {{(old('marital_status', $accused->marital_status) === '2') ? 'selected' : ''}} value="2">Widowed</option>
                                                <option {{(old('marital_status', $accused->marital_status) === '3') ? 'selected' : ''}} value="3">Separated</option>
                                                <option {{(old('marital_status', $accused->marital_status) === '4') ? 'selected' : ''}} value="4">Divorced</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('marital_status') }}</small>
                                        </div>
                                       
                                        </div>
                                        <div class="form-row">
                                        <div class="form-column">
                                            <label for="occupation">occupation</label>
                                            <input type="text" name="occupation" id="occupation"
                                                value="{{$accused->occupation}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('occupation') }}</small>
                                        </div>
                                      
                                        <div class="form-column">
                                            <label class="d-block">Under 16?<span style="color:red;">*</span></label>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="under_age_verification" id="Yes" value="0"
                                            {{ old('under_age_verification', $accused->under_age_verification) == '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="Yes">Yes</label>
                                            </div>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="under_age_verification" id="No" value="1"
                                                {{ old('under_age_verification', $accused->under_age_verification) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="No">No</label>
                                            </div>
                                            <small class="text-danger">{{ $errors->first('under_age_verification') }}</small>
                                        </div>
                                        <div class="form-column">
                                           
                                        </div>
                                        </div>
                                </div>
                                    

                                <br>
                                <br>    

                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>
                                    <h6 style="text-align: center;">Citizenship Deiails</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container" id="citizenship-details-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                       
                                        <div class="form-column">
                                            <label for="citizenship_number">Citizenship Number<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="citizenship_number" id="citizenship_number"
                                                value="{{$accused->citizenship_number}}" class="form-control">
                                            <small
                                                class="text-danger">{{ $errors->first('citizenship_number') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="name_of_citizenship_issuing_office">Name of Citizenship Issuing Office<span style="color:red;">*</span></label>
                                            <input type="text" name="name_of_citizenship_issuing_office" id="name_of_citizenship_issuing_office" value="{{$accused->name_of_citizenship_issuing_office}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('name_of_citizenship_issuing_office') }}</small>
                                        </div>

                                        <div class="form-column">
                                            <label for="date_of_citizenship_issue">Citizenship Date of Issue(B.S)<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="date_of_citizenship_issue"
                                                id="date_of_citizenship_issue" class="form-control"
                                                placeholder="YYYY-MM-DD" maxlength="10" pattern="\d{4}-\d{2}-\d{2}"
                                                title="Enter the date in YYYY-MM-DD format" value="{{$accused->date_of_citizenship_issue}}"
                                                required>
                                            <small
                                                class="text-danger">{{ $errors->first('date_of_citizenship_issue') }}</small>
                                        </div>




                                    </div>

                                    <!-- Second Row -->
                                    <div class="form-row">


                                        <div class="form-column">
                                            <label for="place_of_citizenship_issue">
                                                Citizenship Place of Issue (District)<span style="color:red;">*</span>
                                            </label>
                                            <select class="form-control select2" name="place_of_citizenship_issue"
                                                id="place_of_citizenship_issue">
                                                <option value="">Select District</option>
                                                @foreach($districts as $district)
                                                    <option value="{{ $district->name }}" {{ old('place_of_citizenship_issue', $accused->place_of_citizenship_issue) === $district->name ? 'selected' : '' }}>
                                                        {{ $district->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-column">
                                                <label for="citizenship_number_frontpic">Citizenship Number Front Pic<span style="color:red;">*</span></label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($accused->citizenship_number_frontpic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $accused->citizenship_number_frontpic) }}" 
                                                            alt="Citizenship Number Front Pic" 
                                                            style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current Citizenship Number Front Pic</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="citizenship_number_frontpic" id="citizenship_number_frontpic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('citizenship_number_frontpic') }}</small>
                                            </div>

                                            <div class="form-column">
                                                <label for="citizenship_number_backpic">Citizenship Number Back Pic<span style="color:red;">*</span></label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($accused->citizenship_number_backpic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $accused->citizenship_number_backpic) }}" 
                                                            alt="Citizenship Number Back Pic" 
                                                            style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current Citizenship Number Back Pic</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="citizenship_number_backpic" id="citizenship_number_backpic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('citizenship_number_backpic') }}</small>
                                            </div>



                                        
                                    </div>
                                    <div class="form-row">
                                   
                                   

                                                  
                                            


                                   </div>

                                </div>

                                <br>
                                <br>    

                                <div>
                                    <h6 style="text-align: center;">National Identity Number Deiails</h6>
                                </div>
                                <hr />
                                <div class="dynamic-form-container" id="nin-details-container">
                                    <div class="form-row">
                                    <div class="form-column">
                                            <label for="nin">National Identity Number(NIN-Enter Only Digits)</label>
                                            <input type="text" name="nin" id="nin" value="{{$accused->nin}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('nin') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="date_of_nin_issue">Date of Issue(B.S)</label>
                                            <input type="text" name="date_of_nin_issue" id="date_of_nin_issue"
                                                class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                                pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ old('date_of_nin_issue', $accused->date_of_nin_issue)}}"
                                                required>
                                            <small
                                                class="text-danger">{{ $errors->first('date_of_citizenship_issue') }}</small>
                                        </div>
                                        <div class="form-column">
                                                <label for="nin_pic">NIN pic</label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($accused->nin_pic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $accused->nin_pic) }}" 
                                                            alt="NIN pic" 
                                                            style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current NIN pic</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="nin_pic" id="nin_pic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('nin_pic') }}</small>
                                            </div>
                                    </div>
                                    </div>
                                    
                                <br>
                                <br>
                                <div>
                                    <h6 style="text-align: center;">Birth Certificate Details</h6>
                                </div>
                                <hr />
                                <div class="dynamic-form-container" id="birth-certificate-details">
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="birth_certificate_no">Birth Certificate Number<span style="color:red;">*</span></label>
                                            <input type="text" name="birth_certificate_no" id="birth_certificate_no" value="{{$accused->birth_certificate_no}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('birth_certificate_no') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="date_of_birth_certificate_issue">Date of Issue(B.S)<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="date_of_birth_certificate_issue" id="date_of_birth_certificate_issue"
                                                class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                                pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ $accused->date_of_birth_certificate_issue}}"
                                                required>
                                            <small
                                                class="text-danger">{{ $errors->first('date_of_birth_certificate_issue') }}</small>
                                        </div>

                                        <div class="form-column">
                                        <label for="birth_certificate_pic">Birth Certificate pic</label>

                                                <!-- Display the previously uploaded image if available -->
                                                @if(!empty($accused->birth_certificate_pic))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/app/public/' . $accused->birth_certificate_pic) }}" 
                                                            alt="Birth Certificate pic" 
                                                            style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    </div>
                                                    <small>Current Birth Certificate pic</small>
                                                @endif

                                                <!-- File input for uploading a new image -->
                                                <input type="file" name="birth_certificate_pic" id="birth_certificate_pic" class="form-control">

                                                <!-- Display validation errors for the profile picture field -->
                                                <small class="text-danger">{{ $errors->first('birth_certificate_pic') }}</small>
                                            </div>


                                    </div>
                                </div>
                                    <br>
                                <br>    

                                <div>
                                    <h6 style="text-align: center;">Other Deiails</h6>
                                </div>
                                <hr />
                                <div class="dynamic-form-container" id="other-details">
                                    <div class="form-row">
                                    <div class="form-column">
                                            <label for="pan_no">PAN Number</label>
                                            <input type="text" name="pan_no" id="pan_no" value="{{$accused->pan_no}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('pan_no') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="passport_number">Passport Number</label>
                                            <input type="text" name="passport_number" id="passport_number"
                                                value="{{$accused->passport_number}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('passport_number') }}</small>
                                        </div>

                                        <div class="form-column">
                                            <label for="license_number">License Number</label>
                                            <input type="text" name="license_number" id="license_number"
                                                value="{{$accused->license_number}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('license_number') }}</small>
                                        </div>
                                    </div>
                                    </div>
                                    <br>
                                    <br>
                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>
                                    <h6 style="text-align: center;">Accused Family Details</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container" id="family-details">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="father_name">Father's First Name<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="father_name" id="father_name"
                                                value="{{$accused->father_name}}" class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('father_name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="father_mname">Father's Middle Name</label>
                                            <input type="text" name="father_mname" id="father_mname"
                                                value="{{$accused->father_mname}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('father_mname') }}</small>
                                        </div>

                                        <div class="form-column">
                                            <label for="father_lname">Father's Last Name<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="father_lname" id="father_lname"
                                                value="{{$accused->father_lname}}" class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('father_lname') }}</small>
                                        </div>




                                    </div>

                                    <!-- Second Row -->
                                    <div class="form-row">


                                        <div class="form-column">
                                            <label for="father_citizenship_number">Father's Citizenship Number<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="father_citizenship_number"
                                                id="father_citizenship_number"
                                                value="{{$accused->father_citizenship_number}}" class="form-control"
                                                required>
                                            <small
                                                class="text-danger">{{ $errors->first('father_citizenship_number') }}</small>
                                        </div>



                                        <div class="form-column">
                                            <label for="father_nin">Father's National Identity Number</label>
                                            <input type="text" name="father_nin" id="father_nin"
                                                value="{{$accused->father_nin}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('father_nin') }}</small>
                                        </div>


                                        <div class="form-column">
                                            
                                        </div>
                                    </div>
                                    <div class="form-row">
                                    <div class="form-column">
                                            <label for="mother_name">Mother's First Name<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="mother_name" id="mother_name"
                                                value="{{$accused->mother_name}}" class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('mother_name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="mother_mname">Mother's Middle Name</label>
                                            <input type="text" name="mother_mname" id="mother_mname"
                                                value="{{$accused->mother_mname}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('mother_mname') }}</small>
                                        </div>


                                        <div class="form-column">
                                            <label for="mother_lname">Mother's Last Name<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="mother_lname" id="mother_lname"
                                                value="{{$accused->mother_lname}}" class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('mother_lname') }}</small>
                                        </div>
                                      
                                    </div>

                                    <div class="form-row">
                                    <div class="form-column">
                                            <label for="mother_citizenship_number">Mother's Citizenship Number<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="mother_citizenship_number"
                                                id="mother_citizenship_number"
                                                value="{{$accused->mother_citizenship_number}}" class="form-control"
                                                required>
                                            <small
                                                class="text-danger">{{ $errors->first('mother_citizenship_number') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="mother_nin">Mother's NationalIdentity Number</label>
                                            <input type="text" name="mother_nin" id="mother_nin"
                                                value="{{$accused->mother_nin}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('mother_nin') }}</small>
                                        </div>
                                        <div class="form-column">

                                        </div>
</div>

                                        <div class="form-row">

                                        <div class="form-column">
                                        <label class="d-block">Spouse Gender</label>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="spouse_gender" id="spouse_male"
                                                {{ (old('spouse_gender', (string) $accused->spouse_gender) === '0') ? 'checked' : '' }} value="0" disabled>
                                            <label class="form-check-label" for="spouse_male">Male</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="spouse_gender" id="spouse_female"
                                                {{ (old('spouse_gender', (string) $accused->spouse_gender) === '1') ? 'checked' : '' }} value="1" disabled>
                                            <label class="form-check-label" for="spouse_female">Female</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="spouse_gender" id="spouse_other"
                                                {{ (old('spouse_gender', (string) $accused->spouse_gender) === '2') ? 'checked' : '' }} value="2" disabled>
                                            <label class="form-check-label" for="spouse_other">Other</label>
                                        </div>
                                        <small class="text-danger">{{ $errors->first('spouse_gender') }}</small>
                                    </div>

                                        <div class="form-column">
                                            <label for="spouse_name">Spouse Name</label>
                                            <input type="text" name="spouse_name" id="spouse_name"
                                                value="{{$accused->spouse_name}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('spouse_name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="spouse_citizenship_number">Spouse Citizenship Number</label>
                                            <input type="text" name="spouse_citizenship_number"
                                                id="spouse_citizenship_number"
                                                value="{{$accused->spouse_citizenship_number}}"
                                                class="form-control">
                                            <small
                                                class="text-danger">{{ $errors->first('spouse_citizenship_number') }}</small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                       


                                        <div class="form-column">
                                            <label for="spouse_nin">Spouse National Identity Number</label>
                                            <input type="text" name="spouse_nin" id="spouse_nin"
                                                value="{{ $accused->spouse_nin}}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('spouse_nin') }}</small>
                                        </div>
                                        <div class="form-column">

                                        </div>
                                        <div class="form-column">
                                            
                                            </div>
                                    </div>


                                </div>


                                <br>
                                <br>



                                <!-- Dynamic Rows for more fields (you can dynamically add more rows like above) -->
                                <div>
                                    <h6 style="text-align: center;">Accused Address</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container" id="address-details">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<h6>Permanent Address</h6>
                                    <br>
                                    <!-- Permanent Address -->
                                    <div class="form-row">
                                    <div class="form-column">
                                        <label>Mobile Number (Permanent)<span style="color:red;">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-phone"></i>
                                                </div>
                                            </div>
                                            <input type="text" value="{{ old('accused_permanent_phone', $accused->accused_permanent_phone) }}" name="accused_permanent_phone"
                                                class="form-control phone-number" required maxlength="10" id="accused_permanent_phone">
                                        </div>
                                        <small class="text-danger" id="accused_permanent_phone_error"></small>
                                    </div>
                                    <div class="form-column">
                                            <label for="accused_permanent_email">Email<span style="color:red;">*</span></label>
                                            <input type="email" name="accused_permanent_email" id="accused_permanent_email" value="{{ $accused->accused_permanent_email}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('accused_permanent_email') }}</small>
                                        </div>

    <div class="form-column">
    <label for="province">Province<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_permanent_province" id="province-dropdown">
        <option value="">Select Province</option>
        @foreach ($provinces as $province)
            <option value="{{ $province->id }}" 
                    {{ $old_province == $province->id ? 'selected' : '' }}>
                {{ $province->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_permanent_province') }}</small>
</div>
</div>
<div class="form-row">
<div class="form-column">
    <label for="district">District<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_permanent_district" id="district-dropdown">
        <option value="">Select Province First</option>
        @foreach ($districts as $district)
            <option value="{{ $district->id }}" 
                    {{ $old_district == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_permanent_district') }}</small>
</div>
<div class="form-column">
    <label for="municipality">Municipality</label>
    <select class="form-control" name="accused_permanent_municipality" id="municipality-dropdown">
        <option value="">Select District First</option>
        @foreach ($municipalities as $municipality)
            <option value="{{ $municipality->id }}" 
                    {{ $old_municipality == $municipality->id ? 'selected' : '' }}>
                {{ $municipality->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_permanent_municipality') }}</small>
</div>
<div class="form-column">
    <label for="ward">Ward<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_permanent_ward" id="ward-dropdown">
        <option value="">Select Municipality First</option>
        @foreach ($wards as $ward)
            <option value="{{ $ward->id }}" 
                    {{ $old_ward == $ward->id ? 'selected' : '' }}>
                {{ $ward->ward_number }}
            </option>
            
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_permanent_ward') }}</small>
</div>
</div>
<div class="form-row">
<div class="form-group" style="margin:0px 15px;">
<label for="accused_permanent_street">Street/ Village<span style="color:red;">*</span></label>
        <input type="text" name="accused_permanent_street" id="accused_permanent_street" 
               value="{{ $accused->accused_permanent_street}}" 
               class="form-control" size="43">
        <small class="text-danger">{{ $errors->first('accused_permanent_street') }}</small>
    </div>

    

    

    <div class="form-column">
        <label for="accused_permanent_landmark">Permanent Landmark</label>
        <input type="text" name="accused_permanent_landmark" id="accused_permanent_landmark" 
               value="{{ old('accused_permanent_landmark', $accused->accused_permanent_landmark ?? '') }}" 
               class="form-control">
        <small class="text-danger">{{ $errors->first('accused_permanent_landmark') }}</small>
    </div>


                                        
                                        
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <h6>Temporary Address</h6>
                                    <br>
                                    <!-- Temporary Address -->
                                    <div class="form-row">


                                    <div class="form-column">
                                    <label>Mobile Number (Temporary)<span style="color:red;">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-phone"></i>
                                            </div>
                                        </div>
                                        <input type="text" value="{{ old('accused_temporary_phone', $accused->accused_temporary_phone) }}" name="accused_temporary_phone"
                                            class="form-control phone-number" required maxlength="10" id="accused_temporary_phone">
                                    </div>
                                    <small class="text-danger" id="accused_temporary_phone_error"></small>
                                </div>
                                <div class="form-column">
                                            <label for="accused_temporary_email">Email<span style="color:red;">*</span></label>
                                            <input type="email" name="accused_temporary_email" id="accused_temporary_email" value="{{ $accused->accused_temporary_email}}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('accused_temporary_email') }}</small>
                                        </div>
                                        <div class="form-column">
    <label for="temporary-province">Temporary Province<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_temporary_province" id="temporary-province">
        <option value="">Select Province</option>
        @foreach ($provinces as $province)
            <option value="{{ $province->id }}" 
                    {{ $old_temporary_province == $province->id ? 'selected' : '' }}>
                {{ $province->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_temporary_province') }}</small>
</div>

                                       
                                    </div>
                                    <div class="form-row">
                                        
<div class="form-column">
    <label for="temporary-district">Temporary District<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_temporary_district" id="temporary-district">
        <option value="">Select Province First</option>
        @foreach ($districts as $district)
            <option value="{{ $district->id }}" 
                    {{ $old_temporary_district == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_temporary_district') }}</small>
</div>
                                    <div class="form-column">
    <label for="temporary-municipality">Temporary Municipality</label>
    <select class="form-control" name="accused_temporary_municipality" id="temporary-municipality">
        <option value="">Select District First</option>
        @foreach ($municipalities as $municipality)
            <option value="{{ $municipality->id }}" 
                    {{ $old_temporary_municipality == $municipality->id ? 'selected' : '' }}>
                {{ $municipality->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_temporary_municipality') }}</small>
</div>
<div class="form-column">
    <label for="temporary-ward">Temporary Ward<span style="color:red;">*</span></label>
    <select class="form-control" name="accused_temporary_ward" id="temporary-ward">
        <option value="">Select Municipality First</option>
        @foreach ($wards as $ward)
            <option value="{{ $ward->id }}" 
                    {{ $old_temporary_ward == $ward->id ? 'selected' : '' }}>
                {{ $ward->ward_number }}
            </option>
        @endforeach
    </select>
    <small class="text-danger">{{ $errors->first('accused_temporary_ward') }}</small>
</div>


                                        
                                    </div>
                                    <div class="form-row">
                                    <div class="form-group" style="margin:0px 15px;">
                                    <label for="accused_temporary_street">Street/ Village<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="accused_temporary_street"
                                                id="accused_temporary_street"
                                                value="{{$accused->accused_temporary_street}}" class="form-control"
                                                size="43">
                                            <small
                                                class="text-danger">{{ $errors->first('accused_temporary_street') }}</small>
                                        </div>
                                    <div class="form-column">
                                            <label for="accused_temporary_landmark">Temporary Landmark</label>
                                            <input type="text" name="accused_temporary_landmark"
                                                id="accused_temporary_landmark"
                                                value="{{ $accused->accused_temporary_landmark}}" class="form-control">
                                            <small
                                                class="text-danger">{{ $errors->first('accused_temporary_landmark') }}</small>
                                        </div>
                                   

                                      
                                    </div>
                                </div>
                                <div>
                                    <h6 style="text-align: center;">Case Details</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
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
    <small class="text-danger" id="courtError">{{ $errors->first('court_id') }}</small>
</div>

<!-- Case Name (Disabled Until New District Court is Selected) -->
<div class="form-column">
    <label for="case_id">Case Name</label>
    <select class="form-control select2" name="case_id" id="case_id">
        <option value="">Select Case List</option>
        @foreach ($cases as $case)
            <option value="{{ $case->id }}" 
                {{ (old('case_id', $accused->case_id ?? '') == $case->id) ? 'selected' : '' }}>
                {{ $case->name }}
            </option>
        @endforeach
    </select>
    <small class="text-danger" id="caseError">{{ $errors->first('case_id') }}</small>
</div>


                                    <div class="form-column">

                                    </div>
        </div>
                                  </div>


                            <!-- Footer Buttons -->
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Update</button>
                                <a href="{{ url('supreme/accused/list') }}" class="btn btn-secondary">Cancel</a>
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
<script>
    function formatDateInput(inputId) {
        document.getElementById(inputId).addEventListener('input', function (e) {
            let value = e.target.value.replace(/[^0-9]/g, ''); // Allow only digits
            if (value.length > 8) value = value.slice(0, 8); // Limit to 8 digits

            // Automatically format as YYYY-MM-DD
            if (value.length >= 5) {
                value = value.slice(0, 4) + '-' + value.slice(4, 6) + (value.length > 6 ? '-' + value.slice(6) : '');
            } else if (value.length >= 4) {
                value = value.slice(0, 4) + '-' + value.slice(4);
            }

            e.target.value = value;
        });
    }

    // Apply to both fields
    formatDateInput('date_of_birth_in_bs');
    formatDateInput('date_of_citizenship_issue');
    formatDateInput('date_of_birth_certificate_issue');
    formatDateInput('date_of_nin_issue');

</script>


<script>document.addEventListener('DOMContentLoaded', function () {
    const provinceDropdown = document.getElementById('province-dropdown');
    const districtDropdown = document.getElementById('district-dropdown');
    const municipalityDropdown = document.getElementById('municipality-dropdown');
    const wardDropdown = document.getElementById('ward-dropdown');

    // Get the old values from the backend (use `old()` function)
    const oldProvince = @json(old('accused_permanent_province', $accused->province_id ?? ''));
    const oldDistrict = @json(old('accused_permanent_district', $accused->district_id ?? ''));
    const oldMunicipality = @json(old('accused_permanent_municipality', $accused->municipality_id ?? ''));
    const oldWard = @json(old('accused_permanent_ward', $accused->ward_id ?? ''));

    // Set the old values to the dropdowns if they exist
    if (oldProvince) {
        provinceDropdown.value = oldProvince;
        loadDistricts(oldProvince); // Call the function to load districts based on the province
    } else if ({{ $accused->province_id ?? 'null' }}) {
        provinceDropdown.value = {{ $accused->province_id ?? 'null' }};
        loadDistricts({{ $accused->province_id ?? 'null' }}); // Load districts based on province
    }

    if (oldDistrict) {
        districtDropdown.value = oldDistrict;
        loadMunicipalities(oldDistrict); // Call the function to load municipalities based on the district
    } else if ({{ $accused->district_id ?? 'null' }}) {
        districtDropdown.value = {{ $accused->district_id ?? 'null' }};
        loadMunicipalities({{ $accused->district_id ?? 'null' }}); // Load municipalities based on district
    }

    if (oldMunicipality) {
        municipalityDropdown.value = oldMunicipality;
        loadWards(oldMunicipality); // Call the function to load wards based on the municipality
    } else if ({{ $accused->municipality_id ?? 'null' }}) {
        municipalityDropdown.value = {{ $accused->municipality_id ?? 'null' }};
        loadWards({{ $accused->municipality_id ?? 'null' }}); // Load wards based on municipality
    }

    if (oldWard) {
        wardDropdown.value = oldWard;
    } else if ({{ $accused->ward_id ?? 'null' }}) {
        wardDropdown.value = {{ $accused->ward_id ?? 'null' }};
    }

    // Load districts based on the selected province
    function loadDistricts(provinceId) {
        districtDropdown.innerHTML = '<option value="">Loading...</option>';
        municipalityDropdown.innerHTML = '<option value="">Select District First</option>';
        wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

        if (provinceId) {
            fetch(`/api/districts/${provinceId}`)
                .then(response => response.json())
                .then(data => {
                    districtDropdown.innerHTML = '<option value="">Select District</option>';
                    data.forEach(district => {
                        districtDropdown.innerHTML += `<option value="${district.id}" ${district.id == oldDistrict ? 'selected' : ''}>${district.name}</option>`;
                    });
                });
        } else {
            districtDropdown.innerHTML = '<option value="">Select Province First</option>';
        }
    }

    // Load municipalities based on the selected district
    function loadMunicipalities(districtId) {
        municipalityDropdown.innerHTML = '<option value="">Loading...</option>';
        wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

        if (districtId) {
            fetch(`/api/municipalities/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    municipalityDropdown.innerHTML = '<option value="">Select Municipality</option>';
                    data.forEach(municipality => {
                        municipalityDropdown.innerHTML += `<option value="${municipality.id}" ${municipality.id == oldMunicipality ? 'selected' : ''}>${municipality.name}</option>`;
                    });
                });
        } else {
            municipalityDropdown.innerHTML = '<option value="">Select District First</option>';
        }
    }

    // Load wards based on the selected municipality
    function loadWards(municipalityId) {
        wardDropdown.innerHTML = '<option value="">Loading...</option>';

        if (municipalityId) {
            fetch(`/api/wards/${municipalityId}`)
                .then(response => response.json())
                .then(data => {
                    wardDropdown.innerHTML = '<option value="">Select Ward</option>';
                    data.forEach(ward => {
                        wardDropdown.innerHTML += `<option value="${ward.id}" ${ward.id == oldWard ? 'selected' : ''}>${ward.name}</option>`;
                    });
                });
        } else {
            wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';
        }
    }

    // Event listeners for the dynamic updates
    provinceDropdown.addEventListener('change', function () {
        const provinceId = this.value;
        loadDistricts(provinceId);
    });

    districtDropdown.addEventListener('change', function () {
        const districtId = this.value;
        loadMunicipalities(districtId);
    });

    municipalityDropdown.addEventListener('change', function () {
        const municipalityId = this.value;
        loadWards(municipalityId);
    });
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const temporaryProvinceDropdown = document.getElementById('temporary-province');
        const temporaryDistrictDropdown = document.getElementById('temporary-district');
        const temporaryMunicipalityDropdown = document.getElementById('temporary-municipality');
        const temporaryWardDropdown = document.getElementById('temporary-ward');

        // Get the old values from the backend (use `old()` function)
        const oldTemporaryProvince = @json(old('accused_temporary_province', $accused->temporary_province_id ?? ''));
        const oldTemporaryDistrict = @json(old('accused_temporary_district', $accused->temporary_district_id ?? ''));
        const oldTemporaryMunicipality = @json(old('accused_temporary_municipality', $accused->temporary_municipality_id ?? ''));
        const oldTemporaryWard = @json(old('accused_temporary_ward', $accused->temporary_ward_id ?? ''));

        // Set the old values to the dropdowns if they exist
        if (oldTemporaryProvince) {
            temporaryProvinceDropdown.value = oldTemporaryProvince;
            loadTemporaryDistricts(oldTemporaryProvince);
        }

        if (oldTemporaryDistrict) {
            temporaryDistrictDropdown.value = oldTemporaryDistrict;
            loadTemporaryMunicipalities(oldTemporaryDistrict);
        }

        if (oldTemporaryMunicipality) {
            temporaryMunicipalityDropdown.value = oldTemporaryMunicipality;
            loadTemporaryWards(oldTemporaryMunicipality);
        }

        if (oldTemporaryWard) {
            temporaryWardDropdown.value = oldTemporaryWard;
        }

        // Function to load districts based on the selected province
        function loadTemporaryDistricts(provinceId) {
            temporaryDistrictDropdown.innerHTML = '<option value="">Loading...</option>';
            temporaryMunicipalityDropdown.innerHTML = '<option value="">Select District First</option>';
            temporaryWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

            if (provinceId) {
                fetch(`/api/districts/${provinceId}`)
                    .then(response => response.json())
                    .then(data => {
                        temporaryDistrictDropdown.innerHTML = '<option value="">Select District</option>';
                        data.forEach(district => {
                            temporaryDistrictDropdown.innerHTML += `<option value="${district.id}" ${district.id == oldTemporaryDistrict ? 'selected' : ''}>${district.name}</option>`;
                        });
                    });
            } else {
                temporaryDistrictDropdown.innerHTML = '<option value="">Select Province First</option>';
            }
        }

        // Function to load municipalities based on the selected district
        function loadTemporaryMunicipalities(districtId) {
            temporaryMunicipalityDropdown.innerHTML = '<option value="">Loading...</option>';
            temporaryWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

            if (districtId) {
                fetch(`/api/municipalities/${districtId}`)
                    .then(response => response.json())
                    .then(data => {
                        temporaryMunicipalityDropdown.innerHTML = '<option value="">Select Municipality</option>';
                        data.forEach(municipality => {
                            temporaryMunicipalityDropdown.innerHTML += `<option value="${municipality.id}" ${municipality.id == oldTemporaryMunicipality ? 'selected' : ''}>${municipality.name}</option>`;
                        });
                    });
            } else {
                temporaryMunicipalityDropdown.innerHTML = '<option value="">Select District First</option>';
            }
        }

        // Function to load wards based on the selected municipality
        function loadTemporaryWards(municipalityId) {
            temporaryWardDropdown.innerHTML = '<option value="">Loading...</option>';

            if (municipalityId) {
                fetch(`/api/wards/${municipalityId}`)
                    .then(response => response.json())
                    .then(data => {
                        temporaryWardDropdown.innerHTML = '<option value="">Select Ward</option>';
                        data.forEach(ward => {
                            temporaryWardDropdown.innerHTML += `<option value="${ward.id}" ${ward.id == oldTemporaryWard ? 'selected' : ''}>${ward.ward_number}</option>`;
                        });
                    });
            } else {
                temporaryWardDropdown.innerHTML = '<option value="">Select Municipality First</option>';
            }
        }

        // Event listeners for dynamic updates
        temporaryProvinceDropdown.addEventListener('change', function () {
            const provinceId = this.value;
            loadTemporaryDistricts(provinceId);
        });

        temporaryDistrictDropdown.addEventListener('change', function () {
            const districtId = this.value;
            loadTemporaryMunicipalities(districtId);
        });

        temporaryMunicipalityDropdown.addEventListener('change', function () {
            const municipalityId = this.value;
            loadTemporaryWards(municipalityId);
        });
    });
</script>



@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#court_id').change(function() {
            var courtId = $(this).val();

            if (courtId) {
                $.ajax({
                    url: "{{ route('case.getCasesByCourt') }}",
                    type: 'GET',
                    data: { district_court_id: courtId },
                    success: function(data) {
                        $('#case_id').html('<option value="">Select Case List</option>');
                        $.each(data.cases, function(key, value) {
                            $('#case_id').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                        });
                    }
                });
            } else {
                $('#case_id').html('<option value="">Select Case List</option>');
            }
        });

        var preSelectedCourtId = $('#court_id').val();
        if (preSelectedCourtId) {
            $('#court_id').trigger('change');
        }
    });
</script>
@endpush

<script>
    // Function to check phone number length
    function validatePhoneNumber(inputId, errorId) {
        const phoneNumber = document.getElementById(inputId).value;
        const errorElement = document.getElementById(errorId);

        if (phoneNumber.length > 10) {
            errorElement.textContent = "Phone number cannot exceed 10 characters.";
        } else {
            errorElement.textContent = ""; // Clear error if length is valid
        }
    }

    // Event listeners for each input field to validate length
    document.getElementById('accused_permanent_phone').addEventListener('input', function() {
        validatePhoneNumber('accused_permanent_phone', 'accused_permanent_phone_error');
    });

    document.getElementById('accused_temporary_phone').addEventListener('input', function() {
        validatePhoneNumber('accused_temporary_phone', 'accused_temporary_phone_error');
    });
</script>
<script>
    document.getElementById('marital_status').addEventListener('change', function() {
        const status = this.value; // Get selected marital status
        const spouseFields = document.querySelectorAll(
            '#spouse_male, #spouse_female, #spouse_other, #spouse_name, #spouse_citizenship_number, #spouse_nin'
        );

        // If "Single" (value "0") is selected, disable spouse fields
        if (status === "0") {
            spouseFields.forEach(field => {
                field.disabled = true;
                field.value = ''; // Clear values
                if (field.type === 'radio') field.checked = false;
            });
        } else {
            spouseFields.forEach(field => {
                field.disabled = false;
            });
        }
    });

    // Trigger the change event on page load to apply the correct state
    document.getElementById('marital_status').dispatchEvent(new Event('change'));
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const under16Yes = document.getElementById('Yes');
        const under16No = document.getElementById('No');
        const sectionsToValidate = [
            'citizenship-details-container',
            'nin-details-container',
            'birth-certificate-details',
            'other-details',
            'family-details'
        ];
        let isAlertShown = false; // Prevent multiple alerts

        // Check if "Under 16?" is selected
        const isUnder16Selected = () => under16Yes.checked || under16No.checked;

        // Show SweetAlert error message
        const showAlert = () => {
            if (!isAlertShown) {
                isAlertShown = true;
                swal({
                    title: 'Selection Required',
                    text: "Please select 'Under 16?' before proceeding to fill out other sections.",
                    icon: 'error',
                    button: 'OK'
                }).then(() => {
                    isAlertShown = false; // Reset alert flag
                });
            }
        };

        // Prevent interaction with sections unless "Under 16?" is selected
        sectionsToValidate.forEach(sectionId => {
            const sectionElement = document.getElementById(sectionId);
            if (sectionElement) {
                sectionElement.addEventListener('focusin', (event) => {
                    if (!isUnder16Selected()) {
                        event.preventDefault();
                        document.activeElement.blur();
                        showAlert();
                    }
                });
            }
        });

        // Optional: Test button for SweetAlert
        const swalButton = document.getElementById('swal-5');
        if (swalButton) {
            swalButton.addEventListener('click', showAlert);
        }
    });
</script>

<button type="button" onclick="addField()">Add New Row</button>


@endsection