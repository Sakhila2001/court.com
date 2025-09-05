@extends('supreme.layouts.app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="height: calc(100vh - 100px); margin-top: -50px;">
        <div class="card">
            <div class="card-header">
                <h4>Search</h4>
                <div class="card-header-form">
                    <form method="GET" action="{{ route('user.dashboard') }}">
                        <div class="input-group">
                            <input type="text" name="citizenship_number" class="form-control" placeholder="Search by Citizenship Number" size="100" style="height:45px;"  required>
                            <div class="input-group-btn">
                                <button class="btn btn-primary" style="height: 45px;"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div style="padding:0 40px;">
                @if(isset($no_records))
                    <div class="alert alert-warning" role="alert">
                        {{ $no_records }}
                    </div>
                @endif

                @if(!empty($accusedList) && $accusedList->isNotEmpty())
                <div class="alert alert-danger text-center" role="alert">
                        <h3>Sorry, you have been deprived of Nepal Government service facility.<br>
                       <small>माफ गर्नुहोस्, तपाई नेपाल सरकारको सेवा सुविधाबाट वञ्चित हुनुभएको छ । </small></h3>
                    
                    </div>
                @endif
                </div>
           
        </div>
    </div>
@endsection
