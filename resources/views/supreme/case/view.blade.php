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
                            <h4 >Case Record Details</h4>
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
                                        <td>{{$getRecord->name}}</td>
                                        <td></td>
                                        <td><b>Case Number:</b></td>
                                        <td>{{ $getRecord->case_number }}</td>
                                        
                                    </tr>
                                    <tr>
                                    <td><b>Filling Date(A.D):</b></td>
                                        <td>{{ $getRecord->filling_date }}
                                        </td>
                                        <td></td>
                                        <td><b>Plaintiff Name:</b></td>
                                        <td>{{$getRecord->plaintiff_name}}
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                    <td><b>Defendant Name:</b></td>
                                        <td>
                                          
                                        </td>
                                        <td></td>
                                        <td><b>Courtroom Number:</b></td>
                                        <td>{{$getRecord->courtroom_number	}}</td>
                                        
                                       
                                        
                                    </tr>

                                    <tr>
                                        <td><b>Case Summary:</b></td>
                                        <td>{{ $getRecord->case_summary }}</td>
                                        <td></td>
                                        <td><b>Witnesses:</b></td>
                                        <td>{{$getRecord->witnesses}}
                                        </td>
                                        
                                    </tr>
                                 
                                    <tr>
                                        <td><b>Case Priority:</b></td>
                                        <td>
                                            @switch($getRecord->case_priority)
                                                @case(0) High @break
                                                @case(1) Middle @break
                                                @case(2) Low @break
                                                @default Unknown
                                            @endswitch
                                        </td>
                                        <td></td>
                                        <td><b>Incident Address:</b></td>
                                        <td>{{ $getRecord->address }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Case Category:</b></td>
                                        <td> <select id="case_category_id" name="case_category_id" class="form-control select-disabled" disabled>
                                                <option value="">Select</option>
                                                @foreach ($categorys as $category)
                                                    <option value="{{ $category->id }}" 
                                                            {{ old('case_category_id', $getRecord->case_category_id) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select></td>
                                        <td></td>
                                        <td><b>Case Sub Category:</b></td>
                                        <td>
                                            <select id="case_sub_category_id" name="case_sub_category_id" class="form-control select-disabled" disabled>
                                                <option value="">Select</option>
                                                @foreach ($subcategorys as $subcategory)
                                                    <option value="{{ $subcategory->id }}" 
                                                            {{ old('case_sub_category_id', $getRecord->case_sub_category_id) == $subcategory->id ? 'selected' : '' }}>
                                                        {{ $subcategory->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                           
                                        </td>
                                        
                                    </tr>
                                    
                                    <tr>
                                        <td><b>Hearing Date:</b></td>
                                        <td>{{ $getRecord->hearing_date }}</td>
                                        <td></td>
                                        <td><b>File:</b></td>
                                        <td> @if ($getRecord->file_name)
                                                <p><a href="{{ url('public/uploads/' . $getRecord->file_name) }}" target="_blank">{{ $getRecord->file_original_name }}</a></p>
                                            @endif
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td><b>Created at:</b></td>
                                        <td>{{ $getRecord->created_at }}</td>
                                        <td></td>
                                        <td><b>Status</b></td>
                                        <td>
                                            @switch($getRecord->status)
                                                @case(0) Pending @break
                                                @case(1) Under Trial @break
                                                @case(2) Contactless @break
                                                @case(3) Criminal @break
                                                @default Unknown
                                            @endswitch
                                        </td>
                                        
                                    </tr>
                                   
@if($getRecord->status == 2) <!-- Retired -->
<tr>
    <td><b>Dismissed Date:</b></td>
    <td>{{ $getRecord->dismissed_date ?? 'N/A' }}</td>
    <td></td>
    <td><b>Dismissed Reason:</b></td>
    <td>{{ $getRecord->dismissed_reason ?? 'N/A' }}</td>
</tr>
@endif

@if($getRecord->status == 3) <!-- Transferred -->
<tr>
    <td><b>Date of Conclusion:</b></td>
    <td>{{ $getRecord->concluded_date ?? 'N/A' }}</td>
    <td></td>
    <td><b>Conclusion Decision:</b></td>
    <td>{{ $getRecord->concluded_decision ?? 'N/A' }}</td>

</tr>
@endif

@if($getRecord->status == 4) <!-- Promoted -->
<tr>
    <td><b>Reopened Date:</b></td>
    <td>{{ $getRecord->reopened_date ?? 'N/A' }}</td>
    <td></td>
    <td><b>Reopened By:</b></td>
    <td>{{ $getRecord->reopened_by ?? 'N/A' }}</td>
    

</tr>
<tr>
    <td><b>Reopened Reason:</b</td>
    <td>{{ $getRecord->reopened_reason ?? 'N/A' }}</td>
    <td></td>
    <td></td>
    <td></td>
    

</tr>
@endif

                                    
                                   
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <a href="{{ url('supreme/case/list') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
