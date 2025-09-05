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
        padding: 0 15px;
    }

    .form-column input,
    .form-column select {
        width: 100%;
    }

    @media (max-width: 768px) {
        .form-column {
            flex: 1 1 100%;
        }
    }
</style>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h4>Edit Judgement Form</h4>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <!-- Judgement Information -->
                                <h6 class="text-center">Judgement Information</h6>
                                <hr />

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
                                            <label for="court_id">District Court</label>
                                            <select class="form-control" name="court_id" id="court_id" disabled>
                                                <option value="">Select District Court</option>
                                                @foreach ($districtCourts as $districtCourt)
                                                <option value="{{ $districtCourt->id }}"
                                                    {{ $accused->court_id == $districtCourt->id ? 'selected' : '' }}>
                                                    {{ $districtCourt->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <br><br>

                                <!-- Judgement Documents -->
                                <h6 class="text-center">Judgement Documents</h6>
                                <hr />

                                <div class="dynamic-form-container">
                                    <!-- File and Status -->
                                    <div class="form-row">
                                    <div class="form-column">
                                        <label for="judgement_date">Judgement Date</label>
                                        <input 
                                            type="date" 
                                            name="judgement_date" 
                                            id="judgement_date" 
                                            value="{{ $accused->judgement_date}}" 
                                            class="form-control">
                                    </div>
                                    <div class="form-column">
                                            <label for="penalty_type">Penalty Type</label>
                                            <select class="form-control" name="penalty_type" id="penalty_type">
                                            <option value="">Select Status</option>
                                                <option {{ $accused->penalty_type == '0' ? 'selected' : '' }} value="0">Fine (Monetary Penalty)</option>
                                                <option {{ $accused->penalty_type == '1' ? 'selected' : '' }} value="1">Imprisonment (Jail Time)</option>
                                                <option {{ $accused->penalty_type == '2' ? 'selected' : '' }} value="2">Probation (Conditional release under supervision)</option>
                                                <option {{ $accused->penalty_type == '3' ? 'selected' : '' }} value="3">Community Service</option>
                                                <option {{ $accused->penalty_type == '4' ? 'selected' : '' }} value="4">Compensation (Payment to the victim)</option>
                                                <option {{ $accused->penalty_type == '5' ? 'selected' : '' }} value="5">Restitution (Repayment for damages or loss)</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('penalty_type') }}</small>
                                        </div>  
                                        
                                      



<div id="fine-fields" style="display: none;">
<div class="form-column"> 
    <label for="fine_amount">Fine Amount<span style="color:red;">*</span></label>
<input type="text" name="fine_amount" id="fine_amount" class="form-control" value="{{ old('fine_amount', $accused->fine_amount) }}">
<small class="text-danger">{{ $errors->first('fine_amount') }}</small>
</div> 

</div>

<div id="imprisonment-fields" style="display: none;">

<div class="form-column">
<label for="imprisonment_duration">Imprisonment Duration<span style="color:red;">*</span></label>
<input type="text" name="imprisonment_duration" id="imprisonment_duration" class="form-control" value="{{ old('imprisonment_duration', $accused->imprisonment_duration) }}">
<small class="text-danger">{{ $errors->first('imprisonment_duration') }}</small>
</div>
</div>

<div id="probation-fields" style="display: none;">
<div class="form-column">
<label for="probation_period">Probation Period<span style="color:red;">*</span></label>
<input type="text" name="probation_period" id="probation_period" class="form-control" value="{{ old('probation_period', $accused->probation_period) }}">
<small class="text-danger">{{ $errors->first('probation_period') }}</small>
</div>

</div>

<div id="community-fields" style="display: none;">
<div class="form-column"> 
    <label for="community_service_period">Community Service Period<span style="color:red;">*</span></label>
<input type="text" name="community_service_period" id="community_service_period" class="form-control" value="{{ old('community_service_period', $accused->community_service_period) }}">
<small class="text-danger">{{ $errors->first('community_service_period') }}</small>
</div> 

