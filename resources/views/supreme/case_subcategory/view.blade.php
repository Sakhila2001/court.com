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
                            <h4>Case Sub Category Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Sub Category Name:</label>
                                <p>{{ $record->name }}</p>
                            </div>
                            <div class="form-group">
                                <label>Category:</label>
                                <p>{{ $record->caseCategory->name ?? 'N/A' }}</p>
                            </div>
                            <div class="form-group">
                                <label>Status:</label>
                                <p>{{ $record->status == '0' ? 'Active' : 'Inactive' }}</p>
                            </div>
                            <div class="form-group">
                                <label>Created At:</label>
                                <p>{{ $record->created_at->format('d-m-Y H:i:s') }}</p>
                            </div>
                            <div class="form-group">
                                <label>Updated At:</label>
                                <p>{{ $record->updated_at->format('d-m-Y H:i:s') }}</p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ url('supreme/case_subcategory/list') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
