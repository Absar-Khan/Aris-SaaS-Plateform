@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Livestock Purchase') }}
@endsection

<style>
    .btn-danger {
        color: white;
    }
</style>


@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-4">
            <div class="col">
                <!-- Order Cards -->
                <div class="row">
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Livestock Purchase List</h3>
                            </div>

                            <div class="col-6 text-right">
                                <a href="{{ route('livestock-purchase.create') }}" class="btn btn-sm btn-primary">
                                    Add new Livestock
                                </a>
                                <a href="#" class="btn btn-sm btn-info" data-toggle="modal"
                                    data-target="#livestockModal">
                                    Assign to Shed
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Purchase Bill</th>
                                    <th>Purchase Date</th>
                                    <th>Supplier</th>
                                    <th>Total purchased (P)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($livestock_purchases))
                                    @foreach ($livestock_purchases as $purchase)
                                        <tr>
                                            <td>{{ $purchase->id }}</td>
                                            <td>{{ $purchase->bill_no }}</td>
                                            <td>{{ \Carbon\Carbon::parse($purchase->purchased_date)->format('d/m/Y')}}</td>
                                            <td>{{ optional($purchase->suppliers)->name }}</td>
                                            <td>{{ $purchase->total }}</td>

                                            <td>
                                                <button class="btn btn-info btn-sm btn-addvariant"
                                                    data-id="{{ $purchase->id }}">Invoice</button>
                                                    <a href="{{ route('livestock-purchase.edit', $purchase->id) }}"
                                                        class="btn btn-warning btn-sm">Edit</a>
                                                        <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal_{{ $purchase->id }}">Delete</a>
                                                </td>

                                                <div class="modal fade" id="confirmDeleteModal_{{ $purchase->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('livestock-purchase.destroy', $purchase->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                                        Confirm Delete
                                                                    </h5>
                                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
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
                                                                    <button type="submit"
                                                                        class="btn btn-danger">Delete</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                        </tr>
                                    @endforeach
                                @endif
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
                                            href="http://127.0.0.1:8000/expenses/expenses?page=2">2</a></li>


                                    <li class="page-item">
                                        <a class="page-link" href="http://127.0.0.1:8000/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Livestock Modal -->
    <div class="modal fade" id="livestockModal" tabindex="-1" role="dialog" aria-labelledby="livestockModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="livestockModalLabel">Add new Livestock</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('live-stock.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="livestockName">Name:</label>
                            <input type="text" class="form-control" name="name" id="livestockName"
                                placeholder="Enter Name">
                        </div>
                        <div class="form-group">
                            <label for="livestockDescription">Description:</label>
                            <textarea class="form-control" id="livestockDescription" name="description"
                                placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Livestock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Livestock Modal -->
    <div class="modal fade" id="livestockEditModal" tabindex="-1" role="dialog"
        aria-labelledby="livestockEditModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="livestockEditModalLabel">Edit Livestock</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editLivestockForm" action="{{ route('live-stock.update') }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="id" id="livestockEditId">

                        <div class="form-group">
                            <label for="livestockEditName">Name:</label>
                            <input type="text" class="form-control" name="name" id="livestockEditName"
                                placeholder="Enter Name">
                        </div>
                        <div class="form-group">
                            <label for="livestockEditDescription">Description:</label>
                            <textarea class="form-control" id="livestockEditDescription" name="description"
                                placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Livestock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Variant Modal -->
    <div class="modal fade" id="variantModal" tabindex="-1" role="dialog"
        aria-labelledby="variantModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="variantModalLabel">Edit Livestock</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editLivestockForm" action="{{ route('livestock-variant.save') }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="id" id="livestockVariantId">
                        <div class="col-xs-12">
                            <table class="table table-striped table-hover table-bordered">
                                <tbody>
                                    <tr>
                                        <td width="50%">Livestock Name: </td>
                                        <td width="50%">
                                            <input type="text" class="form-control" name="name" id="livestockVariantName" readonly>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group">
                            <label for="livestockEditName">Title:</label>
                            <input type="text" class="form-control" name="title"
                                placeholder="Enter Title">
                        </div>
                        <div class="form-group">
                            <label for="livestockEditDescription">Description:</label>
                            <textarea class="form-control" name="description"
                                placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Variant</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        $('.btn-edit').click(function() {
            var livestockId = $(this).data('id');

            $.ajax({
                url: '/live-stock/edit/' + livestockId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#livestockEditId').val(data.id);
                    $('#livestockEditName').val(data.name);
                    $('#livestockEditDescription').val(data.description);

                    $('#livestockEditModal').modal('show');
                },
                error: function(error) {
                    console.log('Error fetching Livestock data: ' + JSON.stringify(error));
                }
            });
        });
    });

    $(document).ready(function () {
    $('.btn-addvariant').click(function () {
        var livestockId = $(this).data('id');
        $.ajax({
            url: '/livestock-variant/create/' + livestockId,
            type: 'GET',
            dataType: 'json', // Change the dataType to 'json'
            success: function (data) {
                $('#livestockVariantId').val(data.id);
                $('#livestockVariantName').val(data.name);

                // Open the modal
                $('#variantModal').modal('show');
            },
            error: function (error) {
                console.log('Error fetching data: ' + JSON.stringify(error));
            }
        });
    });
});


</script>


