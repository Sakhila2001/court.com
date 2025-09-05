@extends('supreme.layouts.app')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add District Judge</h4>
                        </div>
                        <form action="{{ route('district_judge.insert') }}" method="post">
                        {{ csrf_field() }}
                            <div class="card-body">
                                <!-- Select District Judge -->
                                <div class="form-group">
                                    <label for="name">District Judge Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('name') }}</small>
                                </div>

                                <!-- Select Judges Team -->
                                <div class="form-group">
                                    <label for="judge_id">Judges Team<span style="color:red;">*</span></label>
                                    <select name="judge_id[]" id="judge_id" class="form-control select2" multiple="multiple" required>
                                        <!-- Judges will be loaded here dynamically -->
                                    </select>
                                    <small class="text-danger">{{ $errors->first('judge_id') }}</small>
                                </div>

                                <!-- Select Court -->
                                <div class="form-group">
                                    <label for="district_court_id">Select District Court<span style="color:red;">*</span></label>
                                    <select name="district_court_id" id="district_court_id" class="form-control" required>
                                        <option value="">Select a Court</option>
                                        @foreach ($courts as $court)
                                            <option value="{{ $court->id }}">{{ $court->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('district_court_id') }}</small>
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="0">Active</option>
                                        <option value="1">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <a href="{{ url('supreme/district_judge/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#district_court_id').change(function() {
            var districtCourtId = $(this).val();

            // Clear the judges select field
            $('#judge_id').empty();

            if (districtCourtId) {
                // Make AJAX request to fetch judges based on selected district court
                $.ajax({
                    url: "{{ route('district_judge.getJudgesByCourt') }}",
                    method: 'GET',
                    data: { district_court_id: districtCourtId },
                    success: function(data) {
                        if (data.success) {
                            // Append judges to the select field
                            data.judges.forEach(function(judge) {
                                $('#judge_id').append(new Option(judge.name, judge.id));
                            });
                        }
                    }
                });
            }
        });
    });
</script>
@endpush

@endsection
