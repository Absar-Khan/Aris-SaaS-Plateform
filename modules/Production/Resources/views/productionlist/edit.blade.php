@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Product') }}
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
                                <a href="{{ route('productionlist.alllist') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('productionlist.product_update',$product->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Name</label>
                                    <input type="text" name="name" id="reference" class="form-control" placeholder="Enter Product Name" value="{{$product->name}}" required="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="productioncategory_id">Product Category</label>
                                    <select name="productioncategory_id" class="form-control">
                                        <option value="" selected disabled>Select</option>
                                        @foreach($category as $item)
                                        <option value="{{$item->id}}" {{$item->id==$product->productioncategory_id ? 'selected' : ''}}>{{$item->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="unit_id">Product Unit</label>
                                    <select name="unit_id" class="form-control">
                                        <option value="" selected disabled>Select</option>
                                        @foreach($unit as $item)
                                    <option value="{{$item->id}}" {{$item->id==$product->unit_id ? 'selected' : ''}}>{{$item->name}}</option>
                                    @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Approx Selling Price Per Quantity*</label>
                                    <input type="number" name="selling_price" id="reference" class="form-control" placeholder="Enter selling price" value="{{$product->selling_price}}" required="">
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Description</label>
                                    <textarea name="description" id="reference" class="form-control" placeholder="Enter Description" required="" cols="5" rows="5">{{$product->description}}</textarea>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary text-white">Update Product</button>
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
