@extends('supreme.layouts.app')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit District Judge</h4>
                        </div>
                        <form action="{{ route('district_judge.update', $getRecord->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <!-- District Judge Name -->
                                <div class="form-group">
                                    <label for="name">District Judge Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $getRecord->name) }}" required class="form-control">
                                    <small class="text-danger">{{ $errors->first('name') }}</small>
                                </div>

                                <!-- Select Judges Team -->
                                <div class="form-group">
                                    <label for="judge_id">Judges Team<span style="color:red;">*</span></label>
                                    <select name="judge_id[]" id="judge_id" class="form-control select2" multiple="multiple" required>
                                        <!-- Initially selected judges based on the existing data -->
                                        @foreach ($judges as $judge)
                                            <option value="{{ $judge->id }}" 
                                                @if (in_array($judge->id, old('judge_id', json_decode($getRecord->judge_id ?? '[]', true)))) selected @endif>
                                                {{ $judge->first_name }} {{ $judge->middle_name ?? '' }} {{ $judge->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('judge_id') }}</small>
                                </div>

                                <!-- Select Court -->
                                <div class="form-group">
                                    <label for="district_court_id">Select District Court<span style="color:red;">*</span></label>
                                    <select name="district_court_id" id="district_court_id" class="form-control" required>
                                        <option value="">Select a Court</option>
                                        @foreach ($courts as $court)
                                            <option value="{{ $court->id }}" 
                                                @if ($court->id == $getRecord->district_court_id) selected @endif>
                                                {{ $court->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('district_court_id') }}</small>
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="0" @if ($getRecord->status == 0) selected @endif>Active</option>
                                        <option value="1" @if ($getRecord->status == 1) selected @endif>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Update</button>
                                <a href="{{ url('supreme/district_judge/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize select2 for judge_id
        $('#judge_id').select2();

        // Function to load judges based on the selected district court
        function loadJudges(districtCourtId) {
            $('#judge_id').empty(); // Clear the previous judge list

            if (districtCourtId) {
                $.ajax({
                    url: "{{ route('district_judge.getJudgesByCourt') }}",
                    method: 'GET',
                    data: { district_court_id: districtCourtId },
                    success: function(data) {
                        if (data.success) {
                            // Append the judges to the select field
                            data.judges.forEach(function(judge) {
                                var option = new Option(judge.name, judge.id);
                                $('#judge_id').append(option);
                            });

                            // Re-select previously selected judges after loading the new options
                            var selectedJudges = @json(json_decode($getRecord->judge_id ?? '[]'));
                            $('#judge_id').val(selectedJudges).trigger('change');
                        }
                    }
                });
            }
        }

        // Trigger initial loading of judges for the preselected district court
        var initialDistrictCourtId = $('#district_court_id').val();
        loadJudges(initialDistrictCourtId);

        // On district court selection change, load the judges for the selected district court
        $('#district_court_id').change(function() {
            var districtCourtId = $(this).val();
            loadJudges(districtCourtId);
        });
    });
</script>
@endpush
