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
                            <h3 class="mb-0">Update Product</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{route('productionlist.alllist')}}" class="btn btn-sm btn-primary">Back</a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                </div>

                <div class="card-body">
                    <form action="{{route('productionlist.update',$product->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div id="form-group-date" class="form-group col-md-4">
                                <label class="form-control-label" for="date">Name</label>
                                <input step=".01" type="text" name="name" id="reference"
                                    class="form-control form-control" placeholder="Enter Product Name" value="{{$product->name}}"
                                    required="">
                            </div>
                            <div id="form-group-date" class="form-group col-md-4">
                                <label class="form-control-label" for="date">Product Category</label>
                                <select class="form-select input-width" name="productioncategory_id"
                                    aria-label="Livestock id" style="width: 310px;">
                                    <option value="" selected disabled>Select</option>
                                    @foreach($category as $item)
                                    <option value="{{$item->id}}" {{$item->id==$product->productioncategory_id ? 'selected' : ''}}>{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="form-group-amount" class="form-group col-md-4">
                                <label class="form-control-label" for="reference">Product Unit</label>
                                <select class="form-select input-width" name="unit_id"
                                    aria-label="Livestock id" style="width: 310px;">
                                    <option value="" selected disabled>Select</option>
                                   @foreach($unit as $item)
                                    <option value="{{$item->id}}" {{$item->id==$product->unit_id ? 'selected' : ''}}>{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="form-group-date" class="form-group col-md-4">
                                <label class="form-control-label" for="date">Approx Selling Price Per Quantity*</label>
                                <input step=".01" type="number" name="selling_price" id="reference"
                                    class="form-control form-control" placeholder="Enter selling price" value="{{$product->selling_price}}"
                                    required="">
                            </div>
                            <div id="form-group-reference" class="form-group col-md-4">
                                <label class="form-control-label" for="reference">Description</label>
                                <textarea name="description" id="reference" class="form-control" placeholder="Enter Description" required="">{{$product->description}}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-white">Update Product</button>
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