@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Livestock Purchase') }}
@endsection

@section('content')

    <body>
        <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
        </div>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-6">
                    <h1>Details</h1>
                    <p><b>Date:</b> {{ now()->format('Y, M d') }}</p>
                </div>
                <div class="col-md-6 text-end">

                </div>
            </div>

            <table class="table mt-4">
                <thead class="table-header">
                    <tr>
                        <th scope="col">Product Name</th>
                        <th scope="col">Unit Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Discount</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>{{ $purchase->product->name }}</th>
                        <td>{{ $purchase->unit_price }}</td>
                        <td>{{ $purchase->quantity }}</td>
                        <td>{{ $purchase->discount }}</td>
                        <td>{{ $purchase->total }}</td>
                    </tr>

                </tbody>
            </table>

            <div class="row mt-4">
                <div class="col-md-6">
                    <h1></h1>
                </div>
                <div class="col-md-6 text-end">
                    <h5></h5>
                </div>
            </div>
        </div>
    @endsection
