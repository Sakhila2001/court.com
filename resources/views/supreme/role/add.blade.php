@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-10">
          <div class="card">
            <div class="card-header">
              <h4>Add New Role </h4>
            </div>
            <form action="" method="post">
              {{csrf_field()}}
              <div class="card-body">
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" name="name" required class="form-control">
                </div>
                <div class="form-group">
                  <label><b>Permission</b></label>

                  @foreach($getPermission as $value)
            <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-3">
              {{ $value['name'] }}
            </div>
            <div class="col-md-9">
              <div class="row">
              @foreach($value['group'] as $group)
          <div class="col-md-3">
          <label><input type="checkbox" value="{{$group['id']}}" name="permission_id[]">
          {{ $group['name'] }}</label>
          </div>
        @endforeach
              </div>
            </div>
            </div>
            <hr>
          @endforeach
                </div>

                <div class="card-footer">
                  <button class="btn btn-primary" type="submit" style="margin-left:-25px;">Submit</button>
                </div>
              </div>
            </form>

          </div>

        </div>
      </div>
  </section>
</div>

@endsection