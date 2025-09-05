<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Court</title>


  <link rel="stylesheet" href="{{url('')}}/assets/css/app.min.css">
  <link rel="stylesheet" href="{{url('')}}/assets/bundles/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="{{url('')}}/assets/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
  <link rel="stylesheet" href="{{url('')}}/assets/bundles/select2/dist/css/select2.min.css">
  <link rel="stylesheet" href="{{url('')}}/assets/bundles/jquery-selectric/selectric.css">

  <link rel="stylesheet" href="{{url('')}}/assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
  <link rel="stylesheet" href="{{url('')}}/assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css">
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
  


  <!-- Template CSS -->
  <link rel="stylesheet" href="{{url('')}}/assets/css/style.css">
  <link rel="stylesheet" href="{{url('')}}/assets/css/components.css">

  <!-- Custom style CSS -->
  <link rel="stylesheet" href="{{url('')}}/assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='{{url('')}}/assets/img/logo_n.png' />


  








  @yield('style')
  <style>
    /* #sidebar-wrapper {
    height: 100%;
} */

    /* Specific Styling for Department Dropdown */
    .department-dropdown .dropdown-menu {
      display: block;
      position: absolute;
      background-color: #ffffff;
      padding: 0;
      margin: 0;
      list-style: none;
      z-index: 1000;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border-radius: 4px;
      width: 260px;
      /* Adjust width for readability */
    }

    /* Space out the dropdown items */
    .department-dropdown .dropdown-menu li {
      margin: 3px 0;
    }

    /* Improved line height for readability */
    .department-dropdown .dropdown-menu li a {
      display: block;
      padding: 23px 10px;
      text-decoration: none;
      color: #333;
      white-space: normal;
      /* Allow text wrapping */
      word-wrap: break-word;
      /* Break long words if necessary */
      line-height: 1;
      /* Increased line spacing for better readability */
      font-size: 14px;
      /* Adjust font size for clarity */
    }

    /* Hover effect */
    .department-dropdown .dropdown-menu li a:hover {
      background-color: #f8f8f8;
      color: #000;
    }
    .restricted-content {
    display: block; /* Visible by default */
}

.hidden-div {
    display: none; /* Hidden div, only enabled by specific conditions */
}
 



