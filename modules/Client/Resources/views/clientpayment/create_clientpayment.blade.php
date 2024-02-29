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
                            <form action="{{route('client.addpayment')}}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="client_id" value="{{optional($sale->client)->id}}">
                                <input type="hidden" name="sale_id" value="{{$sale->id}}">
                                <div class="row">
                                    <div id="form-group-amount" class="form-group col-md-6">
                                        <label class="form-control-label" for="amount">Client Name*</label>
                                        <input step=".01" type="text" name="recieve_amount" id="amount"
                                            class="form-control form-control" value="{{$sale->client->name}}" required=""
                                           readonly >
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-6">
                                        <label class="form-control-label" for="amount">Due Amount*</label>
                                        <input step=".01" type="number" min="0" name="recieve_amount" id="amount"
                                            class="form-control form-control   " placeholder="receive amount" value="{{$sale->due_amount}}" required=""
                                            readonly>
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-6">
                                        <label class="form-control-label" for="amount">Amount*</label>
                                        <input step=".01" type="number" min="0" name="amount" id="amount"
                                            class="form-control form-control   " placeholder="receive amount" value="" required=""
                                            >
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-6">
                                        <label class="form-control-label" for="reference">Paid by</label>
                                        <select name="paid_by" style="width: 470px;">
                                            <option value="cash">Cash</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="other">other</option>
                                        </select>
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-6">
                                        <label class="form-control-label" for="reference">Reference No*</label>
                                        <input step=".01" type="number" min="0" name="ref_no" id="reference"
                                            class="form-control form-control   " placeholder="reference" value=""
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-6">
                                        <label class="form-control-label" for="reference">Date</label>
                                        <input step=".01" type="date" name="date" id="reference"
                                            class="form-control form-control" placeholder="date" value=""
                                            required="" >
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-12">
                                        <label class="form-control-label" for="reference">Description</label>
                                        <textarea step=".01" name="description" id="reference" class="form-control form-control" placeholder="description" required=""></textarea>

                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Add Payment</button>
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