</div>
<div id="compensation-fields" style="display: none;">
                                   

                                   <div class="form-column">
                                   <label for="compensation_victim">Victim of Compensation</label>
                                   <input type="text" name="compensation_victim" id="compensation_victim" class="form-control" value="{{ old('compensation_victim', $accused->compensation_victim) }}">
                                   <small class="text-danger">{{ $errors->first('compensation_victim') }}</small>
                                   </div>
                                   
                                   <div class="form-column">
                                   <label for="compensation_amount">Compensation Amount</label>
                                   <input type="text" name="compensation_amount" id="compensation_amount" class="form-control" value="{{ old('compensation_amount', $accused->compensation_amount) }}">
                                   <small class="text-danger">{{ $errors->first('compensation_amount') }}</small>
                                   </div>
                                   </div>
<div id="restitution-fields" style="display: none;">
<div class="form-column">
<label for="restitution_amount">Restitution Amount<span style="color:red;">*</span></label>
<input type="text" name="restitution_amount" id="restitution_amount" class="form-control" value="{{ old('restitution_amount', $accused->restitution_amount) }}">
<small class="text-danger">{{ $errors->first('restitution_amount') }}</small>
</div>

</div>




                                    </div>
                                   
                                   
                                   



                                    <div class="form-row">
                                    <div class="form-column">
                                    </div>
                                    
                                        </div>
                                    <div class="form-row">
                                    <div class="form-column">
                                                <label for="attachments">Attachments</label>
                                                <input 
                                                    type="file" 
                                                    name="attachments[]" 
                                                    id="attachments" 
                                                    class="form-control" 
                                                    multiple
                                                >
                                                <small class="text-muted">
                                                    You can upload multiple files. Supported formats: PDF, Word, Images.
                                                </small>
                                                <small class="text-danger">{{ $errors->first('attachments') }}</small>
                                                @if (!empty($accused->judgement_attachments))
                                                <div class="mt-2">
                                                    <p>Current Attachments:</p>
                                                    <ul>
                                                        @foreach (json_decode($accused->judgement_attachments, true) as $attachment)
                                                        <li>
                                                            <a href="{{ url('public/' .$attachment['file_path']) }}" target="_blank">
                                                                {{ $attachment['original_name'] }}
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                @endif
                                            </div>
                                        <div class="form-column">
                                            <label for="status">Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="">Select Status</option>
                                                <option {{ $accused->status == '0' ? 'selected' : '' }} value="0">Clean Cheat</option>
                                                <option {{ $accused->status == '1' ? 'selected' : '' }} value="1">Suffering</option>
                                                <option {{ $accused->status == '2' ? 'selected' : '' }} value="2">Contactless</option>
                                                <option {{ $accused->status == '3' ? 'selected' : '' }} value="3">Criminal</option>
                                            </select>
                                            <small class="text-danger">{{ $errors->first('status') }}</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer Buttons -->
                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" type="submit">Update</button>
                                    <a href="{{ url('supreme/judgement/list') }}" class="btn btn-secondary">Cancel</a>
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
    // Handle dynamic field display based on status selection
    document.getElementById('penalty_type').addEventListener('change', function () {
        const penaltyValue = this.value;

        const allFields = ['fine-fields', 'imprisonment-fields', 'probation-fields', 'community-fields', 'compensation-fields', 'restitution-fields'];
        allFields.forEach(id => document.getElementById(id).style.display = 'none');

        if (penaltyValue === '0') {
            document.getElementById('fine-fields').style.display = 'block';
        } else if (penaltyValue === '1') {
            document.getElementById('imprisonment-fields').style.display = 'block';
        } else if (penaltyValue === '2') {
            document.getElementById('probation-fields').style.display = 'block';
        } else if (penaltyValue === '3') {
            document.getElementById('community-fields').style.display = 'block';
        } else if (penaltyValue === '4') {
            document.getElementById('compensation-fields').style.display = 'block';
        } else if (penaltyValue === '5') {
            document.getElementById('restitution-fields').style.display = 'block';
        } 
    });

    // Trigger change event on page load to set initial state
    document.getElementById('penalty_type').dispatchEvent(new Event('change'));
</script>

@endsection