/* Button styles */
.swal-button {
    display: inline-block;
    margin: 0 5px;
    padding: 13px 16px;
    font-size: 16px;
    font-weight: 400;
    line-height: 1.5;
    text-align: center;
    border-radius: 5px;
    box-sizing: border-box;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

    .swal-buttonconfirm {
        background-color: #28a745 !important;
        color: white !important;
        border-radius: 5px;
        padding: 10px 20px;
        font-size: 16px;
    }



  </style>
</head>

<body>

  @include('supreme.layouts.header')
  @include('supreme.layouts.sidebar')

  @yield('content')

  @include('supreme.layouts.footer')
  <!-- General JS Scripts -->
  <!-- General JS Scripts -->
  <script src="{{url('')}}/assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="{{url('')}}/assets/bundles/cleave-js/dist/cleave.min.js"></script>
  <script src="{{url('')}}/assets/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
  <script src="{{url('')}}/assets/bundles/jquery-pwstrength/jquery.pwstrength.min.js"></script>
  <script src="{{url('')}}/assets/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="{{url('')}}/assets/bundles/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
  <script src="{{url('')}}/assets/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
  <script src="{{url('')}}/assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
  <script src="{{url('')}}/assets/bundles/select2/dist/js/select2.full.min.js"></script>
  <script src="{{url('')}}/assets/bundles/jquery-selectric/jquery.selectric.min.js"></script>
  <script src="{{url('')}}/assets/bundles/apexcharts/apexcharts.min.js"></script>

  <!-- Page Specific JS File -->
  <script src="{{url('')}}/assets/js/page/forms-advanced-forms.js"></script>
  <!-- Template JS File -->
  <script src="{{url('')}}/assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="{{url('')}}/assets/js/custom.js"></script>
  <!-- JS Libraies -->
  <script src="{{url('')}}/assets/bundles/jquery-ui/jquery-ui.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="{{url('')}}/assets/js/page/advance-table.js"></script>
  <script src="{{url('')}}/assets/bundles/jquery-validation/dist/jquery.validate.min.js"></script>
  <script src="{{url('')}}/assets/bundles/jquery-steps/jquery.steps.min.js"></script>
  <script src="{{url('')}}/assets/js/page/index.js"></script>
  <script src="{{url('')}}/assets/bundles/sweetalert/sweetalert.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="{{url('')}}/assets/js/page/sweetalert.js"></script>

  <script src="{{url('')}}/assets/js/page/form-wizard.js"></script>
   <!-- General JS Scripts -->
  
  @yield('script')
</body>

<script>
    $(document).ready(function() {
        // Fetch districts based on province
        $('#province-dropdown').on('change', function() {
            var provinceId = this.value;
            $("#district-dropdown").html('<option value="">Select District</option>');
            $.ajax({
                url: "{{ url('get-districts-by-province') }}",
                type: "POST",
                data: {
                    province_id: provinceId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.districts, function(key, value) {
                        $("#district-dropdown").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });

        // Fetch municipalities based on district
        $('#district-dropdown').on('change', function() {
            var districtId = this.value;
            $("#municipality-dropdown").html('<option value="">Select Municipality</option>');
            $.ajax({
                url: "{{ url('get-municipalities-by-district') }}",
                type: "POST",
                data: {
                    district_id: districtId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.municipalities, function(key, value) {
                        $("#municipality-dropdown").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });

        // Fetch wards based on municipality
        $('#municipality-dropdown').on('change', function() {
            var municipalityId = this.value;
            $("#ward-dropdown").html('<option value="">Select Ward</option>');
            $.ajax({
                url: "{{ url('get-wards-by-municipality') }}",
                type: "POST",
                data: {
                    municipality_id: municipalityId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $.each(result.wards, function(key, value) {
                        $("#ward-dropdown").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                    });
                }
            });
        });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const provinceDropdown = document.getElementById('province-dropdown');
    const districtDropdown = document.getElementById('district-dropdown');
    const municipalityDropdown = document.getElementById('municipality-dropdown');
    const wardDropdown = document.getElementById('ward-dropdown');

    // Get the old values from the backend (use `old()` function)
    const oldProvince = @json(old('accused_permanent_province', $accused->province_id ?? ''));
    const oldDistrict = @json(old('accused_permanent_district', $accused->district_id ?? ''));
    const oldMunicipality = @json(old('accused_permanent_municipality', $accused->municipality_id ?? ''));
    const oldWard = @json(old('accused_permanent_ward', $accused->ward_id ?? ''));

    // Set the old values to the dropdowns if they exist
    if (oldProvince) {
        provinceDropdown.value = oldProvince;
        loadDistricts(oldProvince); // Call the function to load districts based on the province
    } else if ({{ $accused->province_id ?? 'null' }}) {
        provinceDropdown.value = {{ $accused->province_id ?? 'null' }};
        loadDistricts({{ $accused->province_id ?? 'null' }}); // Load districts based on province
    }

    if (oldDistrict) {
        districtDropdown.value = oldDistrict;
        loadMunicipalities(oldDistrict); // Call the function to load municipalities based on the district
    } else if ({{ $accused->district_id ?? 'null' }}) {
        districtDropdown.value = {{ $accused->district_id ?? 'null' }};
        loadMunicipalities({{ $accused->district_id ?? 'null' }}); // Load municipalities based on district
    }

    if (oldMunicipality) {
        municipalityDropdown.value = oldMunicipality;
        loadWards(oldMunicipality); // Call the function to load wards based on the municipality
    } else if ({{ $accused->municipality_id ?? 'null' }}) {
        municipalityDropdown.value = {{ $accused->municipality_id ?? 'null' }};
        loadWards({{ $accused->municipality_id ?? 'null' }}); // Load wards based on municipality
    }

    if (oldWard) {
        wardDropdown.value = oldWard;
    } else if ({{ $accused->ward_id ?? 'null' }}) {
        wardDropdown.value = {{ $accused->ward_id ?? 'null' }};
    }

    // Load districts based on the selected province
    function loadDistricts(provinceId) {
        districtDropdown.innerHTML = '<option value="">Loading...</option>';
        municipalityDropdown.innerHTML = '<option value="">Select District First</option>';
        wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

        if (provinceId) {
            fetch(`/api/districts/${provinceId}`)
                .then(response => response.json())
                .then(data => {
                    districtDropdown.innerHTML = '<option value="">Select District</option>';
                    data.forEach(district => {
                        districtDropdown.innerHTML += `<option value="${district.id}" ${district.id == oldDistrict ? 'selected' : ''}>${district.name}</option>`;
                    });
                });
        } else {
            districtDropdown.innerHTML = '<option value="">Select Province First</option>';
        }
    }

    // Load municipalities based on the selected district
    function loadMunicipalities(districtId) {
        municipalityDropdown.innerHTML = '<option value="">Loading...</option>';
        wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';

        if (districtId) {
            fetch(`/api/municipalities/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    municipalityDropdown.innerHTML = '<option value="">Select Municipality</option>';
                    data.forEach(municipality => {
                        municipalityDropdown.innerHTML += `<option value="${municipality.id}" ${municipality.id == oldMunicipality ? 'selected' : ''}>${municipality.name}</option>`;
                    });
                });
        } else {
            municipalityDropdown.innerHTML = '<option value="">Select District First</option>';
        }
    }

    // Load wards based on the selected municipality
    function loadWards(municipalityId) {
        wardDropdown.innerHTML = '<option value="">Loading...</option>';

        if (municipalityId) {
            fetch(`/api/wards/${municipalityId}`)
                .then(response => response.json())
                .then(data => {
                    wardDropdown.innerHTML = '<option value="">Select Ward</option>';
                    data.forEach(ward => {
                        wardDropdown.innerHTML += `<option value="${ward.id}" ${ward.id == oldWard ? 'selected' : ''}>${ward.name}</option>`;
                    });
                });
        } else {
            wardDropdown.innerHTML = '<option value="">Select Municipality First</option>';
        }
    }

    // Event listeners for the dynamic updates
    provinceDropdown.addEventListener('change', function () {
        const provinceId = this.value;
        loadDistricts(provinceId);
    });

    districtDropdown.addEventListener('change', function () {
        const districtId = this.value;
        loadMunicipalities(districtId);
    });

    municipalityDropdown.addEventListener('change', function () {
        const municipalityId = this.value;
        loadWards(municipalityId);
    });
});


</script>
<script>
    $(document).ready(function () {
        // Fetch districts based on temporary province
        $('#temporary-province').on('change', function () {
            var provinceId = this.value;
            $("#temporary-district").html('<option value="">Select District</option>');
            $("#temporary-municipality").html('<option value="">Select District First</option>');
            $("#temporary-ward").html('<option value="">Select Municipality First</option>');

            if (provinceId) {
                $.ajax({
                    url: "{{ url('get-districts-by-province') }}",
                    type: "POST",
                    data: {
                        province_id: provinceId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.districts, function (key, value) {
                            $("#temporary-district").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch municipalities based on temporary district
        $('#temporary-district').on('change', function () {
            var districtId = this.value;
            $("#temporary-municipality").html('<option value="">Select Municipality</option>');
            $("#temporary-ward").html('<option value="">Select Municipality First</option>');

            if (districtId) {
                $.ajax({
                    url: "{{ url('get-municipalities-by-district') }}",
                    type: "POST",
                    data: {
                        district_id: districtId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.municipalities, function (key, value) {
                            $("#temporary-municipality").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch wards based on temporary municipality
        $('#temporary-municipality').on('change', function () {
            var municipalityId = this.value;
            $("#temporary-ward").html('<option value="">Select Ward</option>');

            if (municipalityId) {
                $.ajax({
                    url: "{{ url('get-wards-by-municipality') }}",
                    type: "POST",
                    data: {
                        municipality_id: municipalityId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.wards, function (key, value) {
                            $("#temporary-ward").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                        });
                    }
                });
            }
        });
    });
</script>
<script>
    $(document).ready(function () {
        $('#case-category-dropdown').on('change', function () {
            var caseCategoryId = this.value;
            $("#case-sub-category-dropdown").html('');
            if (caseCategoryId) {
                $.ajax({
                    url: "{{ route('api.subcategories') }}",
                    type: "GET",
                    data: { category_id: caseCategoryId },
                    dataType: 'json',
                    success: function (response) {
                        $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
                        $.each(response, function (key, value) {
                            $('#case-sub-category-dropdown').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#case-sub-category-dropdown').html('<option value="">Select Case Sub Category</option>');
            }
        });
    });
</script>

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->


<script>
    $(document).ready(function() {
        $('#district_court_id').change(function() {
            var districtCourtId = $(this).val();

            // Clear the judges select field
            $('#judge_id').empty();

            if (districtCourtId) {
                // Make AJAX request to fetch judges based on selected district court
                $.ajax({
                    url: "{{ route('district_judge.getJudgesByCourt') }}",
                    method: 'GET',
                    data: { district_court_id: districtCourtId },
                    success: function(data) {
                        if (data.success) {
                            // Append judges to the select field
                            data.judges.forEach(function(judge) {
                                $('#judge_id').append(new Option(judge.name, judge.id));
                            });
                        }
                    }
                });
            }
        });
    });
</script>

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
<script>
    $(document).ready(function() {
        // When a district court is selected, update the Case dropdown
        $('#court_id').change(function() {
            var courtId = $(this).val();

            if (courtId) {
                // Fetch Cases related to the selected District Court
                $.ajax({
                    url: "{{ route('case.getCasesByCourt') }}",
                    type: 'GET',
                    data: { district_court_id: courtId },
                    success: function(data) {
                        // Clear previous case options and append new ones
                        $('#case_id').html('<option value="">Select Case List</option>');
                        $.each(data.cases, function(key, value) {
                            $('#case_id').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                        });
                    }
                });
            } else {
                // If no district court selected, clear the Case dropdown
                $('#case_id').html('<option value="">Select Case List</option>');
            }
        });
    });
</script>


<script>
    $(document).ready(function () {
        // Fetch districts based on temporary province
        $('#case-province').on('change', function () {
            var provinceId = this.value;
            $("#case-district").html('<option value="">Select District</option>');
            $("#case-municipality").html('<option value="">Select District First</option>');
            $("#case-ward").html('<option value="">Select Municipality First</option>');

            if (provinceId) {
                $.ajax({
                    url: "{{ url('get-districts-by-province') }}",
                    type: "POST",
                    data: {
                        province_id: provinceId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.districts, function (key, value) {
                            $("#case-district").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch municipalities based on temporary district
        $('#case-district').on('change', function () {
            var districtId = this.value;
            $("#case-municipality").html('<option value="">Select Municipality</option>');
            $("#case-ward").html('<option value="">Select Municipality First</option>');

            if (districtId) {
                $.ajax({
                    url: "{{ url('get-municipalities-by-district') }}",
                    type: "POST",
                    data: {
                        district_id: districtId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.municipalities, function (key, value) {
                            $("#case-municipality").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch wards based on temporary municipality
        $('#case-municipality').on('change', function () {
            var municipalityId = this.value;
            $("#case-ward").html('<option value="">Select Ward</option>');

            if (municipalityId) {
                $.ajax({
                    url: "{{ url('get-wards-by-municipality') }}",
                    type: "POST",
                    data: {
                        municipality_id: municipalityId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $.each(result.wards, function (key, value) {
                            $("#case-ward").append('<option value="' + value.id + '">' + value.ward_number + '</option>');
                        });
                    }
                });
            }
        });
    });
</script>
<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>