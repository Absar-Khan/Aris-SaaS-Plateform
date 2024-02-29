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
                                <h3 class="mb-0">New Payment</h3>
                            </div>


                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('supplier.addpayment') }}" method="POST">
                            @csrf
                            <input type="hidden" name="supplier_id" value="{{ optional($purchase->suppliers)->id }}">
                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="supplier_name">Supplier Name*</label>
                                    <input type="text" name="receive_amount" id="supplier_name" class="form-control"
                                        value="{{ optional($purchase->suppliers)->name }}" readonly required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="due_amount">Due Amount*</label>
                                    <input type="number" min="0" name="receive_amount" id="due_amount"
                                        class="form-control" placeholder="Receive Amount"
                                        value="{{ $purchase->due_amount }}" readonly required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="paid_amount">Amount*</label>
                                    <input type="number" min="0" name="amount" id="paid_amount"
                                        class="form-control" placeholder="Receive Amount" value="" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="paid_by">Paid by</label>
                                    <select name="paid_by" class="form-control" style="width: 100%;">
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ref_no">Reference No*</label>
                                    <input type="number" min="0" name="ref_no" id="ref_no" class="form-control"
                                        placeholder="Reference" value="" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="payment_date">Date</label>
                                    <input type="date" name="date" id="payment_date" class="form-control"
                                        placeholder="Date" value="" required>
                                </div>

                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" placeholder="Description" required></textarea>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary">Add Payment</button>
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
