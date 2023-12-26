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
                                    <h3 class="mb-0">Update Payment</h3>
                                </div>

                                
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="card-body">
                            <form action="{{route('staff.staffpayment.update',$pay->id)}}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div id="form-group-date" class="form-group col-md-4">
                                        <label class="form-control-label" for="date">Name</label>
                                        <select name="staff_id">
                                            <option value=""selected disabled>Select staff Name</option>
                                            @foreach($staff as $stf)
                                            <option value="{{$stf->id}}" {{ $stf->id==$pay->staff_id ? 'selected' : '' }}>{{$stf->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-4">
                                        <label class="form-control-label" for="amount">Recieved Amount</label>
                                        <input step=".01" type="number" min="0" name="recieve_amount" id="amount"
                                            class="form-control form-control   " placeholder="receive amount" value="{{old('recieve_amount',$pay->recieve_amount)}}" required=""
                                            fdprocessedid="5dojqk">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Paid by</label>
                                        <select name="paid_by">
                                            <option value="cash">Cash</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="other">other</option>
                                        </select>
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Cheque</label>
                                        <input step=".01" type="number" name="checque_no" id="reference"
                                            class="form-control form-control   " placeholder="Cheque no" value="{{old('checque_no',$pay->checque_no)}}"
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Reference</label>
                                        <input step=".01" type="text" name="reference" id="reference"
                                            class="form-control form-control   " placeholder="reference" value="{{old('reference',$pay->reference)}}"
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Date</label>
                                        <input step=".01" type="date" name="date" id="reference"
                                            class="form-control form-control   " placeholder="date" value="{{old('date',$pay->date)}}"
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Description</label>
                                        <input step=".01" type="text" name="description" id="reference"
                                            class="form-control form-control " placeholder="description" value="{{old('description',$pay->description)}}"
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Sale Type</label>
                                        <select name="sale_type" id="">
                                            <option value="livestock sale">LiveStock Sale</option>
                                            <option value="product sale">Product Sale</option>
                                            <option value="payment">Payment</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" fdprocessedid="06va5">Update Payment</button>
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