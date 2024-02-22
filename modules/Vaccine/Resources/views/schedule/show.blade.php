@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Vaccination Schedule') }}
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
                                        <td>Fugiat magnam sed a</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Shed Title:</th>
                                        <td>Facilis officia Nam</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Shed Description:</th>
                                        <td>Sint amet officia o</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Assigned Batch Quantity:</th>
                                        <td>1 (Pcs)</td>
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
                                        <td>10</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Sold:</th>
                                        <td>2</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Death:</th>
                                        <td>5</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">In stock:</th>
                                        <td>3</td>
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
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Total Batch: </th>
                                        <td><span class="button bg-warning-light">1</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Completed Batch: </th>
                                        <td></td>

                                    </tr>
                                    <tr>
                                        <th scope="row">Running Batch:</th>
                                        <td><span class="button bg-primary-light">0</span></td>
                                    </tr>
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
                                    <th>Assigned Quantity (Pcs)</th>
                                    <th>Sold (pcs)</th>
                                    <th>Death (Pcs)</th>
                                    <th>In stock Quantity (Pcs)</th>
                                    <th>Vaccine Name</th>
                                    <th>Dose Quantity</th>
                                    <th>Vaccine Issue Date</th>
                                    <th>Vaccine Route</th>
                                    <th>Vaccination Status/Vaccine Used Quantity/Used Date</th>
                                    <th>Batch Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($shedData))
                                    @foreach ($shedData as $index => $data)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data['assignment']->assigned_date }}</td>
                                            <td>{!! '<strong>' . $data['assignment']->batch_no . ':</strong>' . $data['assignment']->batch_title !!}</td>
                                            <td>{{ $data['assignment']->variant->livestock->name }}</td>
                                            <td>{{ $data['assignment']->variant->title }}</td>
                                            <td>{{ $data['assignment']->assigned_quantity }}</td>
                                            <td>{{ $data['assignment']->sale_quantity }}</td>
                                            <td>{{ $data['assignment']->death_quantity }}</td>
                                            <td>{{ $data['assignment']->instock_quantity }}</td>
                                            <td>{{ $data['vaccine_details']->vaccine->name ?? 'N/A' }}</td>
                                            <td>{{ $data['vaccine_details']->vaccine->assigned_quantity ?? 'N/A' }}</td>
                                            <td>{{ optional($data['vaccine_details'])->created_at ? $data['vaccine_details']->created_at->format('Y, M d') : 'N/A' }}
                                            </td>
                                            <td>
                                                @php
                                                    $vaccineDetails = $data['vaccine_details'];
                                                @endphp

                                                @if ($vaccineDetails)
                                                    @php
                                                        $vaccineRoutingId = json_decode($vaccineDetails->vaccine_routing_id);
                                                    @endphp

                                                    {{ isset($vaccineRoutingId[0]) ? \Modules\Vaccine\Models\VaccineRouting::find($vaccineRoutingId[0])->name : 'N/A' }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>

                                            <td>pending</td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm bg-primary-light">
                                                    <i class="fa-solid fa-person-running"></i>Running</button>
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
