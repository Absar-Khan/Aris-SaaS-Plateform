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
                            <h3 class="mb-0">Update Expense List</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{route('expense.allexpenselist')}}" class="btn btn-sm btn-primary">Back</a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                </div>

                <div class="card-body">
                    <form action="{{route('expense.updateexpenselist',$livestock->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div id="form-group-date" class="form-group col-md-4">
                                <label class="form-control-label" for="date">ExpenseId</label>
                                <input step=".01" type="number" name="expenseid" id="date"
                                    class="form-control form-control" placeholder="Enter Id" value="{{old('expenseid',$livestock->expenseid)}}" required="">
                            </div>
                            <div id="form-group-amount" class="form-group col-md-4">
                                <label class="form-control-label" for="amount">Expense Name</label>
                                <input step=".01" type="text" name="name" id="amount" class="form-control form-control"
                                    placeholder="Enter Expense Name" value="{{old('name',$livestock->name)}}" required="">
                            </div>
                            <div class="col-md-4">
                                <label for="livestock_variant_id">Category </label>
                                <select class="form-select input-width" name="lsexpensecategory_id"
                                    aria-label="Livestock id" style="width: 310px;">
                                    <option value="" selected disabled>Select Category</option>
                                    @foreach($category as $cat)
                                    <option value="{{$cat->id}}" {{ $cat->id==$livestock->lsexpensecategory_id ? 'selected' : ''}}>{{$cat->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="form-group-date" class="form-group col-md-4">
                                <label class="form-control-label" for="date">Expense Amount</label>
                                <input step=".01" type="text" name="amount" id="reference"
                                    class="form-control form-control" placeholder="Enter Expense Amount" value="{{old('amount',$livestock->amount)}}"
                                    required="">
                            </div>
                            <div id="form-group-amount" class="form-group col-md-4">
                                <label class="form-control-label" for="reference">Paid Amount</label>
                                <input step=".01" type="number" name="paid_amount" id="reference"
                                    class="form-control form-control" placeholder="Enter Paid Amount" value="{{old('paid_amount',$livestock->paid_amount)}}"
                                    required="">
                            </div>
                            <div class="col-md-4">
                                <label for="livestock_variant_id">Paid By </label>
                                <select class="form-select input-width" name="paid_by"
                                    aria-label="Livestock id" style="width: 310px;">
                                    <option value="" selected disabled>{{$livestock->paid_by}}</option>
                                    <option value="cash">Cash</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div id="form-group-reference" class="form-group col-md-4">
                                <label class="form-control-label" for="reference">Expense Date</label>
                                <input step=".01" type="date" name="date" id="reference"
                                    class="form-control form-control" placeholder="" value="" required="">
                            </div>
                            <div id="form-group-reference" class="form-group col-md-4">
                                <label class="form-control-label" for="reference">Description</label>
                                <textarea name="description" id="reference" class="form-control form-control"
                                        placeholder="Enter Description" required="" col="5" rows="5">{{$livestock->description}}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-white">Update</button>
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