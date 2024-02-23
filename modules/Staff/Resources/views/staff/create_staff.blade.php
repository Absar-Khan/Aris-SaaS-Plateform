@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Create Staff') }}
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
                                <a href="{{ route('staff.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="Name" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" id="email" class="form-control"
                                        placeholder="Email" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="phone">Phone</label>
                                    <input type="number" name="phone" id="phone" class="form-control"
                                        placeholder="Phone" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="address">Address</label>
                                    <input type="text" name="address" id="address" class="form-control"
                                        placeholder="Address" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="receivable_amount">Receivable Amount</label>
                                    <input type="number" name="receivable_amount" id="receivable_amount"
                                        class="form-control" placeholder="Receivable Amount" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="description">Description</label>
                                    <input type="text" name="description" id="description" class="form-control"
                                        placeholder="Description" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="image">Image</label>
                                    <input type="file" name="image" id="image" class="form-control" required>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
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
