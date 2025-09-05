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

                        <form action="{{ route('accused.insert') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div>
                                    <h6 align="center">Accused Information</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <!-- First Row -->
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="name">First Name<span style="color:red;">*</span></label>
                                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="mname">Middle Name</label>
                                            <input type="text" name="mname" id="mname" value="{{ old('mname') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('mname') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="lname">Last Name<span style="color:red;">*</span></label>
                                            <input type="text" name="lname" id="lname" value="{{ old('lname') }}"
                                                class="form-control" required>
                                            <small class="text-danger">{{ $errors->first('lname') }}</small>
                                        </div>




                                    </div>

                                    <div class="form-row">


                                        <div class="form-column">
                                            <label for="date_of_birth">
                                                Date of Birth (A.D):- mm/dd/YYYY<span style="color:red;">*</span>
                                            </label>
                                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control">
                                            <small id="dob-error" class="text-danger" style="display: none;">The date of birth cannot be in the future.</small>
                                        </div>


                                        <div class="form-column">
                                            <label for="date_of_birth_in_bs">Date of Birth (B.S):-YYYY-MM-DD<span
                                                    style="color:red;">*</span></label>
                                            <input type="text" name="date_of_birth_in_bs" id="date_of_birth_in_bs"
                                                class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                                pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ old('date_of_birth_in_bs') }}">
                                            <small
                                                class="text-danger">{{ $errors->first('date_of_birth_in_bs') }}</small>
                                        </div>

                                        <div class="form-column">
                                            <label for="age">Age<span style="color:red;">*</span></label>
                                            <input type="text" name="age" id="age" class="form-control" maxlength="3" readonly>
                                        </div>

                                    </div>
                                    <div class="form-row">


                                        <div class="form-column">

                                            <label class="d-block">Gender<span style="color:red;">*</span></label>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Male"
                                                    {{(old('gender') == '0') ? 'selected' : ''}} value="0"
                                                    required="required">
                                                <label class="form-check-label" for="Male">Male</label>
                                            </div>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Female"
                                                    {{(old('gender') == '1') ? 'selected' : ''}} value="1">
                                                <label class="form-check-label" for="Female">Female</label>
                                            </div>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="Other"
                                                    {{(old('gender') == '2') ? 'selected' : ''}} value="2">
                                                <label class="form-check-label" for="Other">Other</label>
                                            </div>
                                            <small
                                                class="text-danger">{{ $errors->first('gender') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="email">Email<span style="color:red;">*</span></label>
                                            <input type="email" name="email" id="email" value="{{ old('email') }}"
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
                                                <input type="text" value="{{ old('phone') }}" name="phone"
                                                    class="form-control phone-number" required>
                                            </div>
                                            <small class="text-danger">{{ $errors->first('phone') }}</small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="profile_pic">Profile picture</label>
                                            <input type="file" name="profile_pic" id="profile_pic" value="{{ old('profile_pic') }}" class="form-control">
                                            <small class="text-danger">{{ $errors->first('profile_pic') }}</small>
                                        </div>


                                        <div class="form-column">
                                            <label for="marital_status">Marital Status<span style="color:red;">*</span></label>
                                            <select class="form-control" name="marital_status" id="marital_status">
                                                <option value="">Select Status</option>
                                                <option {{(old('marital_status') === '0') ? 'selected' : ''}} value="0">Single</option>
                                                <option {{(old('marital_status') === '1') ? 'selected' : ''}} value="1">Married</option>
                                                <option {{(old('marital_status') === '2') ? 'selected' : ''}} value="2">Widowed</option>
                                                <option {{(old('marital_status') === '3') ? 'selected' : ''}} value="3">Separated</option>
                                                <option {{(old('marital_status') === '4') ? 'selected' : ''}} value="4">Divorced</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('marital_status') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label for="occupation">occupation</label>
                                            <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}"
                                                class="form-control">
                                            <small class="text-danger">{{ $errors->first('occupation') }}</small>
                                        </div>

                                    </div>
                                    <div class="form-row">
                                        <div class="form-column">
                                            <label for="blood_group">Blood Group</label>
                                            <select class="form-control" name="blood_group" id="blood_group">
                                                <option value="">Select Blood Group</option>
                                                <option {{ (old('blood_group') === 'A+') ? 'selected' : '' }} value="A+">A positive (A+)</option>
                                                <option {{ (old('blood_group') === 'A-') ? 'selected' : '' }} value="A-">A negative (A-)</option>
                                                <option {{ (old('blood_group') === 'B+') ? 'selected' : '' }} value="B+">B positive (B+)</option>
                                                <option {{ (old('blood_group') === 'B-') ? 'selected' : '' }} value="B-">B negative (B-)</option>
                                                <option {{ (old('blood_group') === 'AB+') ? 'selected' : '' }} value="AB+">AB positive (AB+)</option>
                                                <option {{ (old('blood_group') === 'AB-') ? 'selected' : '' }} value="AB-">AB negative (AB-)</option>
                                                <option {{ (old('blood_group') === 'O+') ? 'selected' : '' }} value="O+">O positive (O+)</option>
                                                <option {{ (old('blood_group') === 'O-') ? 'selected' : '' }} value="O-">O negative (O-)</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('blood_group') }}</small>
                                        </div>
                                        <div class="form-column">
                                            <label class="d-block">Under 16?<span style="color:red;">*</span></label>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="under_age_verification" id="Yes" value="0"
                                                    {{ old('under_age_verification') == '0' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="Yes">Yes</label>
                                            </div>
                                            <div class="form-check-inline">
                                                <input class="form-check-input" type="radio" name="under_age_verification" id="No" value="1"
                                                    {{ old('under_age_verification') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="No">No</label>
                                            </div>
                                            <small class="text-danger">{{ $errors->first('under_age_verification') }}</small>
                                        </div>

                                        <div class="form-column">


                                        </div>

                                    </div>
                                </div>

                                <div>
                                    <h6 style="text-align: center;">Citizenship Details</h6>
                                    <div style="text-align:center;">
                                        <small class="text-muted">Please fill all the fields marked with (<span style="color: red;">*</span>) if the person is of age.</small>
                                    </div>
                                </div>
                          
                            <hr />
                            <div class="dynamic-form-container" id="citizenship-details-container">
                                <div class="form-row">

                                    <div class="form-column">
                                        <label for="citizenship_number">Citizenship Number<span style="color:red;">*</span></label>
                                        <input type="text" name="citizenship_number" id="citizenship_number" value="{{ old('citizenship_number') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('citizenship_number') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="name_of_citizenship_issuing_office">Name of Citizenship Issuing Office<span style="color:red;">*</span></label>
                                        <input type="text" name="name_of_citizenship_issuing_office" id="name_of_citizenship_issuing_office" value="{{ old('name_of_citizenship_issuing_office') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('name_of_citizenship_issuing_office') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="place_of_citizenship_issue">
                                            Citizenship Place of Issue (District)<span style="color:red;">*</span>
                                        </label>
                                        <select class="form-control select2" name="place_of_citizenship_issue"
                                            id="place_of_citizenship_issue">
                                            <option value="">Select District</option>
                                            @foreach($districts as $district)
                                            <option value="{{ $district->name }}" {{ old('place_of_citizenship_issue') === $district->name ? 'selected' : '' }}>
                                                {{ $district->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>




                                </div>

                                <div class="form-row">



                                    <div class="form-column">
                                        <label for="date_of_citizenship_issue">Date of Issue(B.S)<span
                                                style="color:red;">*</span></label>
                                        <input type="text" name="date_of_citizenship_issue" id="date_of_citizenship_issue"
                                            class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                            pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ old('date_of_citizenship_issue')}}">
                                        <small
                                            class="text-danger">{{ $errors->first('date_of_citizenship_issue') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="citizenship_number_frontpic">Citizenship Number Frontpic<span style="color:red;">*</span></label>
                                        <input type="file" name="citizenship_number_frontpic" id="citizenship_number_frontpic" value="{{ old('citizenship_number_frontpic') }}" class="form-control">
                                        <small class="text-danger">{{ $errors->first('citizenship_number_frontpic') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="citizenship_number_backpic">Citizenship Number Backpic<span style="color:red;">*</span></label>
                                        <input type="file" name="citizenship_number_backpic" id="citizenship_number_backpic" value="{{ old('citizenship_number_backpic') }}" class="form-control">
                                        <small class="text-danger">{{ $errors->first('citizenship_number_backpic') }}</small>
                                    </div>

                                </div>



                            </div>

                            <br>
                            <br>
                            <div>
                                <h6 style="text-align: center;">National Identity Card Details</h6>
                            </div>
                            <hr />
                            <div class="dynamic-form-container" id="nin-details-container">
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="nin">National Identity Number(NIN-Enter Only Digits)</label>
                                        <input type="text" name="nin" id="nin" value="{{ old('nin') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('nin') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="date_of_nin_issue">Date of Issue(B.S)</label>
                                        <input type="text" name="date_of_nin_issue" id="date_of_nin_issue"
                                            class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                            pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ old('date_of_nin_issue')}}">
                                        <small
                                            class="text-danger">{{ $errors->first('date_of_citizenship_issue') }}</small>
                                    </div>


                                    <div class="form-column">
                                        <label for="nin_pic">National Identity Number pic</label>
                                        <input type="file" name="nin_pic" id="nin_pic" value="{{ old('nin_pic') }}" class="form-control">
                                        <small class="text-danger">{{ $errors->first('nin_pic') }}</small>
                                    </div>




                                </div>
                            </div>

                            <br>
                            <br>
                            <div>
                                <h6 style="text-align: center;">Birth Certificate Details</h6>

                                <div style="text-align:center;">
                                    <small class="text-muted">Please fill all the fields marked with (<span style="color: red;">*</span>) if the person is under age.</small>
                                </div>
                            </div>
                            <hr />
                            <div class="dynamic-form-container" id="birth-certificate-details">
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="birth_certificate_no">Birth Certificate Number<span style="color:red;">*</span></label>
                                        <input type="text" name="birth_certificate_no" id="birth_certificate_no" value="{{ old('birth_certificate_no') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('birth_certificate_no') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="date_of_birth_certificate_issue">Date of Issue(B.S)<span
                                                style="color:red;">*</span></label>
                                        <input type="text" name="date_of_birth_certificate_issue" id="date_of_birth_certificate_issue"
                                            class="form-control" placeholder="YYYY-MM-DD" maxlength="10"
                                            pattern="\d{4}-\d{2}-\d{2}" title="Enter the date in YYYY-MM-DD format" value="{{ old('date_of_birth_certificate_issue')}}">
                                        <small
                                            class="text-danger">{{ $errors->first('date_of_birth_certificate_issue') }}</small>
                                    </div>


                                    <div class="form-column">
                                        <label for="birth_certificate_pic">Birth Certificate pic<span style="color: red;">*</span></label>
                                        <input type="file" name="birth_certificate_pic" id="birth_certificate_pic" value="{{ old('birth_certificate_pic') }}" class="form-control">
                                        <small class="text-danger">{{ $errors->first('birth_certificate_pic') }}</small>
                                    </div>




                                </div>
                            </div>
                            <br>
                            <br>
                            <div>
                                <h6 style="text-align: center;">Other Details</h6>
                            </div>
                            <hr />
                            <div class="dynamic-form-container" id="other-details">
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="pan_no">PAN Number</label>
                                        <input type="text" name="pan_no" id="pan_no" value="{{ old('pan_no') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('pan_no') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="passport_number">Passport Number</label>
                                        <input type="text" name="passport_number" id="passport_number" value="{{ old('passport_number') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('passport_number') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="license_number">License Number</label>
                                        <input type="text" name="license_number" id="license_number" value="{{ old('license_number') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('license_number') }}</small>
                                    </div>




                                </div>

                            </div>
                            <br>
                            <br>



                            <div>
                                <h6 style="text-align: center;">Accused Family Details</h6>
                            </div>
                            <hr />
                            <div class="dynamic-form-container" id="family-details">
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="father_name">Father's First Name<span style="color:red;">*</span></label>
                                        <input type="text" name="father_name" id="father_name" value="{{ old('father_name') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('father_name') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="father_mname">Father's Middle Name</label>
                                        <input type="text" name="father_mname" id="father_mname" value="{{ old('father_mname') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('father_mname') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="father_lname">Father's Last Name<span style="color:red;">*</span></label>
                                        <input type="text" name="father_lname" id="father_lname" value="{{ old('father_lname') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('father_lname') }}</small>
                                    </div>




                                </div>

                                <div class="form-row">


                                    <div class="form-column">
                                        <label for="father_citizenship_number">Father's Citizenship Number<span style="color:red;">*</span></label>
                                        <input type="text" name="father_citizenship_number" id="father_citizenship_number" value="{{ old('father_citizenship_number') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('father_citizenship_number') }}</small>
                                    </div>



                                    <div class="form-column">
                                        <label for="father_nin">Father's National Identity Number</label>
                                        <input type="text" name="father_nin" id="father_nin" value="{{ old('father_nin') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('father_nin') }}</small>
                                    </div>


                                    <div class="form-column">

                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="mother_name">Mother's First Name<span style="color:red;">*</span></label>
                                        <input type="text" name="mother_name" id="mother_name" value="{{ old('mother_name') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('mother_name') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="mother_mname">Mother's Middle Name</label>
                                        <input type="text" name="mother_mname" id="mother_mname" value="{{ old('mother_mname') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('mother_mname') }}</small>
                                    </div>


                                    <div class="form-column">
                                        <label for="mother_lname">Mother's Last Name<span style="color:red;">*</span></label>
                                        <input type="text" name="mother_lname" id="mother_lname" value="{{ old('mother_lname') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('mother_lname') }}</small>
                                    </div>

                                </div>

                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="mother_citizenship_number">Mother's Citizenship Number<span style="color:red;">*</span></label>
                                        <input type="text" name="mother_citizenship_number" id="mother_citizenship_number" value="{{ old('mother_citizenship_number') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('mother_citizenship_number') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="mother_nin">Mother's NationalIdentity Number</label>
                                        <input type="text" name="mother_nin" id="mother_nin" value="{{ old('mother_nin') }}"
                                            class="form-control">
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
                                                {{ (old('spouse_gender') === '0') ? 'checked' : '' }} value="0" disabled>
                                            <label class="form-check-label" for="spouse_male">Male</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="spouse_gender" id="spouse_female"
                                                {{ (old('spouse_gender') === '1') ? 'checked' : '' }} value="1" disabled>
                                            <label class="form-check-label" for="spouse_female">Female</label>
                                        </div>
                                        <div class="form-check-inline">
                                            <input class="form-check-input" type="radio" name="spouse_gender" id="spouse_other"
                                                {{ (old('spouse_gender') === '2') ? 'checked' : '' }} value="2" disabled>
                                            <label class="form-check-label" for="spouse_other">Other</label>
                                        </div>
                                        <small class="text-danger">{{ $errors->first('spouse_gender') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="spouse_name">Spouse Name</label>
                                        <input type="text" name="spouse_name" id="spouse_name" value="{{ old('spouse_name') }}"
                                            class="form-control" disabled>
                                        <small class="text-danger">{{ $errors->first('spouse_name') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="spouse_citizenship_number">Spouse Citizenship Number</label>
                                        <input type="text" name="spouse_citizenship_number" id="spouse_citizenship_number"
                                            value="{{ old('spouse_citizenship_number') }}" class="form-control" disabled>
                                        <small class="text-danger">{{ $errors->first('spouse_citizenship_number') }}</small>
                                    </div>



                                </div>
                                <div class="form-row">
                                    <div class="form-column">
                                        <label for="spouse_nin">Spouse National Identity Number</label>
                                        <input type="text" name="spouse_nin" id="spouse_nin" value="{{ old('spouse_nin') }}"
                                            class="form-control" disabled>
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

                            <div>
                                <h6 style="text-align: center;">Accused Address</h6>
                            </div>
                            <hr />
                            <div class="dynamic-form-container" id="address-details">
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<h6>Permanent Address</h6>
                                <br>
                                <div class="form-row">


                                    <div class="form-column">
                                        <label>Mobile Number<span style="color:red;">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-phone"></i>
                                                </div>
                                            </div>
                                            <input type="text" value="{{ old('accused_permanent_phone') }}" name="accused_permanent_phone"
                                                class="form-control phone-number" maxlength="10" id="accused_permanent_phone">
                                        </div>
                                        <small class="text-danger" id="accused_permanent_phone_error"></small>
                                    </div>
                                    <div class="form-column">
                                        <label for="accused_permanent_email">Email<span style="color:red;">*</span></label>
                                        <input type="email" name="accused_permanent_email" id="accused_permanent_email" value="{{ old('accused_permanent_email') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('accused_permanent_email') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="province">Province<span style="color:red;">*</span></label>
                                        <select class="form-control" name="accused_permanent_province" id="province-dropdown">
                                            <option value="">Select Province</option>
                                            @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}" {{ old('accused_permanent_province', $accused->province_id ?? '') == $province->id ? 'selected' : '' }}>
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
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_permanent_district') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="municipality">Municipality</label>
                                        <select class="form-control" name="accused_permanent_municipality" id="municipality-dropdown">
                                            <option value="">Select District First</option>
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_permanent_municipality') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="ward">Ward<span style="color:red;">*</span></label>
                                        <select class="form-control" name="accused_permanent_ward" id="ward-dropdown">
                                            <option value="">Select Municipality First</option>
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_permanent_ward') }}</small>
                                    </div>


                                </div>

                                <div class="form-row">

                                    <div class="form-group" style="margin:0px 15px;">
                                        <label for="accused_permanent_street">Street/ Village<span style="color:red;">*</span></label>
                                        <input type="text" name="accused_permanent_street" id="accused_permanent_street" value="{{ old('accused_permanent_street') }}"
                                            class="form-control" size="43">
                                        <small class="text-danger">{{ $errors->first('accused_permanent_street') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="accused_permanent_landmark">Permanent Landmank</label>
                                        <input type="text" name="accused_permanent_landmark" id="accused_permanent_landmark" value="{{ old('accused_permanent_landmark') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('accused_permanent_landmark') }}</small>
                                    </div>



                                </div>
                                <br>
                                <br><br>
                                <br>
                                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <h6>Temporary Address</h6>
                                    <br>
                                </div>

                                <div class="form-row">



                                    <div class="form-column">
                                        <label>Mobile Number<span style="color:red;">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-phone"></i>
                                                </div>
                                            </div>
                                            <input type="text" value="{{ old('accused_temporary_phone') }}" name="accused_temporary_phone"
                                                class="form-control phone-number" maxlength="10" id="accused_temporary_phone">
                                        </div>
                                        <small class="text-danger" id="accused_temporary_phone_error"></small>
                                    </div>
                                    <div class="form-column">
                                        <label for="accused_temporary_email">Email<span style="color:red;">*</span></label>
                                        <input type="email" name="accused_temporary_email" id="accused_temporary_email" value="{{ old('accused_temporary_email') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('accused_temporary_email') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="temporary-province">Temporary Province<span style="color:red;">*</span></label>
                                        <select class="form-control" name="accused_temporary_province" id="temporary-province">
                                            <option value="">Select Province</option>
                                            @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}" {{ old('accused_temporary_province') == $province->id ? 'selected' : '' }}>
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
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_temporary_district') }}</small>
                                    </div>
                                    <div class="form-column">
                                        <label for="temporary-municipality">Temporary Municipality</label>
                                        <select class="form-control" name="accused_temporary_municipality" id="temporary-municipality">
                                            <option value="">Select District First</option>
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_temporary_municipality') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="temporary-ward">Temporary Ward<span style="color:red;">*</span></label>
                                        <select class="form-control" name="accused_temporary_ward" id="temporary-ward">
                                            <option value="">Select Municipality First</option>
                                        </select>
                                        <small class="text-danger">{{ $errors->first('accused_temporary_ward') }}</small>
                                    </div>




                                </div>
                                <div class="form-row">

                                    <div class="form-group" style="margin:0px 15px;">
                                        <label for="accused_temporary_street">Street/ Village<span style="color:red;">*</span></label>
                                        <input type="text" name="accused_temporary_street" id="accused_temporary_street" value="{{ old('accused_temporary_street') }}"
                                            class="form-control" size="43">
                                        <small class="text-danger">{{ $errors->first('accused_temporary_street') }}</small>
                                    </div>

                                    <div class="form-column">
                                        <label for="accused_temporary_landmark">Temporary Landmark</label>
                                        <input type="text" name="accused_temporary_landmark" id="accused_temporary_landmark" value="{{ old('accused_temporary_landmark') }}"
                                            class="form-control">
                                        <small class="text-danger">{{ $errors->first('accused_temporary_landmark') }}</small>
                                    </div>


                                </div>
                            </div>
                            <div>
                                <div>
                                    <h6 align="center">Case Details</h6>
                                </div>
                                <hr />
                                <!-- Container for Dynamic Form -->
                                <div class="dynamic-form-container">
                                    <div class="form-row">


                                    <div class="form-column">
                                        <label for="court_id">District Court</label>
                                        <select class="form-control" name="court_id" id="court_id">
                                            <option value="">Select District Court</option>
                                            @foreach ($districtCourts as $districtCourt)
                                            <option value="{{ $districtCourt->id }}"
                                                {{ (old('court_id') == $districtCourt->id || (isset($selectedCourtId) && $selectedCourtId == $districtCourt->id)) ? 'selected' : '' }}>
                                                {{ $districtCourt->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <small class="text-danger" id="courtError"></small>
                                    </div>

                                    <div class="form-column">
                                        <label for="case_id">Case Name</label>
                                        <select class="form-control select2" name="case_id" id="case_id" disabled>
                                            <option value="">Select Case List</option>
                                            @foreach ($cases as $case)
                                            <option value="{{ $case->id }}" {{ old('case_id') == $case->id ? 'selected' : '' }}>
                                                {{ $case->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <small class="text-danger" id="caseError"></small>
                                    </div>




                                        <div class="form-column">
                                        </div>
                                    </div>

                                </div>
                                <!-- <br><br>
                                  <div>
                                    <h6 align="center">Judgement Documents</h6>
                                </div>
                                  <div class="dynamic-form-container">
                                
                                <div class="form-row">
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
                                       <option {{(old('status') === '0') ? 'selected' : ''}} value="0">Clean Cheat</option>
                                       <option {{(old('status') === '1') ? 'selected' : ''}} value="1">Suffering</option>
                                    <option {{(old('status') === '2') ? 'selected' : ''}} value="2">Contactless</option>
                                    <option {{(old('status') === '3') ? 'selected' : ''}} value="3">Criminal</option>
                                    
                                    </select>
                               <small class="text-danger">{{ $errors->first('status') }}</small>
                                  </div>
                           
                              </div>
                              </div> -->

                            </div>


                            <!-- Footer Buttons -->
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <a href="{{ url('supreme/accused/list') }}" class="btn btn-secondary">Cancel</a>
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
        document.getElementById(inputId).addEventListener('input', function(e) {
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


<script>
    $(document).ready(function() {
        // Fetch districts based on province
        $('#province-dropdown').on('change', function() {
            var provinceId = this.value;
            $("#district-dropdown").html('<option value="">Select District</option>');
            $.ajax({
                url: "{{ url('get-districts-by-province') }}",
                type: "POST",
                data: {
                    province_id: provinceId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.districts, function(key, value) {
                        $("#district-dropdown").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });

        // Fetch municipalities based on district
        $('#district-dropdown').on('change', function() {
            var districtId = this.value;
            $("#municipality-dropdown").html('<option value="">Select Municipality</option>');
            $.ajax({
                url: "{{ url('get-municipalities-by-district') }}",
                type: "POST",
                data: {
                    district_id: districtId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.municipalities, function(key, value) {
                        $("#municipality-dropdown").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });

        // Fetch wards based on municipality
        $('#municipality-dropdown').on('change', function() {
            var municipalityId = this.value;
            $("#ward-dropdown").html('<option value="">Select Ward</option>');
            $.ajax({
                url: "{{ url('get-wards-by-municipality') }}",
                type: "POST",
                data: {
                    municipality_id: municipalityId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.wards, function(key, value) {
                        $("#ward-dropdown").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                    });
                }
            });
        });
    });
</script>




<script>
    $(document).ready(function() {
        // Fetch districts based on temporary province
        $('#temporary-province').on('change', function() {
            var provinceId = this.value;
            $("#temporary-district").html('<option value="">Select District</option>');
            $("#temporary-municipality").html('<option value="">Select District First</option>');
            $("#temporary-ward").html('<option value="">Select Municipality First</option>');

            if (provinceId) {
                $.ajax({
                    url: "{{ url('get-districts-by-province') }}",
                    type: "POST",
                    data: {
                        province_id: provinceId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $.each(result.districts, function(key, value) {
                            $("#temporary-district").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch municipalities based on temporary district
        $('#temporary-district').on('change', function() {
            var districtId = this.value;
            $("#temporary-municipality").html('<option value="">Select Municipality</option>');
            $("#temporary-ward").html('<option value="">Select Municipality First</option>');

            if (districtId) {
                $.ajax({
                    url: "{{ url('get-municipalities-by-district') }}",
                    type: "POST",
                    data: {
                        district_id: districtId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $.each(result.municipalities, function(key, value) {
                            $("#temporary-municipality").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch wards based on temporary municipality
        $('#temporary-municipality').on('change', function() {
            var municipalityId = this.value;
            $("#temporary-ward").html('<option value="">Select Ward</option>');

            if (municipalityId) {
                $.ajax({
                    url: "{{ url('get-wards-by-municipality') }}",
                    type: "POST",
                    data: {
                        municipality_id: municipalityId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $.each(result.wards, function(key, value) {
                            $("#temporary-ward").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                        });
                    }
                });
            }
        });
    });
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Disable Case Name initially
    $("#case_id").prop("disabled", true);

    $("#court_id").change(function() {
        var courtValue = $(this).val();
        
        if (courtValue) {
            $("#case_id").prop("disabled", false);
            $("#courtError").text(""); // Remove error message
        } else {
            $("#case_id").prop("disabled", true);
            $("#courtError").text("Please select a District Court first."); // Show error message
        }
    });
});
</script>



<script>
    document.getElementById('date_of_birth').addEventListener('input', function() {
        const dobInput = this;
        const dob = new Date(dobInput.value); // Selected date
        const today = new Date(); // Today's date
        const errorElement = document.getElementById('dob-error');
        const ageInput = document.getElementById('age');

        // Check if the selected date is in the future
        if (dob > today) {
            errorElement.style.display = 'block'; // Show error message
            ageInput.value = ''; // Clear age field
        } else {
            errorElement.style.display = 'none'; // Hide error message

            // Calculate age
            let age = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();

            // Adjust age if the current month/day is before the birth month/day
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            // Set age if valid
            ageInput.value = age >= 0 ? age : '';
        }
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
    document.addEventListener('DOMContentLoaded', function() {
        const under16Yes = document.getElementById('Yes');
        const under16No = document.getElementById('No');
        const citizenshipDetails = document.getElementById('citizenship-details-container');
        const birthCertificateDetails = document.getElementById('birth-certificate-details');
        const sectionsToValidate = [
            'nin-details-container',
            'other-details',
            'family-details',
            'address-details'
        ];
        let isAlertShown = false; // Flag to prevent multiple alerts
        let preventFocusEvent = false; // Flag to disable focus temporarily

        const toggleFieldsBasedOnAge = (isUnder16) => {
            const citizenshipInputs = citizenshipDetails.querySelectorAll('input, select');
            const birthCertificateInputs = birthCertificateDetails.querySelectorAll('input, select');

            if (isUnder16) {
                // Remove required attribute for citizenship and add it for birth certificate
                citizenshipInputs.forEach(input => input.removeAttribute('required'));
                birthCertificateInputs.forEach(input => input.setAttribute('required', 'required'));
            } else {
                // Add required attribute for citizenship and remove it for birth certificate
                citizenshipInputs.forEach(input => input.setAttribute('required', 'required'));
                birthCertificateInputs.forEach(input => input.removeAttribute('required'));
            }
        };

        const validateSectionBeforeInput = (section, errorMessage) => {
            const requiredFields = section.querySelectorAll('input[required], select[required]');
            for (const field of requiredFields) {
                if (!field.value) {
                    if (!isAlertShown) { // Show alert only if it hasn't been shown
                        isAlertShown = true;
                        preventFocusEvent = true; // Prevent focus events during the alert
                        swal({
                            title: "Incomplete Details",
                            text: errorMessage,
                            icon: "warning",
                            button: "OK"
                        }).then(() => {
                            isAlertShown = false; // Reset the alert flag
                            preventFocusEvent = false; // Re-enable focus events
                        });
                    }
                    return false;
                }
            }
            return true;
        };

        under16Yes.addEventListener('change', () => toggleFieldsBasedOnAge(true));
        under16No.addEventListener('change', () => toggleFieldsBasedOnAge(false));

        sectionsToValidate.forEach(sectionId => {
            const sectionElement = document.getElementById(sectionId);
            if (sectionElement) {
                sectionElement.addEventListener('focusin', () => {
                    if (
                        (!preventFocusEvent && under16No.checked && !validateSectionBeforeInput(citizenshipDetails, "Please complete citizenship details before filling in this section.")) ||
                        (!preventFocusEvent && under16Yes.checked && !validateSectionBeforeInput(birthCertificateDetails, "Please complete birth certificate details before filling in this section."))
                    ) {
                        document.activeElement.blur();
                    }
                });
            }
        });

        // Initialize based on previous selection
        toggleFieldsBasedOnAge(under16Yes.checked);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const under16Yes = document.getElementById('Yes');
        const under16No = document.getElementById('No');
        const sectionsToValidate = [
            'birth-certificate-details',
            'other-details',
            'family-details',
            'address-details',
            'nin-details-container',
            'citizenship-details-container'
        ];
        let isAlertShown = false; // Prevent multiple alerts

        // Function to check if "Under 16?" is selected
        const isUnder16Selected = () => under16Yes.checked || under16No.checked;

        const validateUnder16Selection = () => {
            if (!isUnder16Selected()) {
                if (!isAlertShown) { // Show alert only once
                    isAlertShown = true;
                    swal({
                        title: "Selection Required",
                        text: "Please select 'Under 16?' before proceeding to fill out other sections.",
                        icon: "warning",
                        button: "OK"
                    }).then(() => {
                        isAlertShown = false; // Reset the alert flag
                    });
                }
                return false;
            }
            return true;
        };

        // Add focusin event to each section to validate "Under 16?" selection
        sectionsToValidate.forEach(sectionId => {
            const sectionElement = document.getElementById(sectionId);
            if (sectionElement) {
                sectionElement.addEventListener('focusin', () => {
                    if (!validateUnder16Selection()) {
                        document.activeElement.blur(); // Remove focus if validation fails
                    }
                });
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
        const swalButton = document.getElementById('swal-3'); // Get the SweetAlert button

        // Function to check if "Under 16?" is selected
        const isUnder16Selected = () => under16Yes.checked || under16No.checked;

        const validateUnder16Selection = () => {
            if (!isUnder16Selected()) {
                if (!isAlertShown) { // Show alert only once
                    isAlertShown = true;
                    swal({
                        title: "Selection Required",
                        text: "Please select 'Under 16?' before proceeding to fill out other sections.",
                        icon: "warning",
                        button: "OK"
                    }).then(() => {
                        isAlertShown = false; // Reset the alert flag
                    });
                }
                return false;
            }
            return true;
        };

        // Add focusin event to each section to validate "Under 16?" selection
        sectionsToValidate.forEach(sectionId => {
            const sectionElement = document.getElementById(sectionId);
            if (sectionElement) {
                sectionElement.addEventListener('focusin', () => {
                    if (!validateUnder16Selection()) {
                        document.activeElement.blur(); // Remove focus if validation fails
                    }
                });
            }
        });

        // Handling the SweetAlert button manually
        swalButton.addEventListener('click', function() {
            if (!validateUnder16Selection()) {
                swal({
                    title: "Selection Required",
                    text: "Please select 'Under 16?' before proceeding to fill out other sections.",
                    icon: "warning",
                    button: "OK"
                });
            }
        });
    });
</script>

<button type="button" onclick="addField()">Add New Row</button>


@endsection