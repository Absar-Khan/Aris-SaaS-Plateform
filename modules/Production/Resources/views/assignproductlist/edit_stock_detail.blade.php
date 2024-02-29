@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Production Stock') }}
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
                            <h3 class="mb-0">Update Production Stock</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                </div>

                <div class="card-body">
                    <form action="{{route('productionlist.updatestock',['stock_id' => $stock->id, 'assign_id' => $assign_id])}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div id="form-group-date" class="form-group col-md-6">
                                <label class="form-control-label" for="date">Product Name*</label>
                                <input step=".01" type="text"
                                    class="form-control form-control" placeholder="Enter Id" value="{{optional($stock->assignproduct->product)->name  }}" readonly>
                            </div>
                            <div id="form-group-amount" class="form-group col-md-6">
                                <label class="form-control-label" for="amount">Category Name*</label>
                                <input step=".01" type="text"  id="amount" class="form-control form-control"
                                    placeholder="Enter Expense Name" value="{{optional($stock->assignproduct->product->productioncategory)->name}}" readonly>
                            </div>
                            <div id="form-group-amount" class="form-group col-md-6">
                                <label class="form-control-label" for="amount">Shed*</label>
                                <input step=".01" type="text"  id="amount" class="form-control form-control"
                                    placeholder="Enter Expense Name" value="{{optional($stock->assignproduct->shedassign->shed)->title}}" readonly>
                            </div>

                            <div id="form-group-date" class="form-group col-md-6">
                                <label class="form-control-label" for="date">Batch*</label>
                                <input step=".01" type="text" id="reference"
                                    class="form-control form-control" placeholder="Enter Expense Amount" value="{{optional($stock->assignproduct->shedassign)->batch_title}}"
                                    readonly>
                            </div>
                            <div id="form-group-amount" class="form-group col-md-6">
                                <label class="form-control-label" for="reference">Production Quantity*</label>
                                <input step=".01" type="number" name="production_quantity" id="reference"
                                    class="form-control form-control" placeholder="Enter Paid Amount" value="{{ $stock->production_quantity}}"
                                    required="">
                            </div>
                            <div id="form-group-reference" class="form-group col-md-6">
                                <label class="form-control-label" for="reference">Production Date*</label>
                                <input step=".01" type="date" name="date" id="reference"
                                    class="form-control form-control" placeholder="" value="{{$stock->date}}" required="">
                            </div>
                            <div id="form-group-reference" class="form-group col-md-12">
                                <label class="form-control-label" for="reference">Description</label>
                                <textarea name="description" id="reference" class="form-control form-control"
                                        placeholder="Enter Description" required="">{{$stock->description}}</textarea>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <button type="submit" class="btn btn-primary text-white">Update</button>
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
