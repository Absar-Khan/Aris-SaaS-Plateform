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
                            <div class="space15">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="new__cards__auto card__box">
                                            <div class="col-xs-3">
                                                <div class="text-center">
                                                    <p><strong>Basic Information</strong></p>
                                                </div>
                                                <table class="table">
                                                    <tbody>
                                                        <tr>
                                                            <td width="">
                                                                <img class="img-square"
                                                                    style="height: 140px; width: 140px; border-radius: 5px;"
                                                                    src="/Images/{{ $client->image }}" alt="No img">
                                                            </td>
                                                            <td width="">
                                                                <p><strong>Client Name:</strong>{{ $client->name }}
                                                                </p>
                                                                <p><strong>E-mail:</strong>{{ $client->email }}</p>
                                                                <p><strong>Phone:</strong>{{ $client->phone }}</p>
                                                                <p><strong>Address:</strong>{{ $client->address }}</p>
                                                            </td>
                                                            <td>
                                                                <h4>Total Recievable Amount</h4>
                                                                <h4 class="ml-5">$300</h4>
                                                            </td>
                                                            <td>
                                                                <h4>Total Recieved Amount</h4>
                                                                <h4 class="ml-5">$300</h4>
                                                            </td>
                                                            <td>
                                                                <h4>Total Due Amount</h4>
                                                                <h4 class="ml-5">$300</h4>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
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
            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }} </div>
            @endif

            <table class="table align-items-center table-flush">
                <div class="col-8">
                    <h3 class="mb-0">Client management</h3>
                </div>
        </div>
        <thead class="thead-light">
            <tr>
                <th>Name</th>
                <th>Sale Type</th>
                <th>Amount</th>
                <th>Paid By</th>
                <th>Cheque No</th>
                <th>Reference</th>
                <th>Date</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($cp as $clp) --}}
                <tr>
                    <td>{{ $clp?->client->name }}</td>
                    <td>{{ $clp?->sale_type }}</td>
                    <td>{{ $clp?->recieve_amount }}</td>
                    <td>{{ $clp?->Paid_by }}</td>
                    <td>{{ $clp?->checque_no }}</td>
                    <td>{{ $clp?->reference }}</td>
                    <td>{{ $clp?->date }}</td>
                    <td>{{ $clp?->description }}</td>
                    <td>{{ $clp?->status }}</td>
                    <td>
                        <a href="" class="btn btn-success btn-sm" data-toggle="modal"
                            data-target="#EditUnitModal_{{ $clp?->id }}">Add Payment</a>
                        <a href="{{ route('client.viewpayment', $id) }}" class="btn btn-secondary btn-sm">View
                            Payment</a>
                        <a href="#" class="btn btn-primary btn-sm">Invoice</a>
                    </td>
                    <td>

                    </td>
                </tr>
                <div class="modal fade" id="EditUnitModal_{{ $clp?->id }}" tabindex="-1" role="dialog"
                    aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddUnitModalLabel">Add Payment</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('client.store.payment') }}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="livestockName">Name:</label>
                                                <input type="text" class="form-control" name="name" id="livestockName"
                                                    readonly value="{{ $client?->name }}">
                                                <input type="hidden" name="id" value="{{ $client->id }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="livestockName">Due Amount:</label>
                                                <input type="text" class="form-control" name="due_amount"
                                                    id="livestockName" readonly value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="livestockName">Amount:</label>
                                                <input type="text" class="form-control" name="amount" id="livestockName"
                                                    placeholder="Amount" value="">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group" style="">
                                                <label for="foodUnit">Paid By:</label><br>
                                                <select class="form-control" name="payment_type" id="foodUnit"
                                                    style="">
                                                    <option>Cash</option>
                                                    <option>Check</option>
                                                    <option>Others</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="livestockName">Ref No:</label>
                                        <input type="text" class="form-control" name="ref_no" id="livestockName"
                                            placeholder="Ref No" value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="livestockName">Recieve Amount:</label>
                                        <input type="text" class="form-control" name="recieve_amount" id="livestockName"
                                            placeholder="Recieve Amount" value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="livestockName">Cheque No:</label>
                                        <input type="number" class="form-control" name="cheque_no" id="livestockName"
                                            placeholder="Cheque No" value="">
                                    </div>

                                    <div class="form-group">
                                        <label for="livestockName">Date:</label>
                                        <input type="date" class="form-control" name="date" id="livestockName"
                                            value="{{ $clp?->date }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="livestockDescription">Description:</label>
                                        <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            {{-- @endforeach --}}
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
                        <li class="page-item"><a class="page-link"
                                href="http://agris.test/expenses/expenses?page=2">2</a></li>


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
