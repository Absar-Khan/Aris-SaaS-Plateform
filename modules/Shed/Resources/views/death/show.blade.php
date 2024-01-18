@extends('layouts.app', ['title' => __('Shed Wise Livestock Death')])

@section('admin_title')
    {{ __('Shed Wise Livestock Death') }}
@endsection

<style>
    .bg-success-light {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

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
                    {{-- <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Livestock List</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="#" class="btn btn-sm btn-primary" data-toggle="modal"
                                    data-target="#livestockModal">
                                    Add new Livestock
                                </a>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Assigned Date</th>
                                    <th>Batch</th>
                                    <th>Livestock Name</th>
                                    <th>Variant Name</th>
                                    <th>Livestock Quantity (Pcs)</th>
                                    <th>Sold (pcs)</th>
                                    <th>Death (Pcs)</th>
                                    <th>Available Quantity (Pcs)</th>
                                    {{-- <th>Date/Quantity/Actions</th> --}}
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tbody>
                                    @if (isset($deaths))
                                        @foreach ($deaths as $death)
                                            <tr>
                                                <td>{{ $death->id }}</td>
                                                <td>{{ $death->assigned_date }}</td>
                                                <td>{!! '<strong>' . $death->batch_no . ':</strong>' . $death->batch_title !!}</td>
                                                <td>{{ $death->variant->title }}</td>
                                                <td>{{ $death->livestock->name }}</td>
                                                <td>{{ $death->assigned_quantity }}</td>
                                                <td>{{ $death->sale_quantity }}</td>
                                                <td>{{ $death->death_quantity }}</td>
                                                <td>{{ $death->instock_quantity }}</td>
                                                <td class="table_text_middle ">
                                                    <span class="button bg-success-light">{{ $death->batch_no }}</span>
                                                </td>

                                                <td>
                                                    <a href="{{ route('shed.death.show', $death->id) }}">
                                                        <button class="btn btn-info btn-sm">View Details</button>
                                                    </a>

                                                    <!-- Edit shed_assign Modal -->
                                                    <div class="modal fade" id="Editshed_assignModal_{{ $death->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="Editshed_assignModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="Editshed_assignModalLabel">
                                                                        Update shed_assign
                                                                    </h5>
                                                                    <button type="button" class="close"
                                                                        data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                {{-- <div class="modal-body">
                                                                    <form action="{{ route('shed_assign.update', $shed_assign->id) }}" method="post">
                                                                        @csrf
                                                                        <div class="form-group">
                                                                            <label for="livestockName">shed_assign Title:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="title" id="shed_assignTitle"
                                                                                placeholder="Enter Title" value="{{ $shed_assign->title }}">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="livestockName">shed_assign No:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="shed_assign_no" id="shed_assignNo"
                                                                                placeholder="Enter No" value="{{ $shed_assign->title }}">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label
                                                                                for="livestockDescription">Description:</label>
                                                                            <textarea class="form-control" id="shed_assignDescription" name="description" placeholder="Enter Description">{{ $shed_assign->description }}</textarea>
                                                                        </div>
                                                                        <button type="submit" class="btn btn-primary">Update
                                                                            shed_assign</button>
                                                                    </form>
                                                                </div> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </tbody>
                        </table>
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
                            <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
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
                            <textarea class="form-control" id="livestockEditDescription" name="description" placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Livestock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Variant Modal -->
    <div class="modal fade" id="variantModal" tabindex="-1" role="dialog" aria-labelledby="variantModalLabel"
        aria-hidden="true">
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
                                            <input type="text" class="form-control" name="name"
                                                id="livestockVariantName" readonly>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group">
                            <label for="livestockEditName">Title:</label>
                            <input type="text" class="form-control" name="title" placeholder="Enter Title">
                        </div>
                        <div class="form-group">
                            <label for="livestockEditDescription">Description:</label>
                            <textarea class="form-control" name="description" placeholder="Enter Description"></textarea>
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

    $(document).ready(function() {
        $('.btn-addvariant').click(function() {
            var livestockId = $(this).data('id');
            $.ajax({
                url: '/livestock-variant/create/' + livestockId,
                type: 'GET',
                dataType: 'json', // Change the dataType to 'json'
                success: function(data) {
                    $('#livestockVariantId').val(data.id);
                    $('#livestockVariantName').val(data.name);

                    // Open the modal
                    $('#variantModal').modal('show');
                },
                error: function(error) {
                    console.log('Error fetching data: ' + JSON.stringify(error));
                }
            });
        });
    });
</script>
