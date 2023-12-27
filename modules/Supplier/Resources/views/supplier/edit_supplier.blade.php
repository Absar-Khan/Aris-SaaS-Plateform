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
                                    <h3 class="mb-0">New Supplier</h3>
                                </div>

                                <div class="col-4 text-right">
                                    <a href="{{ route('supplier.index')}}" class="btn btn-sm btn-primary">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="card-body">
                            <form action="{{route('supplier.update',$sup->id)}}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="dBPsKwEeOdSZQr77Gn3nbmG7DpGOEK2amN2TJC1h">
                                <div class="row">
                                    <div id="form-group-date" class="form-group col-md-4">
                                        <label class="form-control-label" for="name">Name</label>
                                        <input step=".01" type="text" name="name" id="date"
                                            class="form-control form-control   " placeholder="Name" value="{{old('name',$sup->name)}}"
                                            required="">
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-4">
                                        <label class="form-control-label" for="email">Email</label>
                                        <input step=".01" type="text" name="email" id="email"
                                            class="form-control form-control   " placeholder="email" value="{{old('email',$sup->email)}}"
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="phone">Phone</label>
                                        <input step=".01" type="number" name="phone" id="reference"
                                            class="form-control form-control   " placeholder="Reference" value="{{old('phone',$sup->phone)}}"
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="address">Address</label>
                                        <input step=".01" type="text" name="address" id="reference"
                                            class="form-control form-control   " placeholder="address" value="{{old('address',$sup->address)}}"
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-8">
                                        <label class="form-control-label" for="description">Description</label>
                                        <input step=".01" type="text" name="description" id="reference"
                                            class="form-control form-control   " placeholder="description" value="{{old('description',$sup->description)}}"
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="image">Old Image</label>
                                        <div class="mb-2">
                                         <img width="50px;" height="50px;" src="/photos/{{$sup->image}}" class="img-thumbnail" alt="Old Image">
                                        </div>
                                    </div>
                                    
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="image">Image</label>
                                        <input step=".01" type="file" name="image" id="reference"
                                            class="form-control form-control   " placeholder="image" value="{{old('image',$sup->image)}}"
                                            required="">
                                    </div>
                                    
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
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