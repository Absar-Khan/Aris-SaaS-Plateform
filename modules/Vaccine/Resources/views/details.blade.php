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
        background-color: #d1ecf1 !important;
        border-color: #bee5eb;
    }

    .bg-warning-light {
        background-color: #ffeeba;
        /* Use the desired light color */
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

                                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#editAssignVaccineModal_{{ $vaccine->id }}">Edit</a>

                                                <!-- Assign vaccine Modal -->
                                                <div class="modal fade" id="editAssignVaccineModal_{{ $vaccine->id }}"
                                                    tabindex="-1" role="dialog"
                                                    aria-labelledby="editAssignVaccineModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editAssignVaccineModalLabel">
                                                                    Edit Vaccine wih doses
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('vaccine.assign.update', $assign->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="col-md-4 mb-3">
                                                                            <label for="vaccineName">Vaccine Name: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $vaccine->name }}"
                                                                                readonly="">
                                                                        </div>
                                                                        <div
                                                                            class="col-md-4 mb-3 d-flex flex-column align-items-start">
                                                                            <label for="livestock_id"
                                                                                class="form-label">Livestock: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select
                                                                                class="form-select noselecttwo livestock-select"
                                                                                id="livestock_id_{{ $vaccine->id }}"
                                                                                aria-label="Livestock" style="width: 230px;"
                                                                                data-livestock="{{ $vaccine->id }}">
                                                                                <option value="">
                                                                                    Select</option>
                                                                                @if (isset($livestocks))
                                                                                    @foreach ($livestocks as $livestock)
                                                                                        <option
                                                                                            value="{{ $livestock->id }}">
                                                                                            {{ $livestock->name }}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </div>
                                                                        <div
                                                                            class="col-md-4 mb-3 d-flex flex-column align-items-start">
                                                                            <label for="livestock_variant_id"
                                                                                class="form-label">Livestock Variant: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select
                                                                                class="form-select noselecttwo variant-select"
                                                                                name="livestock_variant_id"
                                                                                id="livestock_variant_id_{{ $vaccine->id }}"
                                                                                aria-label="Livestock Variant id"
                                                                                style="width: 230px;"
                                                                                data-variant="{{ $vaccine->id }}">
                                                                                <option selected>
                                                                                    Please Select Variant: <span
                                                                                        class="text-danger">*</span>
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <h4 class="text-center">Vaccine Doses</h4>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th
                                                                                            class="bg-warning-light text-dark text-center">
                                                                                            <strong
                                                                                                class="text-danger">Note</strong>:
                                                                                            For multiple doses, always
                                                                                            arrange vaccine days from least
                                                                                            to greatest and from top to
                                                                                            bottom.
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                            </table>

                                                                            @php
                                                                                $decodedVaccinationDays = json_decode($assign->vaccination_days);

                                                                                $decodedDescription = json_decode($assign->description);

                                                                                $decodedRoutingId = json_decode($assign->vaccine_routing_id);
                                                                            @endphp


                                                                            <div class="vaccine-doses-container">
                                                                                <div class="vaccine-dose row mb-3">
                                                                                    <div class="col-md-4">
                                                                                        <label
                                                                                            for="vaccinationDays">Vaccination
                                                                                            Days After Assign to Shed: <span
                                                                                                class="text-danger">*</span><i
                                                                                                class="fa fa-info-circle"
                                                                                                aria-hidden="true"
                                                                                                title="Write down how many days after assign the livestock to shed you want to vaccinate."></i></label>
                                                                                        <input type="number"
                                                                                            class="form-control"
                                                                                            name="vaccination_days[]"
                                                                                            placeholder="Enter value for Vaccination Days"
                                                                                            value="{{ $decodedVaccinationDays[0] }}">
                                                                                    </div>
                                                                                    <div
                                                                                        class="col-md-4 mb-3 d-flex flex-column align-items-start">
                                                                                        <label for="shed_id_4"
                                                                                            class="form-label">Vaccine
                                                                                            Route: <span
                                                                                                class="text-danger">*</span></label>
                                                                                        <select
                                                                                            class="form-select noselecttwo"
                                                                                            name="vaccine_routing_id[]"
                                                                                            aria-label="Routing"
                                                                                            style="width: 230px;">
                                                                                            <option selected>Select</option>
                                                                                            @if (isset($routings))
                                                                                                @foreach ($routings as $routing)
                                                                                                    <option
                                                                                                        value="{{ $routing->id }}" {{$routing->id == $decodedRoutingId[0] ? 'selected' : ''}}>
                                                                                                        {{ $routing->name }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            @endif
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="col-md-4 mb-3">
                                                                                        <label
                                                                                            for="description">Description:
                                                                                            <span
                                                                                                class="text-danger">*</span></label>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            name="description[]"
                                                                                            placeholder="Description"
                                                                                            value="{{ $decodedDescription[0] }}">
                                                                                    </div>
                                                                                    <div class="col-md-12 mt-2">
                                                                                        <!-- Remove button -->
                                                                                        <button type="button"
                                                                                            class="removeCF btn btn-danger btn-sm"
                                                                                            title="Remove this dose">
                                                                                            <i
                                                                                                class="fas fa-times-circle"></i>
                                                                                            Remove
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="text-right">
                                                                                <a href="javascript:void(0);"
                                                                                    class="addCF btn btn-primary btn-sm"
                                                                                    title="Click here to add more vaccine dose.">
                                                                                    <i class="fas fa-plus-circle"></i> Add
                                                                                    more dose
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <button type="submit"
                                                                        class="btn btn-primary">Save Changes</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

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
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                aria-hidden="true">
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
        document.addEventListener("DOMContentLoaded", function() {
            const livestockSelects = document.querySelectorAll('.livestock-select');

            livestockSelects.forEach(livestockSelect => {
                livestockSelect.addEventListener("change", function() {
                    const livestockId = this.value;
                    const vaccineId = this.getAttribute('data-livestock');

                    // Ensure livestockId is not empty
                    if (livestockId) {
                        $.ajax({
                            url: '/livestock-purchase/getLivestockVariants/' + livestockId,
                            type: 'GET',
                            success: function(data) {
                                const variantSelect = document.getElementById(
                                    'livestock_variant_id_' + vaccineId);
                                variantSelect.innerHTML =
                                    '<option selected>Please Select Variant: <span class="text-danger">*</span></option>';

                                data.forEach(function(value) {
                                    const option = document.createElement(
                                        'option');
                                    option.value = value.id;
                                    option.textContent = value.title;
                                    variantSelect.appendChild(option);
                                });
                            },
                            error: function(error) {
                                console.log('Error fetching data:', error);
                            }
                        });
                    } else {
                        console.log('Livestock ID is empty');
                    }
                });
            });
        });

        $(document).ready(function() {
            // Add dose
            $(".addCF").click(function() {
                var lastDose = $(".vaccine-doses-container .vaccine-dose:last");

                var newDose = lastDose.clone();
                newDose.find("input, select").val(""); // Clear input values for the new dose

                // Append the new dose to the container
                $(".vaccine-doses-container").append(newDose);

                // Show remove button only if there are more than one dose
                updateRemoveButtons();
            });

            // Remove dose
            $(document).on('click', '.removeCF', function() {
                $(this).closest('.vaccine-dose').remove();

                // Update remove buttons visibility
                updateRemoveButtons();
            });

            // Function to update remove buttons visibility
            function updateRemoveButtons() {
                var dosesCount = $(".vaccine-dose").length;

                // Hide remove button for the first row by default
                $(".vaccine-dose .removeCF").hide();

                // Show remove button only if there are more than one dose
                if (dosesCount > 1) {
                    $(".vaccine-dose:gt(0) .removeCF").show();
                }
            }

            // Initial update for remove buttons visibility
            updateRemoveButtons();
        });
    </script>
@endpush
