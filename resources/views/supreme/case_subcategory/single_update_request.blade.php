@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Update Request Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="update_title">Title</label>
                                <input type="text" id="update_title" class="form-control" value="{{ $updateRequest->update_title }}" readonly>
                            </div>

                            <div class="form-group">
                                <label for="details">Details</label>
                                <textarea id="details" class="form-control" cols="30" rows="10" readonly>{{ $updateRequest->update_request_details }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="attachments">Attachments</label>
                                @if($updateRequest->attachments && count($updateRequest->attachments) > 0)
                                    <ul>
                                        @foreach($updateRequest->attachments as $attachment)
                                            <li>
                                                <a href="{{ url('storage/app/public/' . $attachment) }}" target="_blank">{{ basename($attachment) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No attachments available.</p>
                                @endif
                            </div>

                            <!-- Status Update Section -->
                            <div class="form-group">
                               

                                <!-- Display status change options if user has role ID 1 or 2 -->
                                @if(in_array(auth()->user()->role_id, [1, 2]))
                                    <form action="{{ route('case_subcategory.update_status', $updateRequest->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group">
                                            <label for="update_request_status">Change Request Status</label>
                                            <select name="update_request_status" class="form-control">
                                                <option value="0" {{ $updateRequest->update_request_status == 0 ? 'selected' : '' }}>Pending</option>
                                                <option value="1" {{ $updateRequest->update_request_status == 1 ? 'selected' : '' }}>Approved</option>
                                                <option value="2" {{ $updateRequest->update_request_status == 2 ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary" style="margin-right:900px;">Update Status</button>  <a href="{{ url('supreme/case_subcategory/edit', $updateRequest->case_subcategory_id) }}" class="btn btn-secondary">Go to Edit Form</a>
                                    </form>
                                @else
                                    <p>
                                        @if($updateRequest->update_request_status == 0)
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($updateRequest->update_request_status == 1)
                                            <span class="badge badge-success">Approved</span>
                                        @else
                                            <span class="badge badge-danger">Rejected</span>
                                        @endif
                                    </p>
                                @endif
                            </div>
                            @if (!in_array(auth()->user()->role_id, [1, 2]))
                                    <a href="{{ route('case_subcategory.view_update_request', $updateRequest->case_subcategory_id) }}" class="btn btn-secondary">Back to Requests</a>
                                @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
