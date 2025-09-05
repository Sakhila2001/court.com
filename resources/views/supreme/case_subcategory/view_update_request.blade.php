@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Update Requests</h4>
                        </div>
                        <div class="card-body">
                            
                            <!-- Flash Message -->
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- Display Latest Request (if available) -->
                            <div class="form-group">
                                <label for="latest_update_title">Latest Update Request</label>
                                @if($latestUpdateRequest)
                               <br> <label>Title</label>
                                    <input type="text" id="latest_update_title" class="form-control" value="{{ $latestUpdateRequest->update_title }}" readonly>
                                    <label>Details</label>
                                    <textarea class="form-control" id="details" cols="30" rows="40" readonly>{{ $latestUpdateRequest->update_request_details }}</textarea>

                                    <p>Attachments:</p>
                                   
                                    @if($latestUpdateRequest->attachments && count($latestUpdateRequest->attachments) > 0)
                                        <ul>
                                            @foreach($latestUpdateRequest->attachments as $attachment)
                                                <li>
                                                    <a href="{{ url('storage/app/public/' . $attachment) }}" target="_blank">{{ basename($attachment) }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>No attachments available.</p>
                                    @endif

                                    <!-- Status: Editable by role_id 1 and 2 -->
                                    <div class="form-group">
    <label for="update_request_status">Request Status</label>
    <p>
        @if ($latestUpdateRequest->update_request_status == 0)
            <span class="badge badge-warning">Pending</span>
        @elseif ($latestUpdateRequest->update_request_status == 1)
            <span class="badge badge-success">Approved</span>
        @else
            <span class="badge badge-danger">Rejected</span>
        @endif
    </p>

    <!-- Display status change options if user is role_id 1 or 2 -->
    @if (in_array(auth()->user()->role_id, [1, 2]))
        <form action="{{ route('case_subcategory.update_request_status', $latestUpdateRequest->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="update_request_status">Change Request Status</label>
                <select name="update_request_status" class="form-control">
                    <option value="0" {{ $latestUpdateRequest->update_request_status == 0 ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ $latestUpdateRequest->update_request_status == 1 ? 'selected' : '' }}>Approved</option>
                    <option value="2" {{ $latestUpdateRequest->update_request_status == 2 ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Status</button>
        </form>
    @endif
</div>



                                @else
                                    <p>No latest update request found.</p>
                                @endif
                            </div>

                            <hr>
                            
                            <!-- Display All Previous Requests -->
                            <h5>Previous Update Requests</h5>
                            @if($updateRequests->count() > 1)
                                <ul>
                                    @foreach($updateRequests as $request)
                                        @if($request->id !== $latestUpdateRequest->id)
                                            <li>
                                                <a href="{{ route('case_subcategory.view_single_update_request', $request->id) }}">
                                                    {{ $request->update_title }} ({{ $request->created_at->format('Y-m-d') }})
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p>No previous update requests found.</p>
                            @endif
                            @if (!in_array(auth()->user()->role_id, [1, 2]))
                         <a href="{{ url('supreme/case_subcategory/view', $latestUpdateRequest->case_subcategory_id) }}" class="btn btn-secondary" style="margin-left:1050px" >Go to View</a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
