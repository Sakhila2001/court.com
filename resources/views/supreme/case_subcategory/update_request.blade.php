@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Update Request Case Category</h4>
                        </div>
                        <form action="{{ route('case_subcategory.update_request_submit', $caseSubCategory->id) }}" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                            
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="update_title">Title</label>
                                   <input type="text" name="update_title" id="update_title" class="form-control" value="{{ old('update_title') }}">
                                    <small class="text-danger">{{ $errors->first('update_title') }}</small>
                                </div>

                                <!-- Update Request Details -->
                                <div class="form-group">
                                    <label for="details">Update Request Details</label>
                                    <textarea name="details" id="details" class="form-control" cols="30" rows="20" required>{{ old('details') }}</textarea>
                                    <small class="text-danger">{{ $errors->first('details') }}</small>
                                </div>

                                <!-- File Input for Attachments -->
                                <div class="form-group">
                                    <label for="attachments">Attachments</label>
                                    <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
                                    <small class="text-muted">You can upload multiple files. Supported formats: PDF, Word, Images.</small>
                                    <small class="text-danger">{{ $errors->first('attachments') }}</small>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <a href="{{ url('supreme/case_subcategory/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
