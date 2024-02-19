@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('View Vaccination Assign') }}
@endsection

<style>
    .btn-danger {
        color: white;
    }

    .bg-primary-light {
        background-color: #6db4ff;
    }

    .bg-info-light {
        color: #0c5460;
        background-color: #d1ecf1!important;
        border-color: #bee5eb;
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
                                                <td class="table__column_width">{{ $vaccine->created_at ?? '' }}</td>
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
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Livestock Name</th>
                                    <th>Livestock Type</th>
                                    <th>Vaccine Dose</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($assignVaccines))
                                    @foreach ($assignVaccines as $index => $assign)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $assign->variant->livestock->name }}</td>
                                            <td>{{ $assign->variant->title }}</td>
                                            <td>
                                                @php
                                                    $vaccineRoutingId = json_decode($assign->vaccine_routing_id);
                                                    $count = is_array($vaccineRoutingId) ? count($vaccineRoutingId) : 0;
                                                @endphp
                                                {{ $count }}
                                            </td>
                                            <td>
                                                <button class="btn btn-warning btn-sm btn-edit"
                                                    data-id="{{ $assign->id }}">Edit</button>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $assign->id }}">Delete</a>
                                                <a class="btn btn-primary btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#doseDetailModal_{{ $assign->id }}">View Doses</a>
                                                <div class="modal fade" id="doseDetailModal_{{ $assign->id }}"
                                                    tabindex="-1" aria-labelledby="doseDetailModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">View Doses
                                                                </h5>
                                                                <button type="button" class="close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <!-- Your modal content goes here -->
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <table class="table bg-info-light">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td><strong>Vaccine Name:</strong> </td>
                                                                                    <td id="vaccineName">
                                                                                        {{ $assign->vaccine->name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>Vaccine Id:</strong> </td>
                                                                                    <td id="vaccineId">
                                                                                        {{ $assign->vaccine->id }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <table
                                                                    class="table table-striped table-hover table-bordered mt-3">
                                                                    <thead>
                                                                        <tr>
                                                                            <th> SL. No. </th>
                                                                            <th> Vaccination Day After </th>
                                                                            <th> Vaccination Routes </th>
                                                                            <th> Description </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="viewP">
                                                                        @foreach (json_decode($assign->vaccine_routing_id) as $doseIndex => $vaccineRoutingId)
                                                                            <tr>
                                                                                <td>{{ $doseIndex + 1 }}</td>
                                                                                <td>{{ json_decode($assign->vaccination_days)[$doseIndex] }}
                                                                                </td>
                                                                                <td>{{ $vaccineRoutingId }}</td>
                                                                                <td>{{ json_decode($assign->description)[$doseIndex] }}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                                <table class="table table-bordered table-responsive mt-3">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="bg-primary-light">
                                                                                <strong class="text-danger"> Note</strong>:
                                                                                The vaccination dates mentioned above will
                                                                                then be added to the date of dispatch of the
                                                                                livestock to determine the vaccination date.
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>


                                            <div class="modal fade" id="confirmDeleteModal_{{ $assign->id }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('vaccine.assign.destroy', $assign->id) }}"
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
