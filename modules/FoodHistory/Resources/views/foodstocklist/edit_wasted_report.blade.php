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
                                <h3 class="mb-0"> Update Food Wasted</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('stock.index') }}" class="btn btn-sm btn-primary">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{route('stock.updatereport',['foodwaste_id'=>$waste->id,'purchase_id'=>$purchase_id])}}" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="foodpurchase_id" value={{$waste->foodpurchase->id}}>
                            <input type="hidden" name="foodlist_id" value="{{optional($waste->foodpurchase->foodlist)->id}}">
                            @csrf
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-12">
                                    <label class="form-control-label" for="date">Food Name*</label>
                                    <input step=".01" type="text" name="unit_name" id="reference"
                                        class="form-control form-control" placeholder="Enter Unit Name"
                                        value="{{optional($waste->foodpurchase->foodlist)->name}}" required="" readonly>
                                </div>
                                <div id="form-group-date" class="form-group col-md-12">
                                    <label class="form-control-label" for="date">Wasted Quantity*</label>
                                    <input step=".01" type="number" name="wasted_quantity" id="reference"
                                        class="form-control form-control" placeholder="Enter Everyday Demand"
                                        value="{{$waste->wasted_quantity}}" required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Note*</label>
                                    <textarea name="note" id="reference" class="form-control" placeholder="Enter Description" required="">{{$waste->note}}</textarea>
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
