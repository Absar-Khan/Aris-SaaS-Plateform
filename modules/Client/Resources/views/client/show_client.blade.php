@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    {{-- <div class="container-fluid mt-5">
    <div class="card">
        <div>
            <h2 class="mb-2">Staff Payment</h2>
            <p class="fw-bold" style="font-weight: 800; margin-left: 60px;">Basic Information</p>
        </div>
        <div class="row">
            <div class="col-4">

                <div class="row">
                    <div class="col-4">
                        <img class="img-square" style="height: 150px; width: 125px; border-radius: 5px;"
                            src="/Images/{{$client->image}}">
                    </div>
                    <div class="col-8" style="padding-left:40px;">
                        <p><strong>Client Name:</strong><br>{{$client->name}}</p>
                        <p><strong>E-mail:</strong><br>{{$client->email}}</p>
                        <p><strong>Phone:</strong><br>{{$client->phone}}</p>
                        <p><strong>Address:</strong><br>{{$client->address}}</p>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <ul class="list-unstyled">
                    <li>
                        <i class="fas fa-money-bill"></i>
                        <p>Total Receivable Amount</p>
                        <!-- You can dynamically replace the amount below with your actual payment amount -->
                        <h3>0</h3>
                    </li>
                </ul>
            </div>
            <div class="col-3">
                <ul class="list-unstyled">
                    <li>
                        <i class="fas fa-money-bill"></i>
                        <p>Total Received Amount</p>
                        <!-- You can dynamically replace the amount below with your actual payment amount -->
                        <h3>0</h3>
                    </li>
                </ul>
            </div>
            <div class="col-2">
                <ul class="list-unstyled">
                    <li>
                        <i class="fas fa-money-bill"></i>
                        <p>Total Due Amount</p>
                        <!-- You can dynamically replace the amount below with your actual payment amount -->
                        <h3>0</h3>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div> --}}
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="new__cards__auto card__box">
                    <div>
                        <p><strong>Basic Information</strong></p>
                    </div>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td width="10%">
                                    <img class="img-square" style="height: 140px; width: 140px; border-radius: 5px;"
                                        src="/Images/{{ $client->image }}" alt="No img">
                                </td>
                                <td width="20%">
                                    <p><strong>Client:</strong>{{ $client->name }}</p>
                                    <p><strong>E-mail:</strong>{{ $client->email }}</p>
                                    <p><strong>Phone:</strong>{{ $client->phone }}</p>
                                    <p><strong>Address:</strong>{{ $client->address }}</p>
                                </td>
                                <td width="20%">
                                    <div class="text-center">
                                        <ul class="social__icon">
                                            <li class="icon">
                                                <span><i class="fas fa-money-bill-alt"></i></span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="text-center">
                                        <p>Total Receivable Amount</p>
                                        <h3>00</h3>
                                    </div>
                                </td>
                                <td width="20%">
                                    <div class="text-center">
                                        <ul class="social__icon">
                                            <li class="icon">
                                                <span><i class="fas fa-money-bill-alt"></i></span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="text-center">
                                        <p>Total Received Amount</p>
                                        <h3>00</h3>
                                    </div>
                                </td>
                                <td width="20%">
                                    <div class="text-center">
                                        <ul class="social__icon">
                                            <li class="icon">
                                                <span><i class="fas fa-money-bill-alt"></i></span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="text-center">
                                        <p>Total Due Amount</p>
                                        <h3>00</h3>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Client Sale List</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sale Date</th>
                                    <th>Total Receivable Amount</th>
                                    <th>Received Amount</th>
                                    <th>Due Amount</th>
                                    <th>Payment Status</th>
                                    <th>Payment Count</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>

                                    <td>--</td>
                                    <td>--</td>
                                    <td>--</td>
                                    <td>--</td>
                                    <td>--</td>
                                    <td>--</td>

                                    <td class="text-white">
                                        <a class="btn btn-primary btn-sm">
                                            <i class="fa fa-plus"></i>
                                            Add Payment</a>
                                        <a class="btn btn-success btn-sm">
                                            <i class="fa fa-eye"></i>
                                            View Payment</a>
                                        <a class="btn btn-info btn-sm">
                                            <i class="fa fa-file"></i>
                                            Invoice</a>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
@endsection
