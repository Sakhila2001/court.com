@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit User </h4>
                        </div>
                        <form action="" method="post">
                            {{csrf_field()}}
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" value="{{$getRecord->name}}" required
                                        class="form-control">
                                        <small class="text-danger">{{ $errors->first('name') }}</small>

                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="{{$getRecord->email}}" required
                                        class="form-control">
                                        <small class="text-danger">{{ $errors->first('email') }}</small>

                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control">
                                    <small class="text-muted">Leave blank if you don't want to change the password.</small>

                                </div>
                                <div class="form-group">
                <label>Role</label>
                            <select class="form-control" name="role_id" required>
                                <option value="">Select</option>
                                @foreach ($getRole as $value)
                                    <option {{ $getRecord->role_id == $value->id ? 'selected' : '' }} 
                                        value="{{ $value->id }}">
                                        {{ $value->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>



                                <div class="card-footer">
                                    <button class="btn btn-primary" type="submit"
                                        style="margin-left:-25px;">Update</button>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
    </section>
</div>

@endsection