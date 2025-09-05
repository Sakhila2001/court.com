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
                            <h4 >Record Details</h4>
                            <div style="margin-left: 700px;">                               
                                 @if(!empty($record->profile_pic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $record->profile_pic) }}" 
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
                                        <td>{{ trim(($record->first_name ?? '') . ' ' . ($record->middle_name ?? '') . ' ' . ($record->last_name ?? '')) }}</td>
                                        <td></td>
                                        <td><b>Date of Appointment(A.D):</b></td>
                                        <td>{{ $record->date_of_appointment }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Email:</b></td>
                                        <td>{{ $record->email }}</td>
                                        <td></td>
                                        <td><b>Contact No:</b></td>
                                        <td>{{$record->phone}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                    <td><b>Gender:</b></td>
                                        <td>
                                            @if($record->gender == 0) Male 
                                            @elseif($record->gender == 1) Female 
                                            @else Other 
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Active Service Years:</b></td>
                                        <td>{{$record->active_service_years	}}</td>
                                        
                                       
                                        
                                    </tr>

                                    <tr>
                                        <td><b>Citizenship Number:</b></td>
                                        <td>{{ $record->citizenship_number }}</td>
                                        <td></td>
                                        <td><b>National Identity Number:</b></td>
                                        <td>{{$record->nin}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Citizenship Number Front Pic:</b></td>
                                        <td>
                                            @if(!empty($record->citizenship_number_frontpic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $record->citizenship_number_frontpic) }}" 
                                                         alt="Citizenship Front Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $record->citizenship_number_frontpic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Citizenship Number Back Pic:</b></td>
                                        <td>
                                            @if(!empty($record->citizenship_number_backpic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $record->citizenship_number_backpic) }}" 
                                                         alt="Citizenship Back Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $record->citizenship_number_backpic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>NIN Picture</b></td>
                                        <td>
                                            @if(!empty($record->nin_pic))
                                                <div>
                                                    <img src="{{ asset('storage/app/public/' . $record->nin_pic) }}" 
                                                         alt="NIN Pic" 
                                                         style="max-width: 50px; max-height: 50px; border: 1px solid #ddd;">
                                                    <!-- Display the View button only if the picture exists -->
                                                    <a href="{{ asset('storage/app/public/' . $record->nin_pic) }}" 
                                                       target="_blank" class="btn-view">View</a>
                                                </div>
                                            @else
                                                <p>No picture uploaded</p>
                                            @endif
                                        </td>
                                        <td></td>
                                        <td><b>Court District</b></td>
                                        <td>{{ $record->court_district }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>License Number:</b></td>
                                        <td>{{ $record->license_number }}</td>
                                        <td></td>
                                        <td><b>Court:</b></td>
                                        <td>
                                            <select id="district_court_id" name="district_court_id" class="form-control select-disabled" disabled>
                                                <option value="">Select</option>
                                                @foreach ($districtCourts as $districtCourt)
                                                    <option value="{{ $districtCourt->id }}" 
                                                            {{ old('district_court_id', $record->district_court_id) == $districtCourt->id ? 'selected' : '' }}>
                                                        {{ $districtCourt->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                           
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Created at:</b></td>
                                        <td>{{ $record->created_at }}</td>
                                        <td></td>
                                        <td><b>Status</b></td>
                                        <td>
                                            @switch($record->status)
                                                @case(0) In Service @break
                                                @case(1) Retired @break
                                                @case(2) Transferred @break
                                                @case(3) Promoted @break
                                                @case(4) Resigned @break
                                                @case(5) Suspended @break
                                                @default Unknown
                                            @endswitch
                                        </td>
                                        
                                    </tr>
                                   
@if($record->status == 1) <!-- Retired -->
<tr>
    <td><b>Date of Retirement:</b></td>
    <td>{{ $record->date_of_retirement ?? 'N/A' }}</td>
    <td></td>
    <td></td>
    <td></td>
</tr>
@endif

@if($record->status == 2) <!-- Transferred -->
<tr>
    <td><b>Date of Transfer:</b></td>
    <td>{{ $record->date_of_transfer ?? 'N/A' }}</td>
    <td></td>
    <td><b>Transfer Court:</b></td>
    <td>
    <select id="transfer_court" name="transfer_court" class="form-control select-disabled" disabled>
        <option value="">Select</option>
        @foreach ($districtCourts as $districtCourt)
            <option value="{{ $districtCourt->id }}" {{ old('transfer_court', $record->transfer_court) == $districtCourt->id ? 'selected' : '' }}>
                {{ $districtCourt->name }}
            </option>
        @endforeach
    </select>
</td>

</tr>
@endif

@if($record->status == 3) <!-- Promoted -->
<tr>
    <td><b>Date of Promotion:</b></td>
    <td>{{ $record->date_of_promotion ?? 'N/A' }}</td>
    <td></td>
    <td><b>Promotion Court:</b></td>
    <td>
    <select id="promotion_court" name="promotion_court" class="form-control select-disabled" disabled>
        <option value="">Select</option>
        @foreach ($highCourts as $highCourt)
            <option value="{{ $highCourt->id }}" {{ old('promotion_court', $record->promotion_court) == $highCourt->id ? 'selected' : '' }}>
                {{ $highCourt->name }}
            </option>
        @endforeach
    </select>
</td>

</tr>
@endif

@if($record->status == 4) <!-- Resigned -->
<tr>
    <td><b>Date of Resignation:</b></td>
    <td>{{ $record->date_of_resignation ?? 'N/A' }}</td>
    <td></td>
    <td><b>Resignation Cause:</b></td>
    <td>{{ $record->resignation_cause ?? 'N/A' }}</td>
</tr>
@endif

@if($record->status == 5) <!-- Suspended -->
<tr>
    <td><b>Date of Suspension:</b></td>
    <td>{{ $record->date_of_suspension ?? 'N/A' }}</td>
    <td></td>
    <td><b>Suspension Cause:</b></td>
    <td>{{ $record->suspension_cause ?? 'N/A' }}</td>
</tr>
@endif
                                    
                                   
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <a href="{{ url('supreme/judge/list') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
