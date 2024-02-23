@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Expense') }}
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
                                    <h3 class="mb-0">New Payment</h3>
                                </div>

                                <div class="col-4 text-right">
                                    <a href="#" class="btn btn-sm btn-info">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('expense.addpayment', $expense->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="form-group col-md-4">
                                        <label for="lsexpenselist_id">Expense Name</label>
                                        <select name="lsexpenselist_id" class="form-control">
                                            <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date">Due Amount</label>
                                        <input type="text" name="due_amount" id="reference" class="form-control" placeholder="Enter Due Amount" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date">Paid Amount</label>
                                        <input type="text" name="paid_amount" id="reference" class="form-control" placeholder="Enter Paid Amount" required>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="paid_by">Paid By</label>
                                        <select name="paid_by" class="form-control">
                                            <option value="" selected disabled>Select</option>
                                            <option value="cash">Cash</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="cheque_no">Cheque No</label>
                                        <input type="number" name="cheque_no" id="reference" class="form-control" placeholder="Enter Cheque Number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date">Date</label>
                                        <input type="date" name="date" id="reference" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="description">Description</label>
                                        <input type="text" name="description" id="reference" class="form-control" placeholder="Enter Description" required>
                                    </div>
                                </div>
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-primary text-white">Add Payment</button>
                                </div>
                            </form>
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
