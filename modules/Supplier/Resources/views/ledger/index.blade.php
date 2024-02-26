@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Supllier Payment') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container-fluid mt--7">

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header bg-info text-white text-center">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td rowspan="4"><img height="100px" width="100px" src="/Photos/{{ $sup->image }}"></td>
                                        <th scope="row">Supplier Name:</th>
                                        <td>{{ $sup->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">E-mail:</th>
                                        <td>{{ $sup->email }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Phone:</th>
                                        <td>{{ $sup->phone }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Address:</th>
                                        <td>{{ $sup->address }} (Pcs)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card" style="height: 315px;">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Total Receivable Amount:</th>
                                        <td>00</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Received Amount:</th>
                                        <td>00</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Due Amount:</th>
                                        <td>00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mt-5">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Supllier Payment Lists</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Purchase Date</th>
                                    <th>Total Receivable Amount</th>
                                    <th>Received Amount</th>
                                    <th>Due Amount</th>
                                    <th>Payment Status</th>
                                    <th>Payment Count</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($purchase))
                                    @foreach ($purchase as $item)
                                        <tr>
                                            <td>{{ $item->purchased_date }}</td>
                                            <td>{{ $item->total }}</td>
                                            <td>{{ $item->amount }}</td>
                                            <td>{{ $item->due_amount }}</td>
                                            <td
                                                style="{{ $item->total == $item->amount ? 'color: green;' : 'color: red;' }}">
                                                {{ $item->total == $item->amount ? 'Paid' : 'Pending' }}
                                            </td>
                                            <td>{{ $item->count }}</td>

                                            <td class="text-white">
                                                @if ($item->total != $item->amount)
                                                    <a href="{{ route('supplier.payment', $item->id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Payment</a>
                                                @endif
                                                <a href="{{ route('supplier.view.payment', $item->id) }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                    View Payment</a>
                                                <a class="btn btn-info btn-sm">
                                                    <i class="fas fa-file"></i>
                                                    Invoice</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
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
