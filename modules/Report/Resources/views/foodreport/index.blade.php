@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
@endsection
<style>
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
                Food Reports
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
                                <th class="col">Food Name</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Distribute</th>
                                <th scope="col">Wasted</th>
                                <th class="col">Total Purchased Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todayreport as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($item->foodlist)->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ optional($item->distributes)->distribute_quantity }}</td>
                                    <td>{{ optional($item->foodwastes)->wasted_quantity }}</td>
                                    <td>{{ $item->total }}</td>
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
                                <th class="col">Food Name</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Distribute</th>
                                <th scope="col">Wasted</th>
                                <th class="col">Total Purchased Amount</th>
                                <th class="col">Instock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($foods as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($item->foodlist)->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ optional($item->distributes)->sum('distribute_quantity') }}</td>
                                    <td>{{ optional($item->foodwastes)->sum('wasted_quantity') }}</td>
                                    <td>{{ $item->total }}</td>
                                    <td>{{ optional($item->foodlist->assignbatch)->sum('instock_quantity') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $foods->links() }}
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
                            <button type="button" class="btn btn-primary" id="monthWiseSearchButton">Search</button>
                        </div>
                    </div>
                </form>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush" id="monthWiseSearchResults">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Food Name</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Distribute</th>
                                <th scope="col">Wasted</th>
                                <th class="col">Total Purchased Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($foods as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($item->foodlist)->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ optional($item->distributes)->sum('distribute_quantity') }}</td>
                                    <td>{{ optional($item->foodwastes)->sum('wasted_quantity') }}</td>
                                    <td>{{ $item->total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $foods->links() }}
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
                            <button type="button" class="btn btn-primary" id="dateToDateReportSearch">Search</button>
                        </div>
                    </div>
                </form>
                <div id="example" class="table-responsive table table-striped">
                    <table class="table align-items-center table-flush" id="dateToDatesearchResults">
                        <thead class="thead-light table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Food Name</th>
                                <th scope="col">Total Purchased(pcs)</th>
                                <th scope="col">Distribute</th>
                                <th scope="col">Wasted</th>
                                <th class="col">Total Purchased Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($foods as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($item->foodlist)->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ optional($item->distributes)->sum('distribute_quantity') }}</td>
                                    <td>{{ optional($item->foodwastes)->sum('wasted_quantity') }}</td>
                                    <td>{{ $item->total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{ $foods->links() }}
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
                            <button type="button" class="btn btn-primary" id="yearlySearchBtn">Search</button>
                        </div>
                    </div>
                </form>

                <div class="table-scrollable">
                    <table class="table text-black" id="yearlySearchResults">
                        <thead class="text sticky-top table-header">
                            <tr>
                                <th scope="col">Month</th>
                                <th scope="col">Purchase Amount</th>
                                <th scope="col">Quantity</th>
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
            $('#monthWiseSearchButton').on('click', function() {
                var year = $('#selectYear').val();
                var month = $('#selectMonth').val();

                $.ajax({
                    url: '{{ route('report.monthwise.food') }}',
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'year': year,
                        'month': month
                    },
                    success: function(response) {
                        $('#monthWiseSearchResults tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, foods) {
                                var totalDistribute = 0;
                                var totalWasted = 0;

                                // Iterate through each distribute for the current food purchase
                                if (foods.distributes.length > 0) {
                                    $.each(foods.distributes, function(distributeIndex,
                                        distribute) {
                                        totalDistribute += parseFloat(distribute
                                            .distribute_quantity);
                                    });
                                }

                                // Iterate through each food waste for the current food purchase
                                if (foods.foodwastes.length > 0) {
                                    $.each(foods.foodwastes, function(wasteIndex,
                                        waste) {
                                        totalWasted += parseFloat(waste
                                            .wasted_quantity);
                                    });
                                }

                                $('#monthWiseSearchResults tbody').append(
                                    '<tr>' +
                                    '<td>' + foods.id + '</td>' +
                                    '<td>' + foods.foodlist.name + '</td>' +
                                    '<td>' + foods.quantity + '</td>' +
                                    '<td>' + totalDistribute + '</td>' +
                                    '<td>' + totalWasted + '</td>' +
                                    '<td>' + foods.total + '</td>' +
                                    '</tr>'
                                );
                            });
                        } else {
                            $('#monthWiseSearchResults tbody').append(
                                '<tr><td colspan="6" class="text-center">No results found</td></tr>'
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
            $('#dateToDateReportSearch').on('click', function() {
                var startdate = $('#startdate').val();
                var enddate = $('#enddate').val();

                $.ajax({
                    url: '{{ route('report.datetodate.food') }}',
                    type: 'GET',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'startdate': startdate,
                        'enddate': enddate
                    },
                    success: function(response) {
                        $('#dateToDatesearchResults tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, foods) {
                                var totalDistribute = 0;
                                var totalWasted = 0;

                                // Iterate through each distribute for the current food purchase
                                if (foods.distributes.length > 0) {
                                    $.each(foods.distributes, function(distributeIndex,
                                        distribute) {
                                        totalDistribute += parseFloat(distribute
                                            .distribute_quantity);
                                    });
                                }

                                // Iterate through each food waste for the current food purchase
                                if (foods.foodwastes.length > 0) {
                                    $.each(foods.foodwastes, function(wasteIndex,
                                        waste) {
                                        totalWasted += parseFloat(waste
                                            .wasted_quantity);
                                    });
                                }

                                $('#dateToDatesearchResults tbody').append(
                                    '<tr>' +
                                    '<td>' + foods.id + '</td>' +
                                    '<td>' + foods.foodlist.name + '</td>' +
                                    '<td>' + foods.quantity + '</td>' +
                                    '<td>' + totalDistribute + '</td>' +
                                    '<td>' + totalWasted + '</td>' +
                                    '<td>' + foods.total + '</td>' +
                                    '</tr>'
                                );
                            });
                        } else {
                            $('#dateToDatesearchResults tbody').append(
                                '<tr><td colspan="6" class="text-center">No results found</td></tr>'
                            );
                        }
                    },

                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });

        ///////yearly report

        $(document).ready(function() {
            // Content loader function
            function loadContent(year) {
                $.ajax({
                    url: '{{ route('report.yearly.food') }}',
                    type: "GET",
                    data: {
                        year: year
                    },
                    success: function(data) {
                        updateTable(data);
                    },
                    error: function(error) {
                        console.error("Error fetching data:", error);
                    }
                });
            }

            // Set the default year to the current year
            var currentYear = new Date().getFullYear();
            $("#selct").val(currentYear);

            // Load content for the default year when the page loads
            loadContent(currentYear);

            // Click event for the button
            $("#yearlySearchBtn").on("click", function() {
                var selectedYear = $("#selct").val();
                loadContent(selectedYear);
            });

            function updateTable(data) {
                $("#yearlySearchResults tbody").empty();
                if (data.length > 0) {
                    $.each(data, function(index, row) {
                        $("#yearlySearchResults tbody").append(
                            "<tr>" +
                            "<td>" + row.month + "</td>" +
                            "<td>" + row.quantity + "</td>" +
                            "<td>" + row.total.toFixed(2) + "</td>" +
                            "</tr>"
                        );
                    });
                } else {
                    $('#yearlySearchResults tbody').append(
                        '<tr><td colspan="3" class="text-center">No results found</td></tr>'
                    );
                }
            }
        });
    </script>
@endpush
