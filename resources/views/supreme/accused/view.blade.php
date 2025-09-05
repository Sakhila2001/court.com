@extends('supreme.layouts.app')

@section('content')

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
        overflow: hidden;
    }

    .card-header {
        background-color: #007bff;
        color: #fff;
        font-size: 1.5rem;
        font-weight: 600;
        border-bottom: 2px solid #007bff;
        text-align: center;
    }

    .card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group p {
        color: #555;
    }

    .card-footer {
        background-color: #f7f7f7;
        text-align: right;
        padding: 15px;
    }

    .btn {
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .btn-view {
        margin-top: 5px;
        color: #007bff;
        text-decoration: underline;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .card {
            margin: 20px 10px;
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }
    }

   /* Apply background color when select is disabled */
.select-disabled:disabled {
    background-color: white;
    color: black; /* Optional: To make the text color indicate the disabled state */
    border: none; /* Remove border */
    appearance: none; /* Remove dropdown icon */
    -webkit-appearance: none; /* For Safari */
    -moz-appearance: none; /* For Firefox */
}

/* Optional: Remove the dropdown arrow for disabled select in other browsers */
.select-disabled:disabled::-webkit-outer-spin-button,
.select-disabled:disabled::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.select-disabled:disabled::-ms-expand {
    display: none;
}

    td{
        padding-top: 100px;
    }
</style>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10">
                    <div class="card">
                        <div class="card-header" >
                            <h4 >Accused Record Details</h4>
                            <div style="margin-left: 700px;">                               
                                 @if(!empty($accused->profile_pic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $accused->profile_pic) }}" 
                                                         alt="Profile Picture" 
                                                         style="max-width: 100px; max-height: 100px; border: 1px solid #ddd;">
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif</div>
                        </div>
                       
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Details</th>
                                        <th width="5px"></th>
                                        <th>Field</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                        <td><b>Name:</b></td>
                                        <td>{{ trim(($accused->name ?? '') . ' ' . ($accused->mname ?? '') . ' ' . ($accused->lname ?? '')) }}</td>
                                        <td></td>
                                        <td><b>Date of Birth(A.D):-YYYY-MM-DD:</b></td>
                                        <td>{{ $accused->date_of_birth }}</td>
                                        
                                    </tr>
                                    <tr>
                                    <td><b>Date of Birth (B.S):-YYYY-MM-DD:</b></td>
                                        <td>{{ $accused->date_of_birth_in_bs }}
                                        </td>
                                        <td></td>
                                        <td><b>Age:</b></td>
                                        <td>{{$accused->age}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                    <td><b>Gender:</b></td>
                                        <td>
                                            @if($accused->gender == 0) Male 
                                            @elseif($accused->gender == 1) Female 
                                            @else Other 
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Email:</b></td>
                                        <td>{{$accused->email	}}</td>
                                        
                                       
                                        
                                    </tr>

                                    <tr>
                                        <td><b>Phone Number:</b></td>
                                        <td>{{ $accused->phone }}</td>
                                        <td></td>
                                        <td><b>Occupation:</b></td>
                                        <td>{{$accused->occupation ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                 
                                    <tr>
                                        <td><b>Marital Status:</b></td>
                                        <td>
                                            @switch($accused->marital_status)
                                                @case(0) Single @break
                                                @case(1) Married @break
                                                @case(2) Widowed @break
                                                @case(3) Separated @break
                                                @case(4) Divorced @break
                                                @default Unknown
                                            @endswitch
                                        </td>
                                        <td></td>
                                        <td><b></b></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="padding:30px 0px;"><h6 align="center">Citizenship Deiails</h6></td>
                                    </tr>
                                    <tr>
                                        <td><b>National Identity Number:</b></td>
                                        <td>{{ $accused->nin ??'N/A'}}</td>
                                        <td></td>
                                        <td><b>Citizenship Number:</b></td>
                                        <td>{{$accused->citizenship_number ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Citizenship Date of Issue(B.S):</b></td>
                                        <td>{{ $accused->date_of_citizenship_issue }}</td>
                                        <td></td>
                                        <td><b>Citizenship Place of Issue (District):</b></td>
                                        <td> {{$accused->place_of_citizenship_issue}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Passport Number:</b></td>
                                        <td>{{ $accused->passport_number ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>License Number:</b></td>
                                        <td>{{$accused->license_number ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Citizenship Number Front Pic:</b></td>
                                        <td> @if(!empty($accused->citizenship_number_frontpic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $accused->citizenship_number_frontpic) }}" 
                                                         alt="Citizenship Front Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $accused->citizenship_number_frontpic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Citizenship Number Back Pic:</b></td>
                                        <td> @if(!empty($accused->citizenship_number_backpic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $accused->citizenship_number_backpic) }}" 
                                                         alt="Citizenship Back Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $accused->citizenship_number_backpic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                        
                                    </tr>
                                    
                                    @if(!empty($accused->nin_pic))
                                    <tr>
                                        <td><b>NIN pic:</b></td>
                                        <td> @if(!empty($accused->nin_pic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $accused->nin_pic) }}" 
                                                         alt="NIN Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $accused->nin_pic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b></b></td>
                                        <td>
                                        </td>
                                        
                                    </tr>
                                    @endif
                                    <tr>
                                        <!-- <td colspan="4"> <h6 align="center">Accused Family Details</h6></td> -->
                                        <td colspan="5" style="padding:30px 0px;"><h6 align="center">Accused Family Details</h6></td>

                                    </tr>
                                    <tr>
                                        <td><b>Father's Name:</b></td>
                                        <td>{{ trim(($accused->father_name ?? '') . ' ' . ($accused->father_mname ?? '') . ' ' . ($accused->father_lname ?? '')) }}</td>
                                        <td></td>
                                        <td><b>Father's Citizenship Number:</b></td>
                                        <td>{{$accused->father_citizenship_number ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Father's National Identity Number:</b></td>
                                        <td>{{ $accused->father_nin ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Mother's First Name</b></td>
                                        <td>{{ trim(($accused->mother_name ?? '') . ' ' . ($accused->mother_mname ?? '') . ' ' . ($accused->mother_lname ?? '')) }}</td>
                                        </td>
                                        
                                    </tr>

                                    <tr>
                                        <td><b>Mother's Citizenship Number:</b></td>
                                        <td>{{ $accused->mother_citizenship_number ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Mother's NationalIdentity Number</b></td>
                                        <td>{{$accused->license_number ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    @if($accused->marital_status == "1")
                                                    <tr>
                                                        <td><b>Spouse Gender:</b></td>
                                                        <td>
                                                            @if($accused->spouse_gender === 0) 
                                                                Male
                                                            @elseif($accused->spouse_gender === 1) 
                                                                Female
                                                            @elseif($accused->spouse_gender === 2) 
                                                                Other
                                                            @else 
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td></td>
                                                        <td><b>Spouse Name:</b></td>
                                                        <td>{{ $accused->spouse_name ?? 'N/A' }}</td>
                                                    </tr>
                                        <tr>
                                        <td><b>Spouse Citizenship Number:</b></td>
                                        <td>{{ $accused->spouse_citizenship_number ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Spouse National Identity Number:</b></td>
                                        <td>{{$accused->spouse_nin ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                                @endif

                                    <tr>
                                       <td colspan="5" style="padding:30px 0px;"><h6 align="center">Accused Address</h6></td>     
                                    </tr>
                                    <tr>
                                        <td colspan="2" padding="-10px 0px"><p style="color:grey;" align="center">Permanent Address</p></td>
                                        <td></td>
                                        <td colspan="2" padding="-10px 0px"><p style="color:grey;" align="center">Temporary Address</p></td>

                                        
                                    </tr>
 
                                    <tr>
                                        <td><b>Mobile Number:</b></td>
                                        <td>{{ $accused->accused_permanent_phone ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Mobile Number:</b></td>
                                        <td>{{$accused->accused_temporary_phone ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                  
                                  
                                  
                                    <tr>
                                    <td><b>Province:</b></td>
                                    <td>
                                        {{ $accused->accused_permanent_province ? $provinces->find($accused->accused_permanent_province)->name : 'N/A' }}
                                    </td>
                                    <td></td>
                                    <td><b>Province:</b></td>
                                    <td>
                                        {{ $accused->accused_temporary_province ? $provinces->find($accused->accused_temporary_province)->name : 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>District:</b></td>
                                    <td>
                                        {{ $accused->accused_permanent_district ? $districts->find($accused->accused_permanent_district)->name : 'N/A' }}
                                    </td>
                                    <td></td>
                                    <td><b>District:</b></td>
                                    <td>
                                        {{ $accused->accused_temporary_district ? $districts->find($accused->accused_temporary_district)->name : 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                        <td><b>Municipality:</b></td>
                                        <td>
                                            {{ $accused->accused_permanent_municipality ? $municipalities->find($accused->accused_permanent_municipality)->name : 'N/A' }}
                                        </td>
                                        <td></td>
                                        <td><b>Municipality:</b></td>
                                        <td>
                                            {{ $accused->accused_temporary_municipality ? $municipalities->find($accused->accused_temporary_municipality)->name : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                    <td><b>Ward:</b></td>
                                    <td>
                                        {{ $accused->accused_permanent_ward ? $wards->find($accused->accused_permanent_ward)->ward_number : 'N/A' }}
                                    </td>
                                    <td></td>
                                    <td><b>Ward:</b></td>
                                    <td>
                                        {{ $accused->accused_temporary_ward ? $wards->find($accused->accused_temporary_ward)->ward_number : 'N/A' }}
                                    </td>
                                </tr>
                                    <tr>
                                        <td><b>Street/ Village:</b></td>
                                        <td>{{ $accused->accused_permanent_street ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Street/ Village:</b></td>
                                        <td>{{$accused->accused_temporary_street ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Landmark:</b></td>
                                        <td>{{ $accused->accused_permanent_landmark ??'N/A' }}</td>
                                        <td></td>
                                        <td><b>Landmark:</b></td>
                                        <td>{{$accused->accused_temporary_landmark ??'N/A'}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                       <td colspan="5" style="padding:30px 0px;"><h6 align="center">Case Details</h6></td>     
                                    </tr>
                                    <tr>
                                    <td><b>Case Category:</b></td>
                                    <td>
                                        {{ $accused->case_category_id ? $categorys->find($accused->case_category_id)->name : 'N/A' }}
                                    </td>
                                    <td></td>
                                    <td><b>Case Sub Category:</b></td>
                                    <td>
                                        {{ $accused->case_sub_category_id ? $subcategorys->find($accused->case_sub_category_id)->name : 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>Case Name</b></td>
                                    <td>
                                        {{ $accused->case_id ? $cases->find($accused->case_id)->name : 'N/A' }}
                                    </td>
                                       
                                        <td></td>
                                        <td></td>
                                        <td>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                       <td colspan="5" style="padding:30px 0px;"><h6 align="center">Judgement Documents</h6></td>     
                                    </tr>
                                    <tr>
                                    <td><b>File:</b></td>
                                        <td> @if ($accused->file_name)
                                                <p><a href="{{ url('public/uploads/' . $accused->file_name) }}" target="_blank">{{ $accused->file_original_name }}</a></p>
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Status</b></td>
                                        <td>
                                            @switch($accused->status)
                                                @case(0) Clean Cheat @break
                                                @case(1) Suffering @break
                                                @case(2) Dismissed @break
                                                @case(3) Concluded @break
                                                @case(4) Reopened @break
                                                @default Unknown
                                            @endswitch
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <a href="{{ url('supreme/accused/list') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
