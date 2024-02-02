@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <h3 class="mb-0">Assign product Lists</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a class="btn btn-primary btn-sm" href="{{ route('production.index') }}">Product Category
                                    List</a>
                            </div>
                            <div class="col-3 text-right">
                                <a class="btn btn-success btn-sm" href="{{ route('productionlist.assignlist') }}">Product
                                    Sale List</a>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Shed</th>
                                    <th>Batch</th>
                                    <th>In Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assign as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->shedassign->shed->title }}</td>
                                        <td>{{ $item->shedassign->batch_title }}</td>
                                        <td>{{ $item->total }}</td>
                                        <td>
                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.25em;">
                                                <div style="display:grid; grid-template-columns: 1fr;">
                                                    <a class="btn btn-block btn-primary btn-sm text-white"
                                                        style="height: 30px;" data-bs-toggle="modal"
                                                        data-bs-target="#AddStockModal_{{ $item->id }}">Add Stock</a>
                                                    <a class="btn btn-block btn-info btn-sm"
                                                        href="{{ route('productionlist.stockdetail', $item->id) }}">
                                                        <i class="fa fa-eye"></i>
                                                        ViewStock</a>
                                                </div>
                                                <div style="display:grid; grid-template-columns:1fr; ">
                                                    {{-- <a class="btn btn-block btn-danger btn-sm text-white"
                                                        style="height: 30px;" data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal_">Delete</a> --}}
                                                        <a class="btn btn-block btn-success btn-sm text-white"
                                                        style="height: 30px;" data-bs-toggle="modal"
                                                        data-bs-target="#AddWasteModal_{{ $item->id }}">Add Waste</a>
                                                        <a class="btn btn-block btn-warning btn-sm" href="{{route('productionlist.wastedetail',$item->id)}}">
                                                            <i class="fa fa-eye"></i>
                                                            ViewWaste</a>

                                                </div>

                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Add Stock Model --}}

                                    <div class="modal fade" id="AddStockModal_{{ $item->id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="AddUnitModalLabel">Add Stock</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('productionlist.addstock') }}" method="post">
                                                        <input type="hidden" name="assignproduct_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->product->id }}">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Product Name:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        value="{{ $item->product->name }}" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Category:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->product->productioncategory->name }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Shed:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->shedassign->shed->title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Batch:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->shedassign->batch_title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Production Quantity:</label>
                                                                    <input type="number" min="0"
                                                                        class="form-control" name="production_quantity"
                                                                        id="livestockName" placeholder="Enter Name"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Production Unit:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->product->unit->name }}" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Production Date:</label>
                                                                    <input type="date" class="form-control"
                                                                        name="date" id="livestockName"
                                                                        placeholder="Enter Name" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="livestockDescription">Description:</label>
                                                                    <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"
                                                                        rows="5"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Add Stock</button>
                                                </div>


                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Add Waste Model --}}
                                    <div class="modal fade" id="AddWasteModal_{{ $item->id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="AddUnitModalLabel">Add Waste Quantity</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('productionlist.addwaste') }}" method="post">
                                                        <input type="hidden" name="assignproduct_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->product->id }}">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Product Name:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        value="{{ $item->product->name }}" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Category:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->product->productioncategory->name }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Shed:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->shedassign->shed->title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Batch:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ $item->shedassign->batch_title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Product In Stock:</label>
                                                                    <input type="number" min="0"
                                                                        class="form-control" name="production_quantity"
                                                                        id="livestockName" placeholder="Enter Name"
                                                                        value="{{$item->quantity}}" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Wasted Quantity:</label>
                                                                    <input type="number" min="0" class="form-control"
                                                                        name="wasted_quantity" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Production Date:</label>
                                                                    <input type="date" class="form-control"
                                                                        name="wasted_date" id="livestockName"
                                                                        placeholder="Enter Name" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="livestockDescription">Description:</label>
                                                                    <textarea class="form-control" id="livestockDescription" name="note" placeholder="Enter Description"
                                                                        rows="5"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Add Waste</button>
                                                </div>


                                                </form>
                                            </div>
                                        </div>
                                    </div>
                    </div>
                    @endforeach
                    </tbody>
                    </table>
                </div>
                <div class="card-footer py-4">
                    <nav class="d-flex justify-content-end" aria-label="...">
                        <nav>
                            <ul class="pagination">

                                <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                    <span class="page-link" aria-hidden="true">‹</span>
                                </li>

                                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                                <li class="page-item"><a class="page-link"
                                        href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                <li class="page-item">
                                    <a class="page-link" href="http://agris.test/expenses/expenses?page=2" rel="next"
                                        aria-label="pagination.next">›</a>
                                </li>
                            </ul>
                        </nav>

                    </nav>
                </div>
            </div>
        </div>



        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <h3 class="mb-0">product List</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('productionlist.create') }}">Add new
                                Product</a>
                        </div>
                        <div class="col-4 text-right">
                            <a class="btn btn-success btn-sm" href="{{ route('productionlist.sale') }}">Product
                                Sale</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>Name</th>
                                <th>Product category</th>
                                <th>Product unit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($product as $items)
                                <tr>
                                    <td>{{ $items->name }}</td>
                                    <td>{{ $items->productioncategory->name }}</td>
                                    <td>{{ $items->unit->name }}</td>
                                    <td>
                                        <a class="btn btn-warning btn-sm"
                                            href="{{ route('productionlist.edit', $items->id) }}">Edit</a>
                                        <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal_{{ $items->id }}">Delete</a>
                                        <a class="btn btn-primary btn-sm"
                                            href="{{ route('productionlist.assignproduct', $items->id) }}">Assign
                                            Product</a>
                                        <a class="btn btn-success btn-sm"
                                            href="{{ route('productionlist.detail', $items->id) }}">Details</a>
                                    </td>
                                </tr>
                                <div class="modal fade" id="confirmDeleteModal_{{ $items->id }}" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('productionlist.destroy', $items->id) }}" method="POST">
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

                        </tbody>
                    </table>
                </div>
                <div class="card-footer py-4">
                    <nav class="d-flex justify-content-end" aria-label="...">
                        <nav>
                            <ul class="pagination">

                                <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                    <span class="page-link" aria-hidden="true">‹</span>
                                </li>

                                <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                </li>
                                <li class="page-item"><a class="page-link"
                                        href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                <li class="page-item">
                                    <a class="page-link" href="http://agris.test/expenses/expenses?page=2" rel="next"
                                        aria-label="pagination.next">›</a>
                                </li>
                            </ul>
                        </nav>

                    </nav>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
