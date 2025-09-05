@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>District Information</h4>
                        </div>
                        <form action="" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <!-- Province Dropdown -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="province">Province</label>
                                            <select class="form-control select2" name="province" id="province">
                                                <option value="">Select Province</option>
                                                @foreach ($provinces as $province)
                                                    <option value="{{ $province->id }}">{{ $province->province_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- District Dropdown -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="district">District</label>
                                            <select class="form-control select2" name="district" id="district">
                                                <option value="">Select District</option>
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district->name }}">{{ $district->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Municipality Dropdown -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="municipality">Municipality</label>
                                            <select class="form-control select2" name="municipality" id="municipality">
                                                <option value="">Select Municipality</option>
                                                @foreach ($municipalities as $municipality)
                                                    <option value="{{ $municipality->name }}">{{ $municipality->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
