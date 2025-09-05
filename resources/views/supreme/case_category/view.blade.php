@extends('supreme.layouts.app')

@section('content')

<style>
    /* Custom styling for the card and page layout */
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
        overflow: hidden;
    }

    .card-header {
        background-color: #007bff;
        color: #fff;
        font-size: 1.5rem;
        font-weight: 600;
        border-bottom: 2px solid #007bff;
        text-align: center;
    }

    .card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group p {
        color: #555;
    }

    .card-footer {
        background-color: #f7f7f7;
        text-align: right;
        padding: 15px;
    }

    .btn {
        /* padding: 10px 20px; */
        /* font-size: 1.1rem; */
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .card {
            margin: 20px 10px;
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

       

       
    }
</style>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Case Category Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                            <label for="name" class="font-weight-bold">Name</label>
                            <p>{{ $caseCategory->name }}</p>
                            </div>
                            <div class="form-group">
                            <label class="font-weight-bold">Status</label>
                            <p>{{ $caseCategory->status == 0 ? 'Active' : 'Inactive' }}</p>
                            </div>
                            <div class="form-group">
                            <label for="created_at" class="font-weight-bold">Created At</label>
                            <p>{{ $caseCategory->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="form-group">
                            <label for="updated_at" class="font-weight-bold">Last Updated</label>
                            <p>{{ $caseCategory->updated_at->format('d M Y, h:i A') }}</p>
                            </div>
                            
                        </div>
                        <div class="card-footer">
                            <a href="{{ url('supreme/case_category/list') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
