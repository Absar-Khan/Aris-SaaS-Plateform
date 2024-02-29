@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container-fluid mt--7">

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header bg-info text-white text-center">
                        <h5 class="mb-0">Food Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Food Name:</th>
                                        <td>{{ $food->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Purchase Unit:</th>
                                        <td>{{ $food->unit->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Note:</th>
                                        <td>{{ $food->description }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card" style="height: 267px;">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    @if ($foodpurchase)
                                        @foreach ($foodpurchase as $item)
                                            <tr>
                                                <td><strong>Food Purchased:</strong></td>
                                                <td>{{ $item->total }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Food Distributed:</strong></td>
                                                <td>{{ $item->distributed }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Wasted:</strong></td>
                                                <td>{{ $item->wasted }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>In stock:</strong></td>
                                                <td>{{ $item->instock }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mt-5">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Assign Batch Lists</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Food Name</th>
                                    <th>Shed</th>
                                    <th>Batch</th>
                                    <th>Everyday Demand</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($batch))
                                    @foreach ($batch as $item)
                                        <tr>
                                            <td>{{ $item->foodlist->name ?? '' }}</td>
                                            <td>{{ optional($item->shedassign->shed)->title ?? '' }}</td>
                                            <td>{{ optional($item->shedassign)->batch_title ?? '' }}</td>
                                            <td>{{ $item->demand }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>
                                                <a class="btn btn-warning btn-sm"
                                                    href="{{ route('food.editbatch', $item->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $item->id }}">
                                                    <i class="fas fa-trash"></i>
                                                    Delete</a>
                                            </td>

                                        </tr>

                                        <div class="modal fade" id="confirmDeleteModal_{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('food.deletebatch', $item->id) }}" method="POST">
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
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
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
@endsection
