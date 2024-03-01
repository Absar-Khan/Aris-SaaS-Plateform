@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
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
    <div class="mt-3 bg-primary">
        <h2 style="padding-left:15px;" class="text-white">
            <i class="fas fa-chart-pie"></i>
            Client Reports
        </h2>
    </div>
    <div class="container mt-4">
        <div class="row">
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
                                <th scope="col">Name</th>
                                <th scope="col">Total Receivable Amount</th>
                                <th scope="col">Total Received Amount</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Table 2 -->
                <div style="background-color:#47dfd5">
                    <h2 class="text-center text-white">Total Reports</h2>
                </div>
                <div class="table-scrollable">
                    <table class="table text-black">
                        <thead class="text-black sticky-top table-header">
                            <tr>
                                <th scope="col">SL.No</th>
                                <th class="col">Name</th>
                                <th scope="col">Total Receivable Amount</th>
                                <th scope="col">Total Received Amount</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach($client as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{optional($item->client)->name}}</td>
                                <td>{{optional($item->livestocksale)->total}}</td>
                                <td>{{$item->amount}}</td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i>
                                        Ledger
                                    </a>
                                </td>
                            </tr>
                            @endforeach

                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
