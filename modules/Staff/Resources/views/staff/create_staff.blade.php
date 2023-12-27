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
                                    <h3 class="mb-0">New Staff</h3>
                                </div>

                                <div class="col-4 text-right">
                                    <a href="{{route('staff.index')}}"
                                        class="btn btn-sm btn-primary">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="card-body">
                            <form action="{{route('staff.store')}}" method="POST"
                                enctype="multipart/form-data">
                               @csrf
                                <div class="row">
                                    <div id="form-group-date" class="form-group col-md-4">
                                        <label class="form-control-label" for="date">Name</label>
                                        <input step=".01" type="text" name="name" id="date"
                                            class="form-control form-control   " placeholder="name" value=""
                                            required="">
                                    </div>
                                    <div id="form-group-amount" class="form-group col-md-4">
                                        <label class="form-control-label" for="amount">Email</label>
                                        <input step=".01" type="text" name="email" id="amount"
                                            class="form-control form-control   " placeholder="email" value="" required=""
                                            fdprocessedid="5dojqk">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Phone</label>
                                        <input step=".01" type="number" name="phone" id="reference"
                                            class="form-control form-control   " placeholder="phone" value=""
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Address</label>
                                        <input step=".01" type="text" name="address" id="reference"
                                            class="form-control form-control   " placeholder="address" value=""
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Receivable Amount</label>
                                        <input step=".01" type="number" name="receivable_amount" id="reference"
                                            class="form-control form-control   " placeholder="Receivable Amount" value=""
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Description</label>
                                        <input step=".01" type="text" name="description" id="reference"
                                            class="form-control form-control   " placeholder="description" value=""
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                    
                                    <div id="form-group-reference" class="form-group col-md-4">
                                        <label class="form-control-label" for="reference">Image</label>
                                        <input step=".01" type="file" name="image" id="reference"
                                            class="form-control form-control   " placeholder="image" value=""
                                            required="" fdprocessedid="ikjs6">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" fdprocessedid="06va5">Insert</button>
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