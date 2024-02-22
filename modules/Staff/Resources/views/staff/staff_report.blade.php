@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@push('styles')
    <style>
        .select2 .select2-container .select2-container--default {
            width: 100px !important;
        }

        #selct {
            width: 250px;
        }
    </style>
@endpush

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0 text-center">Today Report</h3>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($todayDate as $today)
                                    <tr>
                                        <td>{{ $today->staff->name }}</td>
                                        <td>{{ $today->recieve_amount }}</td>
                                        <td>{{ $today->date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                        <span class="page-link" aria-hidden="true">‹</span>
                                    </li>





                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>
            <div class="col-md-6 table-wrapper-scroll-y my-custom-scrollbar">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0 text-center">Total Report</h3>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($payment as $pay)
                                    <tr>
                                        <td>{{ $pay->staff->name }}</td>
                                        <td>{{ $pay->recieve_amount }}</td>
                                        <td>{{ $pay->date }}</td>
                                        <td>
                                            <a href="{{ route('staff.show', $pay->id) }}"
                                                class="btn btn-primary btn-sm">Payment</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                        <span class="page-link" aria-hidden="true">‹</span>
                                    </li>
                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0 text-center">Month Wise Report</h3>

                                <form id="filterForm" class="row mt-3" style="padding-left:30px;">

                                    <div class="col-md-4">
                                        <select name="year" id="selectYear" class="form-select">
                                            <option value="" selected disabled>Select Year</option>
                                            <option value="2010">2010</option>
                                            <option value="2011">2011</option>
                                            <option value="2012">2012</option>
                                            <option value="2013">2013</option>
                                            <option value="2014">2014</option>
                                            <option value="2015">2015</option>
                                            <option value="2016">2016</option>
                                            <option value="2017">2017</option>
                                            <option value="2018">2018</option>
                                            <option value="2019">2019</option>
                                            <option value="2020">2020</option>
                                            <option value="2021">2021</option>
                                            <option value="2022">2022</option>
                                            <option value="2023">2023</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <select name="month" id="selectMonth" class="form-select">
                                            <option value="" selected disabled>Select Month</option>
                                            <option value="01">January</option>
                                            <option value="02">February</option>
                                            <option value="03">March</option>
                                            <option value="04">April</option>
                                            <option value="05">May</option>
                                            <option value="06">June</option>
                                            <option value="07">July</option>
                                            <option value="08">August</option>
                                            <option value="09">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-primary" id="searchButton">Search</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="searchResults">
                            <thead class="thead-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment as $pay)
                                    <tr>
                                        <td>{{ $pay->staff->name }}</td>
                                        <td>{{ $pay->recieve_amount }}</td>
                                        <td>{{ $pay->date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                        <span class="page-link" aria-hidden="true">‹</span>
                                    </li>
                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                    </li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12" style="padding-left:50px;">
                                <h3 class="mb-0 text-center">Date to date report
                                </h3>

                                <form id=filterform class="row mt-3">
                                    <div class="col-4">
                                        <!-- <h3 class="mb-0">From date</h3> -->
                                        <input type="date" id="startdate" class="form-control">
                                    </div>
                                    <div class="col-4">
                                        <!-- <h3 class="mb-0">To date</h3> -->
                                        <input type="date" id="enddate" class="form-control">
                                    </div>
                                    <div class="col-4">
                                        <a class="btn btn-primary text-white" id="searchbtn">Search</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment as $pay)
                                    <tr>
                                        <td>{{ $pay->staff->name }}</td>
                                        <td>{{ $pay->recieve_amount }}</td>
                                        <td>{{ $pay->date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                        <span class="page-link" aria-hidden="true">‹</span>
                                    </li>

                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                    </li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0 text-center">Yearly Report</h3>
                            </div>
                            <div class="col-7"></div>
                            <div class="col-3">
                                <select id="selct" name="year">
                                    <option value="" selected disabled>Select Year</option>
                                    <option value="2010">2010</option>
                                    <option value="2011">2011</option>
                                    <option value="2012">2012</option>
                                    <option value="2013">2013</option>
                                    <option value="2014">2014</option>
                                    <option value="2015">2015</option>
                                    <option value="2016">2016</option>
                                    <option value="2017">2017</option>
                                    <option value="2018">2018</option>
                                    <option value="2019">2019</option>
                                    <option value="2020">2020</option>
                                    <option value="2021">2021</option>
                                    <option value="2022">2022</option>
                                    <option value="2023">2023</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <a class="btn btn-primary text-white">Sreach</a>
                            </div>
                            <div>

                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Month</th>
                                    <th>Receivable Amount</th>
                                    <th>Receive Amount</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($monthlyTotals as $month => $totals)
                                    <tr>
                                        <td>{{ date('F', mktime(0, 0, 0, $month, 1)) }}</td>
                                        <td>{{ $totals['receivable'] }}</td>
                                        <td>{{ $totals['received'] }}</td>
                                    </tr>
                                @endforeach



                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                        <span class="page-link" aria-hidden="true">‹</span>
                                    </li>





                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                    </li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#searchButton').on('click', function() {
                var year = $('#selectYear').val();
                var month = $('#selectMonth').val();

                $.ajax({
                    url: '{{ route('staff.search') }}',
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'year': year,
                        'month': month
                    },
                    success: function(response) {
                        $('#searchResults tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, staff) {
                                $('#searchResults tbody').append(
                                    '<tr>' +
                                    '<td>' + staff.staff.name + '</td>' +
                                    '<td>' + staff.recieve_amount + '</td>' +
                                    '<td>' + staff.date + '</td>' +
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
                    url: "{{ '/staff/search/datetodate' }}",
                    type: 'GET',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'startdate': startdate,
                        'enddate': enddate
                    },
                    success: function(response) {
                        $('#datatable tbody').empty();
                        if (response.length > 0) {
                            $.each(response, function(index, payment) {
                                $('#datatable tbody').append(
                                    '<tr>' +
                                    '<td>' + payment.staff.name + '</td>' +
                                    '<td>' + payment.recieve_amount + '</td>' +
                                    '<td>' + payment.date + '</td>' +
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
    </script>
@endsection
