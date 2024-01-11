@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection
@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            {{-- <div class="row">

        </div> --}}
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0">Client Payment List</h3>
                            </div>
                            <div class="col-4 mt-4">
                                <h2>Total Recieveable Amount</h2>
                                <h2 class="ml-5">{{ isset($totalamount)?'$'.$totalamount:$totalamount }}</h2>
                            </div>
                            <div class="col-4 mt-4">
                                <h2>Total Recieved Amount</h2>
                                <h2 class="ml-5">{{ isset($totalamount)?'$'.$totalamount:$totalamount }}</h2>
                            </div>
                            <div class="col-4 mt-4">
                                <h2>Total Dues Amount</h2>
                                <h2 class="ml-5">{{ isset($dueamount)?'$'.$dueamount:$dueamount }}</h2>
                            </div>

                        </div>
                    </div>

                    <div class="col-12 mt-2">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>S.No</th>
                                    <th>Client</th>
                                    <th>Total Recievable Amount</th>
                                    <th>Recieved</th>
                                    <th>Due</th>
                                    <th>Actions</th>
                                </tr>
                             </thead>
                            <tbody>
                                @foreach ($clients as $cl)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $cl->name }}</td>

                                        <td>{{ $cl->clientpayment?->recieve_amount }}</td>

                                        <td>{{ $cl->clientpayment?->recieve_amount }}</td>

                                        <td>.........</td>

                                        <td>
                                            <a href="{{ route('payment.report', $cl->id) }}"
                                                class="btn btn-primary btn-sm">View Report</a>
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
@endsection
