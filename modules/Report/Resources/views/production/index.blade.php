@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection
<style>
    /* Custom styling for the scrollable able */
    .table-scrollable {
        max-height: 200px;
        overflow-y: auto;
    }
</style>
@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container">
        <div class="mt-3 bg-primary">
            <h2 style="padding-left:15px;" class="text-white">
                <i class="fas fa-chart-pie"></i>
                Production Reports
            </h2>
        </div>
        <div class="row mt-4">
            <div class="col-md-6">
                <!-- Table 1 -->
                <div style="background-color:#47dfd5">
                    <h2 class="text-center text-white">Today Reports</h2>
                </div>
                <div class=" table-scrollable">
                    <table class="table text-black">
                        <thead class="text-black sticky-top table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Product Name</th>
                                <th scope="col">Categoryt</th>
                                <th scope="col">Production</th>
                                <th scope="col">Sold</th>
                                <th scope="col">Waste</th>
                                <th scope="col">Sold Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayreport as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{optional($item->product)->name}}</td>
                                <td>{{optional($item->product->productioncategory)->name}}</td>
                                <td>{{optional($item->product->productionstock)->sum('production_quantity')}}</td>
                                <td>{{$item->quantity}}</td>
                                <td>{{optional($item->product->productionwaste)->sum('wasted_quantity')}}</td>
                                <td>{{$item->total}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        {{$todayreport->links()}}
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
                                <th class="col">Product Name</th>
                                <th scope="col">Categoryt</th>
                                <th scope="col">Production</th>
                                <th scope="col">Sold</th>
                                <th scope="col">Waste</th>
                                <th scope="col">Sold Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach($product as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{optional($item->product)->name}}</td>
                                <td>{{optional($item->product->productioncategory)->name}}</td>
                                <td>{{optional($item->product->productionstock)->sum('production_quantity')}}</td>
                                <td>{{$item->quantity}}</td>
                                <td>{{optional($item->product->productionwaste)->sum('wasted_quantity')}}</td>
                                <td>{{$item->total}}</td>

                            </tr>
                            @endforeach

                            <!-- Add more rows as needed -->
                        </tbody>
                        {{$product->links()}}
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ....... --}}

    <div class="container mt-6">
        <div class="row">
            <div class="col-md-6">
                <!-- Table 1 -->
                <div style="background-color:#81b77e">
                    <h2 class="text-center text-white">Month Wise Reports</h2>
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
                <div class=" table-scrollable">
                    <table class="table text-black" id="searchResults">
                        <thead class="text-black sticky-top table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Product Name</th>
                                <th scope="col">Categoryt</th>
                                <th scope="col">Production</th>
                                <th scope="col">Sold</th>
                                <th scope="col">Waste</th>
                                <th scope="col">Sold Amount</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($product as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{optional($item->product)->name}}</td>
                                <td>{{optional($item->product->productioncategory)->name}}</td>
                                <td>{{optional($item->product->productionstock)->sum('production_quantity')}}</td>
                                <td>{{$item->quantity}}</td>
                                <td>{{optional($item->product->productionwaste)->sum('wasted_quantity')}}</td>
                                <td>{{$item->total}}</td>

                            </tr>
                            @endforeach                           <!-- Add more rows as needed -->
                        </tbody>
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
                <div class="table-scrollable">
                    <table class="table text-black" id="datatable">
                        <thead class="text sticky-top table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Product Name</th>
                                <th scope="col">Categoryt</th>
                                <th scope="col">Production</th>
                                <th scope="col">Sold</th>
                                <th scope="col">Waste</th>
                                <th scope="col">Sold Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{optional($item->product)->name}}</td>
                                <td>{{optional($item->product->productioncategory)->name}}</td>
                                <td>{{optional($item->product->productionstock)->sum('production_quantity')}}</td>
                                <td>{{$item->quantity}}</td>
                                <td>{{optional($item->product->productionwaste)->sum('wasted_quantity')}}</td>
                                <td>{{$item->total}}</td>

                            </tr>
                            @endforeach                            <!-- Add more rows as needed -->
                        </tbody>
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
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#SearchButton').on('click', function() {
                var year = $('#selectYear').val();
                var month = $('#selectMonth').val();

                $.ajax({
                    url: '{{ route('report.productionreport') }}',
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'year': year,
                        'month': month
                    },
                    success: function(response) {
                        $('#searchResults tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, productions) {
                                var totalproduction = 0;
                                var totalWasted = 0;

                                // Iterate through each distribute for the current food purchase
                                if (productions.product.productionstock.length > 0) {
                                    $.each(productions.product.productionstock, function(productionstockIndex,
                                    productionstock) {
                                        totalproduction += parseFloat(productionstock
                                            .production_quantity);
                                    });
                                }

                                // Iterate through each food waste for the current food purchase
                                if (productions.product.productionwaste.length > 0) {
                                    $.each(productions.product.productionwaste, function(productionwasteIndex,
                                    productionwaste) {
                                        totalWasted += parseFloat(productionwaste
                                            .wasted_quantity);
                                    });
                                }
                                $('#searchResults tbody').append(
                                    '<tr>' +
                                    '<td>' + productions.id + '</td>' +
                                    '<td>' + productions.product.name + '</td>' +
                                    '<td>' + productions.product.productioncategory.name + '</td>' +
                                    '<td>' + totalproduction + '</td>' +
                                    '<td>' + productions.quantity + '</td>' +
                                    '<td>' + totalWasted+ '</td>' +
                                    '<td>' + productions.total + '</td>' +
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
    </script>

    <script>
        ////////date to date report
        $(document).ready(function() {
            $('#searchbtn').on('click', function() {
                var startdate = $('#startdate').val();
                var enddate = $('#enddate').val();

                $.ajax({
                    url: "{{ '/report/production-report-datetodate' }}",
                    type: 'GET',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'startdate': startdate,
                        'enddate': enddate
                    },
                    success: function(response) {
                        $('#datatable tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, productions) {
                                var totalproduction = 0;
                                var totalWasted = 0;

                                // Iterate through each distribute for the current food purchase
                                if (productions.product.productionstock.length > 0) {
                                    $.each(productions.product.productionstock, function(productionstockIndex,
                                    productionstock) {
                                        totalproduction += parseFloat(productionstock
                                            .production_quantity);
                                    });
                                }

                                // Iterate through each food waste for the current food purchase
                                if (productions.product.productionwaste.length > 0) {
                                    $.each(productions.product.productionwaste, function(productionwasteIndex,
                                    productionwaste) {
                                        totalWasted += parseFloat(productionwaste
                                            .wasted_quantity);
                                    });
                                }
                                $('#datatable tbody').append(
                                    '<tr>' +
                                    '<td>' + productions.id + '</td>' +
                                    '<td>' + productions.product.name + '</td>' +
                                    '<td>' + productions.product.productioncategory.name + '</td>' +
                                    '<td>' + totalproduction + '</td>' +
                                    '<td>' + productions.quantity + '</td>' +
                                    '<td>' + totalWasted+ '</td>' +
                                    '<td>' + productions.total + '</td>' +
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



        ///////yearly report
        $(document).ready(function() {
            // Content loader function
            function loadContent(year) {
                $.ajax({
                    url: "/report/porduction-yearly-report",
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
            $("#searchBtn").on("click", function() {
                var selectedYear = $("#selct").val();
                loadContent(selectedYear);
            });

            function updateTable(data) {
                $("#reportBody tbody").empty();
                if (data.length > 0) {
                    $.each(data, function(index, row) {
                        $("#reportBody tbody").append(
                            "<tr>" +
                            "<td>" + row.month + "</td>" +
                            "<td>" + row.total + "</td>" +
                            "<td>" + row.quantity + "</td>" +
                            "</tr>"
                        );
                    });
                } else {
                    $('#reportBody tbody').append(
                        '<tr><td colspan="3" class="text-center">No results found</td></tr>'
                    );
                }
            }
        });

    </script>
       @include('layouts.footers.auth');

@endsection
