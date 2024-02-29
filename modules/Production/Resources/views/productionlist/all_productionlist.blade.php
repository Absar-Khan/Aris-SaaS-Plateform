@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Production') }}
@endsection

<style>
    .swal2-container {
        z-index: 100005 !important;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-md-6 col-sm-12 mb-md-0 mb-2">
                                <h3 class="mb-0">Assign Products Lists</h3>
                            </div>
                            <div class="col-md-3 col-sm-6 text-md-right">
                                <a class="btn btn-primary btn-sm me-2" href="{{ route('production.index') }}">
                                    <i class="fas fa-list"></i> Product Category List
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 text-md-right">
                                <a class="btn btn-success btn-sm" href="{{ route('productionlist.assignlist') }}">
                                    <i class="fas fa-shopping-bag"></i> Product Sale List
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Shed</th>
                                    <th>Batch</th>
                                    <th>Total</th>
                                    <th>In Stock</th>
                                    <th>Wasted</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assign as $item)
                                    <tr>
                                        <td>{{ $item->product->name ?? '' }}</td>
                                        <td>{{ optional($item->shedassign->shed)->title ?? '' }}</td>
                                        <td>{{ optional($item->shedassign)->batch_title ?? '' }}</td>
                                        <td>{{ $item->instock ?? '' }}</td>
                                        <td>{{ $item->total ?? '' }}</td>
                                        <td>{{ $item->totalwaste ?? '' }}</td>
                                        <td
                                            style="{{ $item->instock == $item->totalwaste ? 'color: green;' : 'color: red;' }}">
                                            {{ $item->instock == $item->totalwaste ? 'Done' : 'Pending' }}
                                        </td>

                                        <td>
                                            <a class="btn btn-primary btn-sm text-white" style="height: 30px;"
                                                data-bs-toggle="modal" data-bs-target="#AddStockModal_{{ $item->id }}">
                                                <i class="fas fa-plus-circle"></i>Add Stock</a>
                                            <a class="btn btn-info btn-sm"
                                                href="{{ route('productionlist.stockdetail', $item->id) }}"><i
                                                    class="fa fa-eye"></i> View Stock</a>
                                            @if ($item->instock != $item->totalwaste)
                                                <a class="btn btn-success btn-sm text-white" style="height: 30px;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#AddWasteModal_{{ $item->id }}">
                                                    <i class="fas fa-plus-circle"></i>Add Waste</a>
                                            @endif
                                            <a class="btn btn-warning btn-sm"
                                                href="{{ route('productionlist.wastedetail', $item->id) }}"><i
                                                    class="fa fa-eye"></i> View Waste</a>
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
                                                            value="{{ optional($item->product)->id }}">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Product Name:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        value="{{ optional($item->product)->name }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Category:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ optional($item->product->productioncategory)->name }}"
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
                                                                        value="{{ optional($item->shedassign->shed)->title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Batch:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ optional($item->shedassign)->batch_title }}"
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
                                                                        value="{{ optional($item->product->unit)->name }}"
                                                                        readonly>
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
                                                            value="{{ optional($item->product)->id }}">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Product Name:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        value="{{ optional($item->product)->name }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Category:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ optional($item->product->productioncategory)->name }}"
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
                                                                        value="{{ optional($item->shedassign->shed)->title }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Batch:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="name" id="livestockName"
                                                                        placeholder="Enter Name"
                                                                        value="{{ optional($item->shedassign)->batch_title }}"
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
                                                                        id="livestockName" placeholder="Enter Quantity"
                                                                        value="{{ $item->quantity }}" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Wasted Quantity:</label>
                                                                    <input type="number" min="0"
                                                                        class="form-control" name="wasted_quantity"
                                                                        id="wastedQuantity" placeholder="Enter Quantity"
                                                                        data-available-quantity={{ $item->quantity }}>
                                                                    <small id="wastedQuantityHelp"
                                                                        class="form-text text-muted">Available stock:
                                                                        {{ $item->quantity }}</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="livestockName">Production Date:</label>
                                                                    <input type="date" class="form-control"
                                                                        name="wasted_date" id="livestockName"
                                                                        placeholder="Enter Date" value="">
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
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-md-4 col-sm-12 mb-md-0 mb-2">
                            <h3 class="mb-0">Product List</h3>
                        </div>
                        <div class="col-md-4 col-sm-6 text-md-right">
                            <a class="btn btn-primary btn-sm me-2" href="{{ route('productionlist.create') }}">
                                <i class="fas fa-plus-circle me-1"></i> Add New Product
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6 text-md-right">
                            <a class="btn btn-success btn-sm" href="{{ route('productionlist.sale') }}">
                                <i class="fas fa-shopping-cart me-1"></i> Product Sale
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th>Name</th>
                                <th>Product Category</th>
                                <th>Product Unit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($product)
                                @foreach ($product as $items)
                                    <tr>
                                        <td>{{ $items->name }}</td>
                                        <td>{{ optional($items->productioncategory)->name }}</td>
                                        <td>{{ optional($items->unit)->name }}</td>
                                        <td>
                                            <a class="btn btn-warning btn-sm"
                                                href="{{ route('productionlist.product_edit', $items->id) }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal_{{ $items->id }}">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                            <a class="btn btn-primary btn-sm"
                                                href="{{ route('productionlist.assignproduct', $items->id) }}">
                                                <i class="fas fa-plus-circle"></i> Assign Product
                                            </a>
                                            <a class="btn btn-success btn-sm"
                                                href="{{ route('productionlist.detail', $items->id) }}">
                                                <i class="fas fa-info-circle"></i> Details
                                            </a>
                                        </td>
                                    </tr>
                                    {{-- Confirm Delete Modal --}}
                                    <div class="modal fade" id="confirmDeleteModal_{{ $items->id }}" tabindex="-1"
                                        aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('productionlist.destroy', $items->id) }}"
                                                method="POST">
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
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const wastedQuantityInputs = document.querySelectorAll("[name='wasted_quantity']");

            wastedQuantityInputs.forEach(wastedQuantityInput => {
                wastedQuantityInput.addEventListener("input", function() {
                    const enteredQuantity = parseInt(wastedQuantityInput.value) || 0;
                    const availableQuantity = parseInt(wastedQuantityInput.getAttribute(
                        "data-available-quantity")) || 0;

                    if (enteredQuantity > availableQuantity) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Warning...',
                            text: 'Please enter a valid value.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK',
                            customClass: {
                                container: 'my-swal',
                            },
                            onOpen: () => {
                                document.querySelector('.my-swal .swal2-popup').style
                                    .zIndex = 9999;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                wastedQuantityInput.value = availableQuantity;
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
