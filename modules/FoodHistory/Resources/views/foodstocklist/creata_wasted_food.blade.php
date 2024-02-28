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
                                <h3 class="mb-0">Add Food wasted</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('stock.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{route('stock.addfoodwasted')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="foodpurchase_id" value={{$purchase->id}}>
                            <input type="hidden" name="foodlist_id" value="{{$purchase->foodlist->id}}">
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Food Name*</label>
                                    <input step=".01" type="text" name="unit_name" id="reference"
                                        class="form-control form-control" placeholder="Enter Unit Name"
                                        value="{{$purchase->foodlist->name}}" required="" readonly>
                                </div>
                                <div id="form-group-date" class="form-group col-md-6">
                                    <label class="form-control-label" for="date">InStock Quantity*</label>
                                    <input step=".01" type="text" name="unit_name" id="reference"
                                        class="form-control form-control" placeholder="Enter Unit Name"
                                        value="{{$purchase->quantity}}" required="" readonly>
                                </div>
                                <div id="form-group-date" class="form-group col-md-12">
                                    <label class="form-control-label" for="date">Wasted Quantity*</label>
                                    <input step=".01" type="number" name="wasted_quantity" id="reference"
                                        class="form-control form-control" placeholder="Enter Everyday Demand"
                                        value="" required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Note*</label>
                                    <textarea name="note" id="reference" class="form-control" placeholder="Enter Description" required=""></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-3">
                                <button type="submit" class="btn btn-primary text-white">Submit</button>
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
