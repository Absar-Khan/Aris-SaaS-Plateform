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
                    <div class="card-header border-0 text-center">
                        <div class="row align-items-center">
                            <div class="col-8 ">
                            </div>
                        </div>
                        <h3 class="mb-0">Food Details</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Total Food Quantity</th>
                                <th>Distributed Quantity</th>
                                <th>Wasted Quantity</th>
                                <th>In stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $food->foodlist->name . ' ' . $food->quantity }}</td>
                                <td>{{ $distribute }}</td>
                                <td>{{ $food->total }}</td>
                                @php
                                $total=0;
                                    $total = $distribute - $food->total;
                                @endphp
                                <td>{{ $total }}</td>
                            </tr>
                    </div>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Table section -->
    <div class="row mt-3">

        <div class="col-md-12">
            @if (session()->has('success'))
                <div class="alert alert-danger">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>SL.No.</th>
                        <th>Date</th>
                        <th>Shed</th>
                        <th>Batch</th>
                        <th>To be delivered</th>
                        <th>Distributed Quantity</th>
                        <th>Description</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fooddistribute as $key)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $key->foodlist->name }}</td>
                            <td>{{ $key->shedassign->shed->title }}</td>
                            <td>{{ $key->shedassign->batch_title }}</td>
                            <td>{{ $key->assignbatch->demand }}</td>
                            <td>{{ $key->distribute }}</td>
                            <td>{{ $key->note }}</td>
                            <td>
                                <button type="button" class="btn btn-secondary" data-toggle="modal"
                                    data-target=".bd-example-modal-lg_{{ $key->id }}">Edit Food</button>
                                <button class="btn btn-danger" data-toggle="modal"
                                    data-target="#DeleteFoodModal">Delete</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="DeleteFoodModal" tabindex="-1"
                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('stock.delete', $key->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                Confirm Delete
                                            </h5>
                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete this
                                            data?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                    @endforelse

                </tbody>
            </table>

            </form>
        </div>
    </div>
    <!-- End of Table section -->

    </div>
    </div>
    </div>
    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    </div>
    @foreach ($fooddistribute as $key)
        <div class="modal fade bd-example-modal-lg_{{ $key->id }}" id="Modal" tabindex="-1" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                            <label for="foodName" class="text-success">{{ $key->foodlist?->name }}</label>
                        </div>
                        <div class="col-md-5">
                            <label for="quantity" class="text-success">{{ $key?->shedassign->assigned_quantity }}</label>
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
                                    <tr id="row_{{ $key->id }}">
                                        <td>{{ $key->shedassign->shed?->title }}</td>
                                        <td>{{ $key->shedassign?->batch_title }}</td>
                                        <td>{{ $key?->assignbatch->demand }}</td>
                                        <td>
                                            <form action="{{ route('stock.update', $key->id) }}" method="post">
                                                @csrf
                                                @method('put')
                                                <input type="text" class="form-control" value="{{ $key?->distribute }}"
                                                    name="distribute">
                                        </td>
                                        <td><input type="text" class="form-control" value="{{ $key?->note }}"
                                                name="note"></td>
                                        <td>
                                            <button onclick="removeRow('{{ $key->id }}')"
                                                class="btn btn-danger">Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row mt-3">
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-success"
                                        style="margin-left: 700px;">Update</button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                    <!-- End of Table section -->
                </div>
            </div>
        </div>


    @endforeach
    <script>
        function removeRow(rowId) {
            var row = document.getElementById('row_' + rowId);
            row.parentNode.removeChild(row);
        }
    </script>
@endsection
