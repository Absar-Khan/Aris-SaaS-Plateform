@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('View Vaccination Assign') }}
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
                <div class="container mt-5">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header text-center">
                                    <strong>Vaccine Details</strong>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td class="table__column_width"><strong>Vaccine Id</strong></td>
                                                <td class="table__column_width">{{ $vaccine->id ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="table__column_width"><strong>Vaccine Name</strong></td>
                                                <td class="table__column_width">{{ $vaccine->name ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="table__column_width"><strong>Vaccine Created at</strong></td>
                                                <td class="table__column_width">{{ $vaccine->created_at->format('Y, M d') ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="table__column_width"><strong>Note</strong></td>
                                                <td class="table__column_width">{{ $vaccine->description ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="table__column_width"><strong>Vaccine Unit</strong></td>
                                                <td class="table__column_width">{{ $vaccine->unit->name ?? '' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">View Vaccination Assign </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Date</th>
                                    <th>Wasted Quantity (liter)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($wastedVaccines))
                                    @foreach ($wastedVaccines as $index => $wasted)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $wasted->created_at->format('Y, M d') }}</td>
                                            <td>{{ $wasted->quantity }}</td>
                                            <td>{{ $wasted->description }}</td>
                                            <td>
                                                    <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#editWastedVaccineModal_{{ $wasted->id }}">Edit</a>
                                                    <!-- Add Wasted Modal -->
                                                <div class="modal fade" id="editWastedVaccineModal_{{ $wasted->id }}"
                                                    tabindex="-1" role="dialog"
                                                    aria-labelledby="editWastedVaccineModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editWastedVaccineModalLabel">
                                                                    Edit Wasted
                                                                    Vaccine</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('vaccine.wasted.update', $wasted->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <div class="col-xs-12">
                                                                        <div class="table-responsive">
                                                                            <table
                                                                                class="table table-striped table-hover table-bordered">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td width="50%">Vaccine Name:
                                                                                            <b>{{ $vaccine->name }}</b>
                                                                                        </td>
                                                                                        <td width="50%">Stock Quantity:
                                                                                            <b>{{ $vaccine->instock_quantity . ' (' . $vaccine->unit->name . ')' }}</b>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="quantity">Quantity <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="number" class="form-control"
                                                                            name="quantity"
                                                                            value="{{ $wasted->quantity }}">
                                                                    </div>

                                                                    <div class="form-group mt-3">
                                                                        <label for="vaccineDescription">Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control" name="description" placeholder="Enter Description">{{ $wasted->description }}</textarea>
                                                                    </div>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Save Changes</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $wasted->id }}">Delete</a>
                                            </td>

                                            <div class="modal fade" id="confirmDeleteModal_{{ $wasted->id }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('vaccine.wasted.destroy', $wasted->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                                    Confirm Delete
                                                                </h5>
                                                                <button type="button" class="close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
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
    <div class="modal fade" id="livestockEditModal" tabindex="-1" role="dialog" aria-labelledby="livestockEditModalLabel"
        aria-hidden="true">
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

@push('js')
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
@endpush


