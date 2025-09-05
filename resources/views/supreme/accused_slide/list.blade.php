@extends('supreme.layouts.app')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    @include('_message')

                    <div class="card">

                        <div class="card-body">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                <h4>Accused Slide List</h4>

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
                                        <form method="GET" action="{{ url('supreme/accused_slide/list') }}" class="d-flex">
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
                            <!-- Search by Citizenship Number -->
   
               

                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Name</th>
                                            <th>Image</th>

                                            <th>Date</th>
                                            <th scope="col">Created By</th> <!-- New Column for Created By -->
                                            @if ($PermissionEdit)
                                                <th scope="col" style="text-align:center;">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($accusedSlide as $key => $accusedSlideItem)
                                            <tr>
                                                <!-- Serial Number -->
                                                <td>{{ $loop->iteration }}</td>

                                                <!-- Name -->
                                                <td>{{ trim(($accusedSlideItem->name ?? '') . ' ' . ($accusedSlideItem->mname ?? '') . ' ' . ($accusedSlideItem->lname ?? '')) }}</td>

                                                <!-- Profile Picture -->
                                                <td>
                                                    @if (!empty($accusedSlideItem->profile_pic) && file_exists(storage_path('app/public/' . $accusedSlideItem->profile_pic)))
                                                        <img src="{{ asset('storage/app/public/' . $accusedSlideItem->profile_pic) }}"
                                                            alt="Profile Picture"
                                                            style="height: 50px; width:50px; border-radius:50%; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">

                                                    @endif
                                                </td>
                                                </td>

                                                <!-- Status -->


                                                <!-- Created At -->
                                                <td>{{ $accusedSlideItem->created_at ? $accusedSlideItem->created_at->format('Y-m-d H:i:s') : 'N/A' }}
                                                </td>

                                                <td>
                                                    @if ($accusedSlideItem->createdBy)
                                                        {{ $accusedSlideItem->createdBy->name }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>

                                                <!-- Action Buttons -->
                                                <td style="text-align:center;">
                                            @if($PermissionEdit)
                                            <a href="{{ url('supreme/accused_slide/edit', $accusedSlideItem->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            @endif

                                        </td>
                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                                <!-- Pagination Section -->
                                <nav aria-label="User pagination">
                                    <ul class="pagination justify-content-end"> <!-- Changed to justify-content-end -->
                                        @if ($accusedSlide->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $accusedSlide->previousPageUrl() }}">Previous</a>
                                            </li>
                                        @endif

                                        @foreach ($accusedSlide->getUrlRange(1, $accusedSlide->lastPage()) as $page => $url)
                                            <li class="page-item {{ $page == $accusedSlide->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $url }}">{{ $page }} <span
                                                        class="sr-only">(current)</span></a>
                                            </li>
                                        @endforeach

                                        @if ($accusedSlide->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $accusedSlide->nextPageUrl() }}">Next</a>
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