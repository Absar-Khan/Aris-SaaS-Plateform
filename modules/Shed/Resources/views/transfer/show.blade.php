@extends('layouts.app', ['title' => __('Shed | Livestock')])

@section('admin_title')
    {{ __('View Shed ') }}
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
                                    <th>Batch Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($transfers))
                                    @foreach ($transfers as $index => $transfer)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $transfer->assigned_date }}</td>
                                            <td>{!! '<strong>' . $transfer->batch_no . ':</strong>' . $transfer->batch_title !!}</td>
                                            <td>{{ $transfer->livestock->name }}</td>
                                            <td>{{ $transfer->variant->title }}</td>
                                            <td>{{ $transfer->assigned_quantity }}</td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm bg-primary-light">
                                                    <i class="fa-solid fa-person-running"></i>Running</button>
                                            </td>

                                            <td>
                                                <a class="btn btn-warning btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#transferModal_{{ $transfer->id }}"><i
                                                        class="fas fa-forward"></i>Transfer</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    @foreach ($transfers as $transfer)
                        <div class="modal fade" id="transferModal_{{ $transfer->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="transferModal_Label" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" style="width:1250px;" role="document">
                                <div class="modal-content" style="width:750px;">
                                    <div class="modal-header bg-info">
                                        <div class="col-8">
                                            <h4 class="modal-title"><strong><i class="fas fa-plus-circle"></i>
                                                    Transfer One Shed to Another shed</strong></h4>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                aria-hidden="true">×</button>
                                        </div>
                                    </div>

                                    <form action="{{ route('shed.transfer.store', $transfer->id) }}" method="post">
                                        @csrf

                                        <div class="modal-body">
                                            <div class="bg-warning-light">
                                                <span><strong>Note: </strong>If you are transfer this livestock to this shed
                                                    to another shed, it will delete this batch and assign it to new batch
                                                    under transferred shed and all report will be changed under new
                                                    batch.</span>
                                            </div>
                                            <table class="table table-bordered table-hover table-sm mt-3">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%">Shed No. & Title: </td>
                                                        <td id="livestock_name" width="50%">
                                                            {!! '<strong>' . $transfer->shed->sh_no . ':</strong>' . $transfer->shed->title !!}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Batch Number:</td>
                                                        <td id="livestock_type">
                                                            {{ $transfer->batch_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Livestock Name:</td>
                                                        <td id="livestock_quantity_value">
                                                            {{ $transfer->variant->livestock->name }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Livestock Variant:
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $transfer->variant->title }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Total Quantity (Pcs):
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $transfer->assigned_quantity }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td> Available Quantity (Pcs):
                                                        </td>
                                                        <td id="available_quantity">
                                                            {{ $transfer->instock_quantity }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Batch No.(Auto
                                                            Generated)
                                                        </td>
                                                        <td id="batch_no_auto_{{ $transfer->id }}">
                                                            <input type="hidden" name="batch_no">
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <div class="mb-3 d-flex flex-column align-items-start">
                                                        <label for="shed_id_{{ $transfer->id }}"
                                                            class="form-label">Sheds:</label>
                                                        <select class="form-select noselecttwo shed-select" name="shed"
                                                            id="shed_id_{{ $transfer->id }}" aria-label="Sheds"
                                                            style="width: 343px;" data-transfer="{{ $transfer->id }}">
                                                            <option value="">
                                                                Select</option>
                                                            @foreach ($sheds as $shed)
                                                                <option value="{{ $shed->id }}"
                                                                    data-shed-id="{{ $shed->id }}">
                                                                    {{ $shed->sh_no . '.' . $shed->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3 d-flex flex-column align-items-start">
                                                        <label for="new_batch_title_{{ $transfer->id }}"
                                                            class="form-label">New
                                                            Batch
                                                            Title:</label>
                                                        <input type="text" name="new_batch_title"
                                                            id="new_batch_title_{{ $transfer->id }}" class="form-control"
                                                            readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mt-3">
                                                <label for="exampleInputEmail1">Transfer
                                                    Date:</label>
                                                <input class="form-control" type="date" name="transfer_date"
                                                    id="transfer_date" value="{{ now()->format('Y-m-d') }}">
                                            </div>

                                            <div class="form-group mt-3">
                                                <label for="exampleInputEmail1">Description:</label>
                                                <textarea name="transfer_description" class="form-control" id="" rows="5" placeholder="Enter Descripton"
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
            const shedsSelects = document.querySelectorAll('.shed-select');

            shedsSelects.forEach(shedsSelect => {
                shedsSelect.addEventListener("change", function() {
                    const transferId = shedsSelect.getAttribute('data-transfer');
                    const newBatchTitleInput = document.getElementById(
                        `new_batch_title_${transferId}`);
                    const batchNoAuto = document.getElementById(`batch_no_auto_${transferId}`);
                    const selectedOption = shedsSelect.options[shedsSelect.selectedIndex];
                    const shedId = selectedOption.getAttribute("data-shed-id");

                    console.log("Selected Shed ID:", shedId);

                    fetch(`/shed/assign/get-next-batch-number/${shedId}`)
                        .then(response => response.json())
                        .then(data => {
                            console.log("Response Data:", data);
                            newBatchTitleInput.value = `${data.prefix}-${data.nextBatchNumber}`;
                            batchNoAuto.textContent = `${data.nextBatchNumber}`;
                            batchNoInput.value = `${data.nextBatchNumber}`;
                        })
                        .catch(error => {
                            console.error('Error fetching next batch number:', error);
                        });
                });
            })
        });
    </script>
@endpush
