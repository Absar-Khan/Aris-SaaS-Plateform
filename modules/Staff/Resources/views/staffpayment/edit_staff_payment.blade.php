@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Update Staff Payment') }}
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

                        <div class="card-body">
                            <form action="{{ route('staff.staffpayment.update',$pay->id) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="staff_id">Name</label>
                                        <select name="staff_id" class="form-control">
                                            <option value="" selected disabled>Select Staff Name</option>
                                            @foreach($staff as $stf)
                                            <option value="{{$stf->id}}" {{ $stf->id==$pay->staff_id ? 'selected' : '' }}>{{$stf->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="recieve_amount">Received Amount</label>
                                        <input type="number" min="0" name="recieve_amount" class="form-control" placeholder="Receive amount" value="{{old('recieve_amount',$pay->recieve_amount)}}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="paid_by">Paid by</label>
                                        <select name="paid_by" class="form-control">
                                            <option value="cash">Cash</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="checque_no">Cheque</label>
                                        <input type="number" name="checque_no" class="form-control" placeholder="Cheque no" value="{{old('checque_no',$pay->checque_no)}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="reference">Reference</label>
                                        <input type="text" name="reference" class="form-control" placeholder="Reference" value="{{old('reference',$pay->reference)}}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date">Date</label>
                                        <input type="date" name="date" class="form-control" placeholder="Date" value="{{old('date',$pay->date)}}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="description">Description</label>
                                        <input type="text" name="description" class="form-control" placeholder="Description" value="{{old('description',$pay->description)}}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="sale_type">Sale Type</label>
                                        <select name="sale_type" class="form-control">
                                            <option value="livestock sale">LiveStock Sale</option>
                                            <option value="product sale">Product Sale</option>
                                            <option value="payment">Payment</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                    </div>
                                </div>
                                <div class="text-center">
                                <button type="submit" class="btn btn-primary">Update</button>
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
