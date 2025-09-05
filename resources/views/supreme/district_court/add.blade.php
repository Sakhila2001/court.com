@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add New District Court</h4>
                        </div>
                        <form action="" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('name') }}</small>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('email') }}</small>
                                </div>
                                <!-- <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" id="password" name="password" value="{{ old('password') }}"
                                        required class="form-control">
                                    <small class="text-danger">{{ $errors->first('password') }}</small>
                                </div> -->

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-lock"></i>
                                            </div>
                                        </div>
                                        <input type="password" id="password" name="password"
                                            value="{{ old('password') }}" required class="form-control pwstrength"
                                            data-indicator="pwindicator">
                                        <small class="text-danger">{{ $errors->first('password') }}</small>
                                    </div>
                                    <div id="pwindicator" class="pwindicator">
                                        <div class="bar"></div>
                                        <div class="label"></div>
                                    </div>
                                </div>

                                <div class="form-group" id="highCourtGroup">
                                    <label for="high_court_id">High Court</label>
                                    <select id="high_court_id" name="high_court_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($highCourts as $highCourt)
                                            <option value="{{ $highCourt->id }}" {{ old('high_court_id') == $highCourt->id ? 'selected' : '' }}>
                                                {{ $highCourt->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group" id="temporaryBenchGroup">
                                    <label for="temporary_bench_id">Temporary Bench</label>
                                    <select id="temporary_bench_id" name="temporary_bench_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($temporaryBenches as $temporaryBench)
                                            <option value="{{ $temporaryBench->id }}" {{ old('temporary_bench_id') == $temporaryBench->id ? 'selected' : '' }}>
                                                {{ $temporaryBench->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('parent_id') }}</small>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <a href="{{ url('supreme/district_court/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const highCourtSelect = document.getElementById('high_court_id');
        const temporaryBenchSelect = document.getElementById('temporary_bench_id');
        const highCourtGroup = document.getElementById('highCourtGroup');
        const temporaryBenchGroup = document.getElementById('temporaryBenchGroup');

        highCourtSelect.addEventListener('change', function () {
            if (this.value) {
                temporaryBenchGroup.style.display = 'none';
                temporaryBenchSelect.value = ''; // Clear Temporary Bench selection
            } else {
                temporaryBenchGroup.style.display = 'block';
            }
        });

        temporaryBenchSelect.addEventListener('change', function () {
            if (this.value) {
                highCourtGroup.style.display = 'none';
                highCourtSelect.value = ''; // Clear High Court selection
            } else {
                highCourtGroup.style.display = 'block';
            }
        });
    });

</script>

@endsection