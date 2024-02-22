@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

<style>
    .btn-danger {
        color: white;
    }

    .custom-card {
        height: 320px;

    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt-2">
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-4">
            <div class="col">
                <!-- Order Cards -->
                <div class="row">
                    <div class="col-xl-12 col-lg-6 mb-4 ">
                        <div class="card card-stats mb-4 mb-xl-0 custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Basic Information</h5>
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Expense name</strong></td>
                                                    <td>{{ $livestock->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Category</strong></td>
                                                    <td>{{ $livestock->LsExpenseCategory->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Expense Date</strong></td>
                                                    <td>{{ $livestock->date }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Expense Id</strong></td>
                                                    <td>{{ $livestock->expenseid }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Note</strong></td>
                                                    <td>{{ $livestock->description }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-xl-2 col-lg-6 mb-4">
                                        <div class="card card-stats mb-4 mb-xl-0">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col">
                                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Expense
                                                            Amount
                                                        </h5>
                                                        <span class="h2 font-weight-bold mb-0">0</span>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-2 col-lg-6 mb-4">
                                        <div class="card card-stats mb-4 mb-xl-0">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col">
                                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Paid
                                                            Amount
                                                        </h5>
                                                        <span class="h2 font-weight-bold mb-0">0</span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-2 col-lg-6 mb-4">
                                        <div class="card card-stats mb-4 mb-xl-0">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col">
                                                        <h5 class="card-title text-uppercase text-muted mb-0"> Due Amount
                                                        </h5>
                                                        <span class="h2 font-weight-bold mb-0">0</span>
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
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Expense Payment</h3>
                            </div>

                            <div class="col-6 text-right">
                                <a class="btn btn-primary btn-sm"
                                    href="{{ route('expense.createpayment', $livestock->id) }}">Add new Payment</a>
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
                                @foreach ($payment as $pay)
                                    <tr>
                                        <td>{{ $pay->due_amount }}</td>
                                        <td>{{ $pay->paid_amount }}</td>
                                        <td>{{ $pay->paid_by }}</td>
                                        <td>{{ $pay->cheque_no }}</td>
                                        <td>{{ $pay->date }}</td>
                                        <td>{{ $pay->description }}</td>
                                        <td>
                                            <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                            <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal_{{ $pay->id }}">Delete</a>
                                        </td>
                                    </tr>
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
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
