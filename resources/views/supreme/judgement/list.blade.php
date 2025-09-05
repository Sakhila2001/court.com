@extends('supreme.layouts.app')
@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    @include('_message')

                    <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                <h4>Judgement List</h4>

                                <div class="d-flex align-items-center">
                                    @if (!in_array(auth()->user()->role_id, [4, 5]))
                                        <div class="mr-3">
                                            <select name="bench_id" class="form-control" id="benchFilter">
                                                <option value="">Select Temporary Bench</option>
                                                @foreach ($temporaryBenches as $bench)
                                                    <option value="{{ $bench->id }}" {{ request('bench_id') == $bench->id ? 'selected' : '' }}>
                                                        {{ $bench->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    @if (!in_array(auth()->user()->role_id, [5]))
                                        <div class="mr-3">
                                            <select name="court_id" class="form-control" id="courtFilter">
                                                <option value="">Select District Court</option>
                                                @foreach ($districtCourts as $court)
                                                    <option value="{{ $court->id }}" {{ request('court_id') == $court->id ? 'selected' : '' }}>
                                                        {{ $court->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <div>
                                        <form method="GET" action="{{ url('supreme/judgement/list') }}" class="d-flex">
                                            <input 
                                                type="text" 
                                                name="citizenship_number" 
                                                value="{{ request('citizenship_number') }}" 
                                                class="form-control" 
                                                placeholder="Search By Citizenship No" 
                                                size="20" 
                                                style="border-radius:50px 0 0 50px;">
                                            <button class="btn btn-primary" style="border-radius:0 50px 50px 0;">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>


                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Profile</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        <th scope="col" style="text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($judgements as $index => $judgement)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <!-- Name -->
                                        <td>{{ trim(($judgement->name ?? '') . ' ' . ($judgement->mname ?? '') . ' ' . ($judgement->lname ?? '')) }}</td>

                                        <!-- Profile Picture -->
                                        <td>
                                            @if (!empty($judgement->profile_pic) && file_exists(storage_path('app/public/' . $judgement->profile_pic)))
                                            <img src="{{ asset('storage/app/public/' . $judgement->profile_pic) }}"
                                                alt="Profile Picture"
                                                style="height: 50px; width:50px; border-radius:50%; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">

                                            @endif
                                        </td>


                                     <!-- Status -->
                                        <td>
                                            @if (is_null($judgement->status) || $judgement->status === '')
                                                <div class="badge badge-light badge-shadow" style="background-color: #f8f9fa; color: #6c757d;">No Status Given</div>
                                            @elseif ($judgement->status == 0)
                                                <div class="badge badge-secondary badge-shadow" style="background-color: #6c757d; color: white;">Clean Cheat</div>
                                            @elseif ($judgement->status == 1)
                                                <div class="badge badge-warning badge-shadow" style="background-color: #ffc107; color: black;">Suffering</div>
                                            @elseif ($judgement->status == 2)
                                                <div class="badge badge-success badge-shadow" style="background-color: #28a745; color: white;">Contactless</div>
                                            @elseif ($judgement->status == 3)
                                                <div class="badge badge-danger badge-shadow" style="background-color: #dc3545; color: white;">Criminal</div>
                                            @endif
                                        </td>


                                        <!-- Created At -->
                                        <td>{{ $judgement->created_at ? $judgement->created_at->format('Y-m-d H:i:s') : 'N/A' }}
                                        </td>
                                        <td style="text-align:center;">
                                            @if($PermissionEdit)
                                            <a href="{{ url('supreme/judgement/edit', $judgement->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            @endif

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Pagination Links -->
                            <nav aria-label="User pagination">
                                <ul class="pagination justify-content-end"> <!-- Changed to justify-content-end -->
                                    @if ($judgements->onFirstPage())
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                                    </li>
                                    @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $judgements->previousPageUrl() }}">Previous</a>
                                    </li>
                                    @endif

                                    @foreach ($judgements->getUrlRange(1, $judgements->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $judgements->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }} <span
                                                class="sr-only">(current)</span></a>
                                    </li>
                                    @endforeach

                                    @if ($judgements->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $judgements->nextPageUrl() }}">Next</a>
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

<script>
   document.getElementById('courtFilter').addEventListener('change', function () {
    const courtId = this.value;
    const url = new URL(window.location.href);

    if (courtId) {
        url.searchParams.set('court_id', courtId); // Add or update 'court_id'
    } else {
        url.searchParams.delete('court_id'); // Remove 'court_id' if empty
    }

    url.searchParams.delete('page'); // Reset the 'page' parameter
    window.location.href = url.toString(); // Reload with updated URL
});


</script>

<script>
   document.getElementById('benchFilter').addEventListener('change', function () {
    const benchId = this.value;
    const url = new URL(window.location.href);

    if (benchId) {
        url.searchParams.set('bench_id', benchId); // Add or update 'bench_id'
    } else {
        url.searchParams.delete('bench_id'); // Remove 'bench_id' if empty
    }

    url.searchParams.delete('page'); // Reset the 'page' parameter
    window.location.href = url.toString(); // Reload with updated URL
});
</script>
@endsection