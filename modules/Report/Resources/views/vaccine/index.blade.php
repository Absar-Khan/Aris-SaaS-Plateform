@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Vaccine') }}
@endsection
<style>
    /* Custom styling for the scrollable table */
    .table-scrollable {
        max-height: 200px;
        overflow-y: auto;
    }
</style>
@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container mt-4">
        <div class="mt-3 bg-primary">
            <h2 style="padding-left:15px;" class="text-white">
                <i class="fas fa-chart-pie"></i>
                Vaccine Reports
            </h2>
        </div>
        <div class="row mt-5">
            <div class="col-md-6">
                <!-- Table 1 -->
                <div style="background-color:#47dfd5">
                    <h2 class="text-center text-white">Today Reports</h2>
                </div>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Vaccine Name</th>
                                <th class="col">Purchase Amount</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Total Used</th>
                                <th scope="col">Total Wasted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todayreport as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->assigned_quantity }}</td>
                                    <td>{{ $item->used_quantity }}</td>
                                    <td>{{ $item->wasted_quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $todayreport->links() }}
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Table 2 -->
                <div style="background-color:#47dfd5">
                    <h2 class="text-center text-white">Total Reports</h2>
                </div>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Vaccine Name</th>
                                <th class="col">Purchase Amount</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Total Used</th>
                                <th scope="col">Total Wasted</th>
                                <th scope="col">Instock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vaccines as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->assigned_quantity }}</td>
                                    <td>{{ $item->used_quantity }}</td>
                                    <td>{{ $item->wasted_quantity }}</td>
                                    <td>{{ $item->instock_quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $vaccines->links() }}
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-6">
        <div class="row">
            <div class="col-md-6">
                <!-- Table 1 -->
                <div style="background-color:#81b77e">
                    <h2 class="text-center text-white">Month Wise Filtering</h2>
                </div>
                <form id="SearchForm" class="row mt-3" style="padding-left:30px;">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="w-25">
                            <label for="monthDropdown" class="form-label">Select Month:</label>
                            <select class="form-select" id="selectMonth" style="width: 150px;">
                                @for ($month = 1; $month <= 12; $month++)
                                    <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="w-25">
                            <label for="yearDropdown" class="form-label">Select Year:</label>
                            <select class="form-select" id="selectYear" style="width:150px;">
                                @php
                                    $currentYear = date('Y');
                                @endphp
                                @for ($year = $currentYear; $year >= $currentYear - 10; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="w-25 mt-4">
                            <button type="button" class="btn btn-primary" id="SearchButton">Search</button>
                        </div>
                    </div>
                </form>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Vaccine Name</th>
                                <th class="col">Purchase Amount</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Total Used</th>
                                <th scope="col">Total Wasted</th>
                                <th scope="col">Total Wasted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vaccines as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->assigned_quantity }}</td>
                                    <td>{{ $item->used_quantity }}</td>
                                    <td>{{ $item->wasted_quantity }}</td>
                                    <td>{{ $item->instock_quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $vaccines->links() }}
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Table 2 -->
                <div style="background-color:#81b77e;">
                    <h2 class="text-center text-white">Date to date Reports</h2>
                </div>
                <form id="filterForm" class="row mt-3" style="padding-left:30px;">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="w-25">
                            <label for="monthDropdown" class="form-label">Start Date:</label>
                            <input type="date" name="startdate" id="startdate" class="form-control">
                        </div>

                        <div class="w-25">
                            <label for="yearDropdown" class="form-label">End Date:</label>
                            <input type="date" name="enddate" id="enddate" class="form-control">
                        </div>

                        <div class="w-25 mt-4">
                            <button type="button" class="btn btn-primary" id="searchbtn">Search</button>
                        </div>
                    </div>
                </form>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Vaccine Name</th>
                                <th class="col">Purchase Amount</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Total Used</th>
                                <th scope="col">Total Wasted</th>
                                <th scope="col">Instock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vaccines as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->assigned_quantity }}</td>
                                    <td>{{ $item->used_quantity }}</td>
                                    <td>{{ $item->wasted_quantity }}</td>
                                    <td>{{ $item->instock_quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $vaccines->links() }}
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="row">

            <div class="col-md-12">
                <!-- Table 2 -->
                <div style="background-color:#81b77e;">
                    <h2 class="text-center text-white">Yearly Reports</h2>
                </div>
                <form id="filterForm" class="row mt-3 justify-content-center" style="padding-right:30px;">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="w-25">
                            <label for="yearDropdown" class="form-label text-end">Select Year:</label>
                            <select class="form-select float-end" id="selct" style="width:400px;">
                                @php
                                    $currentYear = date('Y');
                                @endphp
                                @for ($year = $currentYear; $year >= $currentYear - 10; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="w-25 text-end mt-4">
                            <button type="button" class="btn btn-primary" id="searchBtn">Search</button>
                        </div>
                    </div>
                </form>

                <div class="table-scrollable">
                    <table class="table text-black" id="reportBody">
                        <thead class="text sticky-top table-header">
                            <tr>
                                <th scope="col">Month</th>
                                <th scope="col">Purchase Amount</th>
                                <th scope="col">Purchase Bill</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>--</td>
                                <td>--</td>
                                <td>--</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footers.auth')
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('#SearchButton').on('click', function() {
                var year = $('#selectYear').val();
                var month = $('#selectMonth').val();

                $.ajax({
                    url: '{{ route('report.salereport') }}',
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'year': year,
                        'month': month
                    },
                    success: function(response) {
                        $('#searchResults tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, livestocksale) {
                                $('#searchResults tbody').append(
                                    '<tr>' +
                                    '<td>' + livestocksale.shed_assign.livestock
                                    .name + '</td>' +
                                    '<td>' + livestocksale.quantity + '</td>' +
                                    '<td>' + livestocksale.total + '</td>' +
                                    '</tr>'
                                );
                            });
                        } else {
                            $('#searchResults tbody').append(
                                '<tr><td colspan="3" class="text-center">No results found</td></tr>'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });

        $(document).ready(function() {
            $('#searchbtn').on('click', function() {
                var startdate = $('#startdate').val();
                var enddate = $('#enddate').val();

                $.ajax({
                    url: "{{ '/report/sale-report-datetodate' }}",
                    type: 'GET',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'startdate': startdate,
                        'enddate': enddate
                    },
                    success: function(response) {
                        $('#datatable tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, livestocksale) {
                                $('#datatable tbody').append(
                                    '<tr>' +
                                    '<td>' + livestocksale.shed_assign.livestock
                                    .name + '</td>' +
                                    '<td>' + livestocksale.quantity + '</td>' +
                                    '<td>' + livestocksale.total + '</td>' +
                                    '</tr>'
                                );
                            });
                        } else {
                            $('#datatable tbody').append(
                                '<tr><td colspan="3" class="text-center">No results found</td></tr>'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });


        s
        ///////yearly report

        $(document).ready(function() {
            $("#searchBtn").on("click", function() {
                var selectedYear = $("#selct").val();

                $.ajax({
                    url: "/report/sale-yearly-report", // Your backend endpoint
                    type: "GET",
                    data: {
                        year: selectedYear
                    },
                    success: function(data) {
                        updateTable(data);
                    },
                    error: function(error) {
                        console.error("Error fetching data:", error);
                    }
                });
            });

            function updateTable(data) {
                $("#reportBody").empty();
                $.each(data, function(index, row) {
                    $("#reportBody").append(
                        "<tr>" +
                        "<td>" + row.month + "</td>" +
                        "<td>" + row.receivable + "</td>" +
                        "<td>" + row.received + "</td>" +
                        "</tr>"
                    );
                });
            }
        });
    </script>
@endpush
