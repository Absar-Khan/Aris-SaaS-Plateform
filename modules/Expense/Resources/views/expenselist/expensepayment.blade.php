@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Expense Payment') }}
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
                                        <th scope="row">Expense Name:</th>
                                        <td>{{ $livestock->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Category:</th>
                                        <td>{{ optional($livestock->LsExpenseCategory)->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Expense Date:</th>
                                        <td>{{ $livestock->date }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Expense Id:</th>
                                        <td>{{ $livestock->expenseid }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Note:</th>
                                        <td>{{ $livestock->description }}</td>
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
                                        <th scope="row">Total Expense
                                            Amount:</th>
                                        <td>00</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Paid
                                            Amount:</th>
                                        <td>00</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Due Amount:</th>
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
                                <h3 class="mb-0">Expense Payment Lists</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('expense.createpayment', $livestock->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle"></i>
                                    Add new Payment
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Due Amount</th>
                                    <th>paid Amount</th>
                                    <th>Paid By</th>
                                    <th>Cheque No</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($payment))
                                    @foreach ($payment as $pay)
                                        <tr>
                                            <td>{{ $pay->due_amount }}</td>
                                            <td>{{ $pay->paid_amount }}</td>
                                            <td>{{ $pay->paid_by }}</td>
                                            <td>{{ $pay->cheque_no }}</td>
                                            <td>{{ $pay->date }}</td>
                                            <td>{{ $pay->description }}</td>
                                            <td>
                                                <a href="#"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>Edit</a>
                                                    <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $pay->id }}">
                                                    <i class="fa fa-trash"></i>Delete</a>
                                            </td>

                                            <div class="modal fade" id="confirmDeleteModal_{{ $pay->id }}" tabindex="-1"
                                                aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('expense.deletepayment', $pay->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                                    Confirm Delete
                                                                </h5>
                                                                <button type="button" class="close" data-bs-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Are you sure you want to delete this
                                                                data?
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-danger">Delete</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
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
