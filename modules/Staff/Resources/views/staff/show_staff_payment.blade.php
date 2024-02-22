@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container-fluid mt-5">

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="col-md-12">
                            <!-- Staff Basic Information -->

                            {{-- <div class="row">
                            <div class="col-md-6 align-self-start "> --}}
                            <div class="col-8">
                                <h3 class="mb-2" style="margin-left: -40px;">Staff Payment</h3>
                            </div>
                            @if (isset($staff) && !empty($staff))
                                <p class="text-center fw-bold" style="font-weight: 800;margin-left:-900px;">Basic
                                    Information</p>
                                <div class="row">
                                    <div class="col-2">
                                        <img class="img-square" style="height: 120px; width: 120px; border-radius: 5px;"
                                            src="/StaffPhotos/{{ $staff->image }}">
                                    </div>

                                    <div class="col-3">
                                        <p><strong>Staff Name:</strong>{{ $staff->name }}</p>
                                        <p><strong>E-mail:</strong>{{ $staff->email }}</p>
                                        <p><strong>Phone:</strong>{{ $staff->phone }}</p>
                                        <p><strong>Address:</strong>{{ $staff->address }}</p>
                                    </div>
                                    <div class="col-3 offset-md-1">
                                        <ul class="social__icon">
                                            <li class="icon">
                                                <span><i class="fas fa-money-bill"></i></span>
                                            </li>
                                        </ul>
                                        <div>
                                            <p>Total Payment Amount</p>
                                            <!-- You can dynamically replace the amount below with your actual payment amount -->
                                            <h3>UGX565,896.00</h3>
                                        </div>
                                    </div>
                                    <div class="col-2 offset-md-1">
                                        <ul class="social__icon">
                                            <li class="icon">
                                                <span><i class="fas fa-money-bill"></i></span>
                                            </li>
                                        </ul>
                                        <div>
                                            <p>Payment Count</p>
                                            <!-- You can dynamically replace the amount below with your actual payment amount -->
                                            <h3>UGX565,896.00</h3>
                                        </div>
                                    </div>
                                </div>
                        </div>


                    </div>
                    @endif
                    <div class="col-md-6 align-self-start">

                        <div>



                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    </div>
    </div>



    </div>
    <div class="table-responsive">

        <table class="table align-items-center table-flush">
            <div class="col-12 d-flex justify-content-end">
                <a href="{{ route('staff.staffpayment.create') }}" class="btn btn-primary btn-sm">Add Payment</a>
            </div>

    </div>
    <thead class="thead-light">
        <tr>
            <th>Name</th>
            <th>Payment Date</th>
            <th>Receive Amount</th>
            <th>Paid By</th>
            <th>Cheque No</th>
            <th>Reference</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($payment as $pay)
            <tr>
                <td>{{ $pay->staff->name }}</td>
                <td>{{ $pay->date }}</td>
                <td>{{ $pay->recieve_amount }}</td>
                <td>{{ $pay->Paid_by }}</td>
                <td>{{ $pay->checque_no }}</td>
                <td>{{ $pay->reference }}</td>
                <td>{{ $pay->description }}</td>
                <td>
                    <a href="{{ route('staff.staffpayment.edit', $pay->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <a href="{{ route('staff.staffpayment.destroy', $pay->id) }}" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        @endforeach
    </tbody>
    </table>
    <div class="card-footer py-4">
        <nav class="d-flex justify-content-end" aria-label="...">
            <nav>
                <ul class="pagination">

                    <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                        <span class="page-link" aria-hidden="true">‹</span>
                    </li>





                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="http://agris.test/expenses/expenses?page=2">2</a></li>


                    <li class="page-item">
                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2" rel="next"
                            aria-label="pagination.next">›</a>
                    </li>
                </ul>
            </nav>

        </nav>
    </div>
    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    </div>
@endsection
