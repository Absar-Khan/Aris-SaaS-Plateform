@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Supllier Payment') }}
@endsection

<style>
    .bg-success-light {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .bg-primary-light {
        color: #004085;
        /* Dark primary color */
        background-color: #cce5ff;
        /* Light primary background color */
        border-color: #b8daff;
        /* Border color */
    }


    .bg-warning-light {
        color: #856404;
        /* Dark warning color */
        background-color: #fff3cd;
        /* Light warning background color */
        border-color: #ffeeba;
        /* Border color */
    }


    .bg-danger-light {
        color: #721c24;
        /* Dark danger color */
        background-color: #f8d7da;
        /* Light danger background color */
        border-color: #f5c6cb;
        /* Border color */
    }
</style>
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
                                        <td rowspan="4"><img height="100px" width="100px"
                                                src="/Photos/{{ $sup->image }}"></td>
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

            @php
                $totalReceivable = 0;
                $totalReceived = 0;
                $totalDue = 0;
            @endphp

            <div class="col-6">
                <div class="card" style="height: 315px;">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    @if (isset($allPurchases))
                                        @foreach ($allPurchases as $purchase)
                                            <tr>
                                                <!-- Your existing table rows here -->

                                                @php
                                                    // Update the totals based on the current purchase
                                                    $totalReceivable += $purchase['total'];
                                                    $totalReceived += $purchase['amount'];
                                                    $totalDue += $purchase['due_amount'];
                                                @endphp
                                            </tr>
                                        @endforeach
                                    @endif

                                    <!-- Separate Table for Overall Totals -->
                                    <tr>
                                        <th scope="row">Total Receivable Amount:</th>
                                        <td>{{ number_format($totalReceivable, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Received Amount:</th>
                                        <td>{{ number_format($totalReceived, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Due Amount:</th>
                                        <td>{{ number_format($totalDue, 2) }}</td>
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
                                    <th>Purchase Type</th>
                                    <th>Total Receivable Amount</th>
                                    <th>Received Amount</th>
                                    <th>Due Amount</th>
                                    <th>Payment Status</th>
                                    <th>Payment Count</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($allPurchases))
                                    @foreach ($allPurchases as $purchase)
                                        <tr>
                                            <td>
                                                {{ array_key_exists('purchase_date', $purchase) ? \Carbon\Carbon::parse($purchase['purchase_date'])->format('Y-m-d') : 'N/A' }}
                                            </td>
                                            <td>
                                                <span
                                                    @if ($purchase['purchase_type'] == 'Food Purchase') class="button bg-success-light" @elseif($purchase['purchase_type'] == 'Vaccine Purchase') class="button bg-warning-light" @else class="button bg-primary-light" @endif>
                                                    {{ $purchase['purchase_type'] }}
                                                </span>
                                            </td>
                                            <td>{{ $purchase['total'] ?? 'N/A' }}</td>
                                            <td>{{ $purchase['amount'] ?? 'N/A' }}</td>
                                            <td>{{ $purchase['due_amount'] ?? 'N/A' }}</td>
                                            <td>
                                                <span
                                                    class="{{ $purchase['due_amount'] > 0 ? 'button bg-danger-light' : 'button bg-success-light' }}">
                                                    {{ $purchase['due_amount'] > 0 ? 'Pending' : 'Paid' }}
                                                </span>
                                            </td>
                                            <td>{{ $purchase['count'] ?? 0 }}</td>
                                            <td class="text-white">
                                                @if ($purchase['total'] != $purchase['amount'])
                                                    <a href="{{ route('supplier.payment', $purchase['id']) }}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Payment</a>
                                                @endif
                                                <a href="{{ route('supplier.view.payment', $purchase['id']) }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                    View Payment</a>
                                                <a href="{{ route('supplier.invoice', ['id' => $purchase['id'], 'type' => $purchase['purchase_type']]) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="fas fa-file"></i> Invoice
                                                </a>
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
