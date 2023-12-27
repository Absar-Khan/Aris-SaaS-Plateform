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
                                    <a href="{{ route('supplier.index')}}"
                                        class="btn btn-sm btn-primary">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="card-body">
                            <form action="{{route('supplier.store')}}" method="POST"
                                enctype="multipart/form-data"
                                @csrf
                                <div class="row">
                                    <div id="form-group-date" class="form-group col-md-4">
                                        <label class="form-control-label" for="name">Name</label>
                                        <input step=".01" type="text" name="name" id="date"
                                            class="form-control form-control   " placeholder="Name" value=""
                                            required="">
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-4">
                                        <label class="form-control-label" for="email">Email</label>
                                        <input step=".01" type="text" name="email" id="email"
                                            class="form-control form-control   " placeholder="email" value="" required="">
                                    </div>
                                    <div id="form-group-phone" class="form-group col-md-4">
                                        <label class="form-control-label" for="phone">Phone</label>
                                        <input step=".01" type="number" name="phone" id="phone"
                                            class="form-control form-control   " placeholder="phone" value=""
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="address">Address</label>
                                        <input step=".01" type="text" name="address" id="address"
                                            class="form-control form-control   " placeholder="address" value=""
                                            required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-8">
                                        <label class="form-control-label" for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control form-control" placeholder="Description" required=""></textarea>
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="image">Image</label>
                                        <input step=".01" type="file" name="image" id="image"
                                            class="form-control form-control   " placeholder="image" value=""
                                            required="">
                                    </div>

                                </div>
                                <button type="submit" class="btn btn-primary">Insert</button>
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