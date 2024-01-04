@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--8">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Food Stock and Supplied to Shed</h3>
                            </div>
                        </div>
                        <a href="{{ route('purchase.view') }}"><button class="btn btn-primary mt-3">Add New
                                Purchase</button></a>
                        <button class="btn btn-secondary mt-3">Stock Report</button>
                        {{-- <a href="{{ route('setting.unit.create') }}"><button class="btn btn-success mt-3">Product Unit Setup</button></a> --}}
                    </div>
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Sl.No.</th>
                                <th>Food Name</th>
                                <th>Assigned Shed and Batch</th>
                                <th>Total Purchased</th>
                                <th>Distribute</th>
                                <th>Total Wasted</th>
                                <th>In Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($foodlists as $food)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $food->foodlist->name }}</td>
                                    <td>.....</td>
                                    <td>{{ $food->total }}</td>
                                    <td>.....</td>
                                    <td>.....</td>
                                    <td>.....</td>
                                    {{-- <td>{{ $food->batch }}</td> --}}
                                    <td>
                                        <button type="button" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;"
    data-toggle="modal" data-target=".bd-example-modal-lg_{{ $food->id }}">Distribute Food</button>

                                        <a href="{{ route('stock.view') }}"><button class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Distribute Reports</button></a>
                                        <button class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Wasted Food</button>
                                        <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Wasted Reports</button>
                                    </td>
                                </tr>


                    </div>
                @empty
                    @endforelse
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    </div>
    </div>
                         <!-- Large modal -->
<div class="modal fade bd-example-modal-lg_{{ $food->id }}" id="Modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">Food Name</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">Quantity</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">{{ $food->foodlist->name }}</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">{{-- value from in stock --}}</label>
                </div>
            </div>

            <!-- Table section -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>Everyday Need</th>
                                <th>Distribute</th>
                                <th>Note</th>
                                <th>Don't want to feed Now?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>.........</td>
                                <td>.........</td>
                                <td>.........</td>
                                <td>
                                    <form action="" method="post">
                                        <input type="text" class="form-control">
                                </td>
                                <td><input type="text" class="form-control"></td>
                                <td>
                                    <button class="btn btn-danger">Remove</button>
                                </td>

                            </tr>

                        </tbody>
                    </table>
                    <div class="row mt-3">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success" style="margin-left: 700px;">Submit</button>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- End of Table section -->

        </div>
    </div>
</div>
    {{-- <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script> --}}
@endsection
