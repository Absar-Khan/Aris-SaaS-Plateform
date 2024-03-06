@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Vaccine List') }}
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

    .bg-warning-light {
        background-color: #ffeeba;
        /* Use the desired light color */
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .fa {
        display: inline-block;
        font: normal normal normal 14px/1 FontAwesome;
        font-size: 14px;
        font-size: inherit;
        text-rendering: auto;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-4">
            <div class="col">
                <div class="row">
                    <div class="col-xl-12 mb-4">
                        <a href="#" class="btn btn-secondary" data-toggle="modal" data-target="#addVacinekModal"><i
                                class="fas fa-plus-circle"></i>
                            Add New Vaccine
                        </a>
                        {{-- <button class="btn btn-light"><i class="fa fa-calendar"></i>Vaccination Schedule</button> --}}
                        <a href="{{ route('vaccine.routing.index') }}">
                            <button class="btn btn-warning"><i class="fas fa-spray-can"></i>Vaccine Routing</button>
                        </a>
                        <a href="{{ route('setting.unit.create') }}">
                            <button class="btn btn-success"><i class="fa fa-balance-scale"></i>Product Unit Setup</button>
                        </a>
                        {{-- <button class="btn btn-info"><i class="fas fa-eye"></i>View Used Vaccine</button> --}}
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Vaccine List</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Vaccine ID</th>
                                    <th>Vaccine Name</th>
                                    <th>Vaccine Unit</th>
                                    <th>Total Purchased</th>
                                    <th>Total Used</th>
                                    <th>Wasted</th>
                                    <th>In Stock</th>
                                    <th>Assigned batch Quantity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (isset($vaccines))
                                    @foreach ($vaccines as $index => $vaccine)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $vaccine->id }}</td>
                                            <td>{{ $vaccine->name }}</td>
                                            <td>{{ optional($vaccine->unit)->name }}</td>
                                            <td>{{ $vaccine->assigned_quantity . ' ' . $vaccine->unit->name ?? '' }}</td>
                                            <td>{{ $vaccine->used_quantity . ' ' . $vaccine->unit->name ?? '' }}</td>
                                            <td>{{ $vaccine->wasted_quantity . ' ' . $vaccine->unit->name ?? '' }}</td>
                                            <td>{{ $vaccine->instock_quantity . ' ' . $vaccine->unit->name ?? '' }}</td>
                                            <td>{{ $vaccine->assignVaccines->count() }}</td>
                                            <td>
                                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#EditShedModal_{{ $vaccine->id }}"><i
                                                        class="fas fa-edit"></i>Edit</a>

                                                <!-- Edit Vaccine Modal -->
                                                <div class="modal fade" id="EditShedModal_{{ $vaccine->id }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="EditShedModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="EditShedModalLabel">Update
                                                                    Vaccine</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="{{ route('vaccine.update', $vaccine->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <label for="vaccineName">Name <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            name="name" id="vaccineName"
                                                                            placeholder="Enter Title"
                                                                            value="{{ $vaccine->name }}">
                                                                    </div>

                                                                    <select class="form-select noselecttwo" name="unit_id"
                                                                        id="vaccineEditName" aria-label="units"
                                                                        style="width: 450px;">
                                                                        <option value="">Select</option>
                                                                        @foreach ($units as $unit)
                                                                            <option value="{{ $unit->id }}"
                                                                                {{ $vaccine->unit_id == $unit->id ? 'selected' : '' }}>
                                                                                {{ $unit->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>

                                                                    <div class="form-group mt-3">
                                                                        <label for="vaccineDescription">Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control" id="vaccineDescription" name="description" placeholder="Enter Note">{{ $vaccine->description }}</textarea>
                                                                    </div>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Update</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $vaccine->id }}"><i
                                                        class="fas fa-trash"></i>Delete</a>

                                                <!-- Confirm Delete Modal -->
                                                <div class="modal fade" id="confirmDeleteModal_{{ $vaccine->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('vaccine.destroy', $vaccine->id) }}"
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

                                                <a href="#" class="btn btn-success btn-sm" data-toggle="modal"
                                                    data-target="#assignVaccineModal_{{ $vaccine->id }}"><i
                                                        class="fas fa-plus-circle"></i>Vaccine Assign</a>

                                                <!-- Assign vaccine Modal -->
                                                <div class="modal fade" id="assignVaccineModal_{{ $vaccine->id }}"
                                                    tabindex="-1" role="dialog"
                                                    aria-labelledby="assignVaccineModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="assignVaccineModalLabel">
                                                                    Vaccine Dose Assign
                                                                </h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('vaccine.assign.store', $vaccine->id) }}"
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
                                                                                aria-label="Livestock"
                                                                                style="width: 230px;"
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
                                                                                            placeholder="Enter value for Vaccination Days">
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
                                                                                                        value="{{ $routing->id }}">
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
                                                                                            placeholder="Description">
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
                                                                        class="btn btn-primary">Submit</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <a href="{{ route('vaccine.details', $vaccine->id) }}"><button
                                                        class="btn btn-info btn-sm"><i class="fas fa-eye"></i>Vaccine
                                                        Details</button></a>

                                                <a href="#" class="btn btn-light btn-sm" data-toggle="modal"
                                                    data-target="#addWastedVaccineModal_{{ $vaccine->id }}"><i
                                                        class="fas fa-trash"></i>Wasted Vaccine</a>
                                                <!-- Add Wasted Modal -->
                                                <div class="modal fade" id="addWastedVaccineModal_{{ $vaccine->id }}"
                                                    tabindex="-1" role="dialog"
                                                    aria-labelledby="addWastedVaccineModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="addWastedVaccineModalLabel">
                                                                    Add Wasted
                                                                    Vaccine</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('vaccine.wasted.store', $vaccine->id) }}"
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
                                                                                            <b>{{ $vaccine->instock_quantity . ' (' . optional($vaccine->unit)->name . ')' }}</b>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="quantity">Quantity <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            name="quantity" id="wastedQuantity"
                                                                            placeholder="Enter Quantity">
                                                                    </div>

                                                                    <div class="form-group mt-3">
                                                                        <label for="vaccineDescription">Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control" id="vaccineWastedDescription" name="description" placeholder="Enter Description"></textarea>
                                                                    </div>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Submit</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <a href="{{ route('vaccine.wasted.details', $vaccine->id) }}">
                                                    <button class="btn btn-danger btn-sm"><i
                                                            class="fas fa-file"></i>Vaccine
                                                        Wasted Reports</button></a>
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

    <!-- Shed Modal -->
    <div class="modal fade" id="addVacinekModal" tabindex="-1" role="dialog" aria-labelledby="addVacinekModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVacinekModalLabel">Add new Vaccine</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vaccine.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="vaccineName">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="vaccineName"
                                placeholder="Enter Title">
                        </div>
                        <label for="vaccineName">Vaccine Purchase And Distribute Unit <span
                                class="text-danger">*</span></label>
                        <select class="form-select noselecttwo" name="unit_id" aria-label="units" style="width: 450px;">
                            <option value="">
                                Select</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-group mt-3">
                            <label for="vaccineDescription">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="vaccineDescription" name="description" placeholder="Enter Note"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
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
