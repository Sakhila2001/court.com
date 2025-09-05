@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    @include('_message')

                
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>District Court List</h4>
                            
                                @if ($PermissionAdd)
                                <a class="btn btn-primary btn-sm" href="{{ url('supreme/district_court/add') }}"
                                style="padding: 5px 25px;">Add</a>                          
                                  @endif
                        </div>

                    <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Is Under</th>
                                        <th scope="col">Date</th>
                                        <!-- <th scope="col">Created By</th> -->
                                        @if ($PermissionEdit || $PermissionDelete)
                                            <th scope="col">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($getRecord->count() > 0)
                                        @foreach($getRecord as $key => $record)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $record->name }}</td>
                                                <td>{{ $record->email }}</td>
                                                <td>
                                                    @if($record->parent)
                                                        {{ $record->parent->name }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>{{ $record->created_at->format('d M, Y') }}</td>
                                                <!-- <td>
                            @if ($record->creator)
                                {{ $record->creator->name }}
                            @else
                                N/A
                            @endif
                        </td> -->
                                                @if ($PermissionEdit || $PermissionDelete)
                                                <td align="center">
                                                    @if ($PermissionEdit)
                                                    <a href="{{ url('supreme/district_court/edit/' . $record->id) }}"
                                                    class="btn btn-primary">Edit</a>                                                   
                                                     @endif
                                                    @if ($PermissionDelete)    
                                                    <a href="javascript:void(0);"  class="btn btn-danger delete-record" data-url="{{ url('supreme/district_court/delete/' . $record->id) }}">Delete</a>

                                                        @endif
                                                </td>
                                            @endif
                                           
                                            

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" align="center">No records found</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                             <!-- Pagination Section -->
                             <nav aria-label="User pagination">
                                <ul class="pagination justify-content-end"> <!-- Changed to justify-content-end -->
                                    @if ($getRecord->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $getRecord->previousPageUrl() }}">Previous</a>
                                        </li>
                                    @endif

                                    @foreach ($getRecord->getUrlRange(1, $getRecord->lastPage()) as $page => $url)
                                        <li class="page-item {{ $page == $getRecord->currentPage() ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }} <span
                                                    class="sr-only">(current)</span></a>
                                        </li>
                                    @endforeach

                                    @if ($getRecord->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $getRecord->nextPageUrl() }}">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>



                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Attach click event listener to delete buttons
        document.querySelectorAll('.delete-record').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent default behavior of the link

                const deleteUrl = this.getAttribute('data-url'); // Get the delete URL from the button

                // Show SweetAlert confirmation dialog with custom buttons
                Swal.fire({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this record!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: '<div class="swal-button__confirm">Yes, Delete it.</div>',
                    cancelButtonText: '<div class="swal-button__cancel">Cancel</div>',
                    customClass: {
                        confirmButton: 'swal-button swal-button--confirm swal-button--danger',
                        cancelButton: 'swal-button swal-button--cancel',
                    },
                    buttonsStyling: false, // Disable default SweetAlert2 button styling
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, proceed with the deletion
                        window.location.href = deleteUrl;
                    }
                });
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('recordDeleted'))
            Swal.fire({
                title: "Deleted!",
                text: "{{ session('recordDeleted') }}",
                icon: "success",
                confirmButtonText: "OK",
                customClass: {
                    confirmButton: 'swal-button swal-buttonconfirm'
                },
                buttonsStyling: false,
            });
        @endif
    });
</script>


@endsection