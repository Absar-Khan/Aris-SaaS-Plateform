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
                    <div class="card-header bg-info text-white">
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
                            <thead class="thead-light">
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
                                                    data-bs-target="#AddDeathModal_{{ $transfer->id }}"><i
                                                        class="fas fa-forward"></i>Transfer</a>
                                            </td>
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
