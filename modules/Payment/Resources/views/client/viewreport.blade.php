@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Basic Information</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-2" style="height: 170px;">
                            <img src="/images/{{ $sup->image }}" alt="image" width="140px;" height="160px" class="ml-5">
                        </div>
                        <div class="col-1">
                            <h3>Name</h3>
                            <h3>Email</h3>
                            <h3>Phone</h3>
                            <h3>Address</h3>
                        </div>
                        <div class="col-2">
                            <h3>{{ $sup->name }}</h3>
                            <h3>{{ $sup->email }}</h3>
                            <h3>{{ $sup->phone }}</h3>
                            <h3>{{ $sup->address }}</h3>
                        </div>
                        <div class="col-1">
                        </div>
                        <div class="col-xl-2 col-lg-6 mt-2">
                            <div class="card card-stats mb-4 mb-xl-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <h5 class="card-title text-uppercase text-muted mb-0">Total Recieveable Amount</h5>
                                            <span class="h2 font-weight-bold mb-0">{{ isset($dueamount) ? '$ ' . $dueamount : $dueamount }}</span>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-6 mt-2">
                            <div class="card card-stats mb-4 mb-xl-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <h5 class="card-title text-uppercase text-muted mb-0">Total Recieved Amount</h5>
                                            <span class="h2 font-weight-bold mb-0">{{ isset($totalamount) ? '$ ' . $totalamount : $totalamount }}</span>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-6 mt-2">
                            <div class="card card-stats mb-4 mb-xl-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <h5 class="card-title text-uppercase text-muted mb-0">Total Dues Amount</h5>
                                            <span class="h2 font-weight-bold mb-0">{{ isset($dueamount) ? '$ ' . $dueamount : $dueamount }}</span>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt--30">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="row">

                    <div class="col">
                        <div class="card shadow">
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Sale Date</th>
                                            <th>Sale Type</th>
                                            <th>Total Recieveable amount</th>
                                            <th>Recieved amount</th>
                                            <th>Due amount</th>
                                            <th>Payment Status</th>
                                            <th>Payment count</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- @foreach ($supplierinfolierinfo as $supplierinfo) --}}
                                            <tr>

                                                <td>{{ $supplierinfo?->date }}</td>
                                                <td>{{ $supplierinfo?->sale_type }}</td>
                                                <td>{{isset($totalamount)?'$'.$totalamount:$totalamount}}</td>
                                                <td>{{isset($totalamount)?'$'.$totalamount:$totalamount}}</td>
                                                <td>due amount</td>
                                                <td>{{ $supplierinfo?->status }}</td>
                                                <td>{{ isset($count)?$count:$count }}</td>
                                                <td>
                                                    <a href="" class="btn btn-primary btn-sm" data-toggle="modal"
                                                        data-target="#EditUnitModal_{{ $sup->id }}">Add Payment</a>
                                                    <a href="{{ route('client.viewpayment', $sup->id) }}"
                                                        class="btn btn-danger btn-sm">View Payment</a>
                                                    <a href="{{ route('supplier.invoice', $sup->id) }}"
                                                        class="btn btn-primary btn-sm">Invoice</a>
                                                </td>
                                            </tr>
                                            <div class="modal fade" id="EditUnitModal_{{ $sup->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="AddUnitModalLabel">Add Payment</h5>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('payment.client.store') }}"
                                                                method="post">
                                                                @csrf
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label for="livestockName">Name:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="name" id="livestockName" readonly
                                                                                value="{{ $sup->name }}">
                                                                            <input type="hidden" class="form-control"
                                                                                name="id" value="{{ $sup->id }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label for="livestockName">Due Amount:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="due_amount" id="livestockName"
                                                                                readonly value="">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label for="livestockName">Recieved:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="recieve_amount" id="livestockName"
                                                                                placeholder="Amount" value="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group" style="">
                                                                            <label for="foodUnit">Paid By:</label><br>
                                                                            <select class="form-control" name="payment_type"
                                                                                id="foodUnit" style="width:210px;">
                                                                                <option>Cash</option>
                                                                                <option>Check</option>
                                                                                <option>Others</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="livestockName">Ref No:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="ref_no" id="livestockName"
                                                                        placeholder="Ref No" value="">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="livestockName">Date:</label>
                                                                    <input type="date" class="form-control"
                                                                        name="date" id="livestockName"
                                                                        value="{{ $sup->date }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="livestockDescription">Description:</label>
                                                                    <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                                                                </div>

                                                                <button type="submit"
                                                                    class="btn btn-primary">Save</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer py-4">
                                <nav class="d-flex justify-content-end" aria-label="...">
                                    <nav>
                                        <ul class="pagination">

                                            <li class="page-item disabled" aria-disabled="true"
                                                aria-label="pagination.previous">
                                                <span class="page-link" aria-hidden="true">‹</span>
                                            </li>





                                            <li class="page-item active" aria-current="page"><span
                                                    class="page-link">1</span></li>
                                            <li class="page-item"><a class="page-link"
                                                    href="http://localhost:8000/expenses/expenses?page=2">2</a></li>


                                            <li class="page-item">
                                                <a class="page-link" href="http://localhost:8000/expenses/expenses?page=2"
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
        </div>
    </div>
    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    </div>
@endsection
