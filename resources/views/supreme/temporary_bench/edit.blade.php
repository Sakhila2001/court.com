@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit Temporary Bench</h4>
                        </div>
                        <form action="" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" id="name" name="name" value="{{$getRecord->name}}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('name') }}</small>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{$getRecord->email}}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('email') }}</small>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control">
                                    <small class="text-muted">Leave blank if you don't want to change the password.</small>

                                </div>
                                <div class="form-group">
                                    <label for="parent_id">Parent</label>
                                    <select id="parent_id" name="parent_id" class="form-control">
                                        <option value="">Select Parent</option>
                                        @foreach ($parents as $parent)
                                            <option value="{{ $parent->id }}" {{$getRecord->parent_id == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('parent_id') }}</small>
                                </div>
                               

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <a href="{{ url('supreme/temporary_bench/list') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection