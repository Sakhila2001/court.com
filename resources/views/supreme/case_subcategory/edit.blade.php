@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit Case Sub Category</h4>
                        </div>
                        <form action="" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Sub Category Name</label>
                                    <input type="text" id="name" name="name" value="{{ $getRecord->name }}" required
                                        class="form-control">
                                    <small class="text-danger">{{ $errors->first('name') }}</small>
                                </div>
                                <div class="form-column">
                                    <label for="case_category_id">Category<span style="color:red;">*</span></label>
                                    <select class="form-control select2" name="case_category_id" id="case_category_id"
                                        required>
                                        <option value="">Select Category</option>
                                        @foreach($categorys as $category)
                                            <option value="{{ $category->id }}" {{ old('case_category_id', $getRecord->case_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger">{{ $errors->first('case_category_id') }}</small>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status" required>
                                        <option {{ old('status', $getRecord->status) === '0' ? 'selected' : '' }} value="0">Active
                                        </option>
                                        <option {{ old('status', $getRecord->status) === '1' ? 'selected' : '' }} value="1">Inactive
                                        </option>
                                    </select>
                                    <small class="text-danger">{{ $errors->first('status') }}</small>
                                </div>
                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" type="submit">Update</button>
                                    <a href="{{ url('supreme/case_subcategory/list') }}"
                                        class="btn btn-secondary">Cancel</a>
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