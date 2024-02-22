@extends('layouts.app', ['title' => __('Shed | Livestock')])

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

    .bg-danger-light {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    .bg-info-light {
        color: #0c5460;
        background-color: #d1ecf1;
        border-color: #bee5eb;
    }

    .bg-primary-light {
        color: #004085 !important;
        background-color: #cce5ff !important;
        border-color: #b8daff !important;
    }


    .card-body.hoverable:hover {
        background-color: #f8f9fa;
        /* Change the background color on hover */
    }

    .swal2-container {
        z-index: 100005 !important;
    }

    .card-body {
        padding: 0.5rem !important;
    }

    .bg-warning-light {
        color: #856404;
        background-color: #fff3cd;
        border-color: #ffeeba;
    }

    .bg-primary-light {
        color: #004085 !important;
        background-color: #cce5ff !important;
        border-color: #b8daff !important;
    }

    .bg-success-light {
        color: #05ff2f !important;
        background-color: #cce5ff !important;
        border-color: #b8daff !important;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8"></div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-header bg-info text-white text-center">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Shed No:</th>
                                        <td>{{ $shed_assign[0]->shed->sh_no }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Shed Title:</th>
                                        <td>{{ $shed_assign[0]->shed->title }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Shed Description:</th>
                                        <td>{{ $shed_assign[0]->shed->description }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Assigned Batch Quantity:</th>
                                        <td>{{ $shed_assign[0]->shed_count }} (Pcs)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Stock Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Total Livestock:</th>
                                        <td>{{ $shed_assign[0]->total_assigned_quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Sold:</th>
                                        <td>{{ $shed_assign[0]->total_sale_quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Death:</th>
                                        <td>{{ $shed_assign[0]->total_death_quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">In stock:</th>
                                        <td>{{ $shed_assign[0]->total_instock_quantity }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card">
                    <div class="card-header bg-warning text-white text-center">
                        <h5 class="mb-0">Batch Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            @php
                                $running_batch = abs($shed_assign[0]->completed_batch_count - $shed_assign[0]->pending_batch_count);
                            @endphp
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Total Batch: </th>
                                        <td><span class="button bg-warning-light">{{ $shed_assign[0]->shed_count }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Completed Batch: </th>
                                        @if (is_array($shed_assign[0]->completed_batch_count) && count($shed_assign[0]->completed_batch_count) > 0)
                                            <td>
                                                <span
                                                    class="button bg-success-light">{{ $shed_assign[0]->completed_batch_count }}</span>
                                            </td>
                                        @else
                                            <td></td>
                                        @endif

                                    </tr>
                                    <tr>
                                        <th scope="row">Running Batch:</th>
                                        <td><span class="button bg-primary-light">{{ $running_batch }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- The rest of your code remains unchanged -->
        <div class="row mt-5">
            <div class="col">
                <div class="card shadow">

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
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
                                    <th>Date/Quantity/Actions</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($deaths))
                                    @foreach ($deaths as $index => $death)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $death->assigned_date }}</td>
                                            <td>{!! '<strong>' . $death->batch_no . ':</strong>' . $death->batch_title !!}</td>
                                            <td>{{ $death->livestock->name }}</td>
                                            <td>{{ $death->variant->title }}</td>
                                            <td>{{ $death->assigned_quantity }}</td>
                                            <td>{{ $death->sale_quantity }}</td>
                                            <td>{{ $death->death_quantity }}</td>
                                            <td>{{ $death->instock_quantity }}</td>
                                            <td>
                                                @if ($death->deaths)
                                                    @foreach ($death->deaths as $shed_death)
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <p class="button bg-danger-light mb-0">
                                                                    {{ $shed_death->date }}</p>
                                                            </div>
                                                            <div class="col-md-3" style="margin-left: -23px;">
                                                                <p class="button bg-info-light mb-0">
                                                                    {{ $shed_death->quantity }}</p>
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                            data-bs-target="#editDeathModal_{{ $death->id }}_{{ $shed_death->id }}"><i
                                                                class="fas fa-edit"></i>Edit</button>



                                                        <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                            data-bs-target="#confirmDeleteModal_{{ $shed_death->id }}"><i
                                                                class="fas fa-trash"></i>Delete</a>

                                                        <div class="modal fade"
                                                            id="confirmDeleteModal_{{ $shed_death->id }}" tabindex="-1"
                                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <form
                                                                    action="{{ route('shed.death.destroy', $shed_death->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="confirmDeleteModalLabel">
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
                                                        <br>
                                                        <div class="bg-primary-light">
                                                            <strong>Note</strong>: {{ $shed_death->reason }}
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </td>

                                            <td>
                                                <a class="btn btn-primary btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#AddDeathModal_{{ $death->id }}"><i
                                                        class="fas fa-plus-circle"></i>Add New Death</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>

                    {{-- Add Model --}}

                    @foreach ($deaths as $index => $death)
                        <div class="modal fade" id="AddDeathModal_{{ $death->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="AddDeathModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" style="width:1250px;" role="document">
                                <div class="modal-content" style="width:750px;">
                                    <div class="modal-header bg-info">
                                        <div class="col-8">
                                            <h4 class="modal-title"><strong><i class="fas fa-plus-circle"></i>
                                                    Add Death</strong></h4>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                aria-hidden="true">×</button>
                                        </div>
                                    </div>

                                    <form action="{{ route('shed.death.store', $death->id) }}" method="post">
                                        @csrf

                                        <div class="modal-body">
                                            <table class="table table-bordered table-hover table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%">Shed No. & Title: </td>
                                                        <td id="livestock_name" width="50%">
                                                            {!! '<strong>' . $death->shed->sh_no . ':</strong>' . $death->shed->title !!}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Batch Number:</td>
                                                        <td id="livestock_type">
                                                            {{ $death->batch_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Livestock Name:</td>
                                                        <td id="livestock_quantity_value">
                                                            {{ $death->variant->livestock->name }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Livestock Variant:
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $death->variant->title }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Total Quantity (Pcs):
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $death->assigned_quantity }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td> Available Quantity (Pcs):
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $death->instock_quantity }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <div class="mb-3 d-flex flex-column align-items-start">
                                                        <label class="form-label">Death Quantity:</label>
                                                        <td>
                                                            <input class="form-control" type="number"
                                                                name="death_quantity" id="death_quantity"
                                                                data-available-quantity={{ $death->instock_quantity }}>
                                                        </td>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3 d-flex flex-column align-items-start">
                                                        <label class="form-label">Death Date:</label>
                                                        <input class="form-control" type="date" name="death_date"
                                                            id="death_date" value="{{ now()->format('Y-m-d') }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mt-3">
                                                <label for="exampleInputEmail1">Description:</label>
                                                <textarea name="death_reason" class="form-control" id="" rows="5" placeholder="Enter Death Reason"
                                                    style="height: auto !important;"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group mt-2 mr-3 text-right">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- Edit Model --}}

                        @foreach ($death->deaths as $shed_death)
                            <div class="modal fade" id="editDeathModal_{{ $death->id }}_{{ $shed_death->id }}"
                                tabindex="-1" role="dialog" aria-labelledby="AddDeathModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" style="width:1250px;" role="document">
                                    <div class="modal-content" style="width:750px;">
                                        <div class="modal-header bg-info">
                                            <div class="col-8">
                                                <h4 class="modal-title"><strong><i class="fas fa-plus-circle"></i>
                                                        Edit Death</strong></h4>
                                            </div>
                                            <div class="col-4 text-right">
                                                <button type="button" class="close" data-bs-dismiss="modal"
                                                    aria-hidden="true">×</button>
                                            </div>
                                        </div>

                                        <form action="{{ route('shed.death.update', $shed_death->id) }}" method="post">
                                            @csrf

                                            <div class="modal-body">
                                                <table class="table table-bordered table-hover table-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50%">Shed No. & Title: </td>
                                                            <td id="livestock_name" width="50%">
                                                                {!! '<strong>' . $shed_death->shed_assign->shed->sh_no . ':</strong>' . $shed_death->shed_assign->shed->title !!}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Batch Number:</td>
                                                            <td id="livestock_type">
                                                                {{ $shed_death->shed_assign->batch_no }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Livestock Name:</td>
                                                            <td id="livestock_quantity_value">
                                                                {{ $shed_death->shed_assign->variant->livestock->name }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Livestock Variant:
                                                            </td>
                                                            <td id="available_quantity">
                                                                {{ $shed_death->shed_assign->variant->title }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Quantity (Pcs):
                                                            </td>
                                                            <td id="available_quantity">
                                                                {{ $shed_death->shed_assign->assigned_quantity }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> Available Quantity (Pcs):
                                                            </td>
                                                            <td id="available_quantity">
                                                                {{ $shed_death->shed_assign->instock_quantity }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <div class="mb-3 d-flex flex-column align-items-start">
                                                            <label class="form-label">Death Quantity:</label>
                                                            <td>
                                                                <input class="form-control" type="number"
                                                                    name="death_quantity" id="death_quantity"
                                                                    value="{{ $shed_death->quantity }}"
                                                                    data-available-quantity={{ $shed_death->shed_assign->instock_quantity }}>
                                                            </td>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="mb-3 d-flex flex-column align-items-start">
                                                            <label class="form-label">Death Date:</label>
                                                            <input class="form-control" type="date" name="death_date"
                                                                id="death_date"
                                                                value="{{ $shed_death->date ?? now()->format('Y-m-d') }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group mt-3">
                                                    <label for="exampleInputEmail1">Description:</label>
                                                    <textarea name="death_reason" class="form-control" id="" rows="5" placeholder="Enter Death Reason"
                                                        style="height: auto !important;">{{ $shed_death->reason }}</textarea>
                                                </div>
                                            </div>
                                            <div class="form-group mt-2 mr-3 text-right">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach

                </div>
            </div>
        </div>

    </div>


    @include('layouts.footers.auth')
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const assignedQuantityInputs = document.querySelectorAll("[name='death_quantity']");
            assignedQuantityInputs.forEach(assignedQuantityInput => {
                assignedQuantityInput.addEventListener("input", function() {
                    const enteredQuantity = parseInt(assignedQuantityInput.value) || 0;
                    const availableQuantity = parseInt(assignedQuantityInput.getAttribute(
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
                                assignedQuantityInput.value = availableQuantity;
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
