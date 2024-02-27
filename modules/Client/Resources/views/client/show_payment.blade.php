@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Client Payment List</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Payment Date</th>
                                    <th>Payment Amount</th>
                                    <th>Paid By</th>
                                    <th>Reference No</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment as $item)
                                    <tr>
                                        <td>{{$item->date}}</td>
                                        <td>{{$item->amount}}</td>
                                        <td>{{$item->Paid_by}}</td>
                                        <td>{{$item->ref_no}}</td>
                                        <td>{{$item->description}}</td>

                                        <td class="text-white">
                                            <a href="{{route('client.editpayment',['payment_id' => $item->id, 'sale_id' => $sale->id])}}"
                                                class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                                Edit </a>
                                            <a href="{{route('client.deletepayment',$item->id)}}" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                                Delete</a>

                                        </td>
                                    </tr>
                                @endforeach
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
