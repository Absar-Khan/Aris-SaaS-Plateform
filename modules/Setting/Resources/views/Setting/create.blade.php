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
                                <h3 class="mb-0">Settings</h3>
                            </div>

                            {{-- <div class="col-4 text-right">
                                    <a href=""
                                        class="btn btn-sm btn-primary">Back</a>
                                </div> --}}
                        </div>
                    </div>

                    <div class="col-12">
                    </div>
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="card-body">
                        <form action="{{ route('setting.store', $find->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-4">
                                    <label class="form-control-label" for="name">System Name</label>
                                    <input step=".01" type="text" name="name" id="name"
                                        class="form-control form-control   " placeholder="System name"
                                        value="{{ optional($find)->name }}" required="">
                                </div>
                                <div id="form-group-amount" class="form-group col-md-4">
                                    <label class="form-control-label" for="amount">Currency</label>
                                    <input step=".01" type="text" name="currency" id="amount"
                                        class="form-control form-control   " placeholder="Currency"
                                        value="{{ optional($find)->currency }}" required="" fdprocessedid="5dojqk">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Title</label>
                                    <input step=".01" type="text" name="title" id="reference"
                                        class="form-control form-control   " placeholder="Title"
                                        value="{{ optional($find)->title }}" required="" fdprocessedid="ikjs6">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">LiveStock Unit</label>
                                    <input step=".01" type="text" name="unit" id="reference"
                                        class="form-control form-control   " placeholder="LiveStock Unit"
                                        value="{{ optional($find)->unit }}" required="" fdprocessedid="ikjs6">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Address</label>
                                    <input step=".01" type="text" name="address" id=""
                                        class="form-control form-control   " placeholder="Address"
                                        value="{{ optional($find)->address }}" required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Date Format</label>
                                    <input step=".01" type="date" name="date" id="reference"
                                        class="form-control form-control   " placeholder="Date Format"
                                        value="{{ optional($find)->date }}" required="" fdprocessedid="ikjs6">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Phone</label>
                                    <input step=".01" type="number" name="phone" id="reference"
                                        class="form-control form-control   " placeholder="phone"
                                        value="{{ optional($find)->phone }}" required="" fdprocessedid="ikjs6">
                                </div>

                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Login Title</label>
                                    <input step=".01" type="text" name="login_title" id="reference"
                                        class="form-control form-control   " placeholder="Login Title"
                                        value="{{ optional($find)->login }}" required="" fdprocessedid="ikjs6">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">E-mail</label>
                                    <input step=".01" type="email" name="email" id="reference"
                                        class="form-control form-control   " placeholder="description"
                                        value="{{ optional($find)->email }}" required="" fdprocessedid="ikjs6">
                                </div>

                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Image</label>
                                    <input step=".01" type="file" name="image" id="reference"
                                        class="form-control form-control   " placeholder="image" value=""
                                        required="" fdprocessedid="ikjs6">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" fdprocessedid="06va5">Save Changes</button>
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
