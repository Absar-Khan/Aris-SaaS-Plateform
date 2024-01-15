@extends('layouts.app', ['title' => __('Shed | Livestock')])

@section('admin_title')
    {{ __('Shed Lists') }}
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

    .card-body.hoverable:hover {
        background-color: #f8f9fa;
        /* Change the background color on hover */
    }

    .swal2-container {
        z-index: 100005 !important;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div id="successMessage" class="alert alert-success" style="display: none;">
            <!-- Success message will be displayed here -->
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">

                        <div class="card-body hoverable">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Total Purchased (P)</td>
                                        <td>12913</td>
                                    </tr>
                                    <tr>
                                        <td>Reproduction Quantity (P)</td>
                                        <td>3334439</td>
                                    </tr>
                                    <tr>
                                        <td>Assigned to Shed (P)</td>
                                        <td>3347240</td>
                                    </tr>
                                    <tr>
                                        <td>Total Unassigned (P)</td>
                                        <td>112</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <br>

                        <div class="card-body">
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th scope="col">Livestock Name</th>
                                        <th scope="col">Livestock Variant</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Assigned to Shed</th>
                                        <th scope="col">Available</th>
                                        <th scope="col">Options</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if (isset($livestocks))
                                        @foreach ($livestocks as $livestock)
                                            @if ($livestock->variants->count() > 0)
                                                @foreach ($livestock->variants as $variant)
                                                    <tr>
                                                        @if ($loop->first)
                                                            <td rowspan="{{ $livestock->variants->count() }}">
                                                                {{ $livestock->name }}
                                                            </td>
                                                        @endif
                                                        <td>{{ $variant->title }}</td>

                                                        {{-- Total Quantity --}}
                                                        <td>
                                                            @php
                                                                $totalQuantity = $variant->purchased->sum('quantity');
                                                            @endphp

                                                            @if ($totalQuantity > 0)
                                                                {{ $totalQuantity }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>

                                                        {{-- Total Assigned Quantity --}}
                                                        <td>
                                                            @php
                                                                $totalAssignedQuantity = $variant->assigned->sum('quantity');
                                                            @endphp

                                                            @if ($totalAssignedQuantity > 0)
                                                                {{ $totalAssignedQuantity }}
                                                            @else
                                                                0
                                                            @endif
                                                        </td>

                                                        {{-- Available Quantity --}}
                                                        <td>
                                                            @php
                                                                $availableQuantity = $totalQuantity - $totalAssignedQuantity;
                                                            @endphp

                                                            @if ($availableQuantity > 0)
                                                                {{ $availableQuantity }}
                                                            @else
                                                                0
                                                            @endif
                                                        </td>

                                                        {{-- Options --}}
                                                        <td>
                                                            @if ($availableQuantity > 0)
                                                                <a href="#" class="btn btn-info btn-sm"
                                                                    data-toggle="modal"
                                                                    data-target="#EditShedModal_{{ $variant->id }}"><i
                                                                        class="fa fa-paper-plane" aria-hidden="true"></i>
                                                                    Assign
                                                                </a>

                                                                <!-- Edit Shed Modal -->
                                                                <div class="modal fade"
                                                                    id="EditShedModal_{{ $variant->id }}" tabindex="-1"
                                                                    role="dialog" aria-labelledby="EditShedModalLabel"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-scrollable"
                                                                        style="width:1250px;" role="document">
                                                                        <div class="modal-content" style="width:750px;">
                                                                            <div class="modal-header bg-info">
                                                                                <div class="col-8">
                                                                                    <h4 class="modal-title"><strong><i
                                                                                                class="fas fa-plus-circle"></i>
                                                                                            Assign to Shed</strong></h4>
                                                                                </div>
                                                                                <div class="col-4 text-right">
                                                                                    <button type="button" class="close"
                                                                                        data-dismiss="modal"
                                                                                        aria-hidden="true">×</button>
                                                                                </div>
                                                                            </div>

                                                                            <form
                                                                                action="{{ route('shed.assign.store', $livestock->id) }}"
                                                                                method="post">
                                                                                @csrf

                                                                                <div class="modal-body">
                                                                                    <table
                                                                                        class="table table-bordered table-hover table-sm">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td width="50%">Livestock
                                                                                                    Name: </td>
                                                                                                <td id="livestock_name"
                                                                                                    width="50%">
                                                                                                    {{ $livestock->name }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Livestock Variant:</td>
                                                                                                <td id="livestock_type">
                                                                                                    {{ $variant->title }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Total Quantity (P):</td>
                                                                                                <td
                                                                                                    id="livestock_quantity_value">
                                                                                                    {{ $totalQuantity }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Available Quantity (P):
                                                                                                </td>
                                                                                                <td id="available_quantity">
                                                                                                    {{ $availableQuantity }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Batch No.(Auto
                                                                                                    Generated)
                                                                                                </td>
                                                                                                <td
                                                                                                    id="batch_no_auto_{{ $variant->id }}">
                                                                                                    <input type="hidden"
                                                                                                        name="batch_no">
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>

                                                                                    <table
                                                                                        class="table mt-3 table-responsive">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th scope="col">Purchase
                                                                                                    Bill
                                                                                                    No.</th>
                                                                                                <th scope="col">Purchase
                                                                                                    Quantity</th>
                                                                                                <th scope="col">Assigned
                                                                                                    Quantity</th>
                                                                                                <th scope="col">Available
                                                                                                    to
                                                                                                    Quantity</th>
                                                                                                <th scope="col">Assign to
                                                                                                    quantity</th>
                                                                                                <th scope="col">Don't
                                                                                                    want to
                                                                                                    assign now? </th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody id="livestockRow">
                                                                                            <tr>
                                                                                                <td scope="row">
                                                                                                    {{ optional($variant->purchased)->bill_no ?? 'N/A' }}
                                                                                                </td>
                                                                                                <td>{{ $totalQuantity }}
                                                                                                </td>
                                                                                                <td>{{ $totalAssignedQuantity }}
                                                                                                </td>
                                                                                                <td>{{ $availableQuantity }}
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input
                                                                                                        class="form-select"
                                                                                                        type="number"
                                                                                                        name="assigned_quantity"
                                                                                                        id="assigned_quantity"
                                                                                                        data-available-quantity={{ $availableQuantity }}>
                                                                                                    <input type="hidden"
                                                                                                        name="variant_id"
                                                                                                        value="{{ $variant->id }}">

                                                                                                </td>
                                                                                                <td>
                                                                                                    <button type="button"
                                                                                                        class="btn btn-danger btn-sm"
                                                                                                        onclick="removeRow()">
                                                                                                        <i
                                                                                                            class="fas fa-trash"></i>
                                                                                                        Remove
                                                                                                    </button>
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>

                                                                                    </table>
                                                                                    <div class="form-check mt-3">
                                                                                        <input class="form-check-input"
                                                                                            type="checkbox" value=""
                                                                                            id="flexCheckChecked">
                                                                                        <label class="form-check-label"
                                                                                            for="flexCheckChecked">
                                                                                            Do you want to assign it to an
                                                                                            existing batch?
                                                                                        </label>
                                                                                    </div>

                                                                                    <div class="row mt-3">
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="mb-3 d-flex flex-column align-items-start">
                                                                                                <label
                                                                                                    for="shed_id_{{ $variant->id }}"
                                                                                                    class="form-label">Sheds:</label>
                                                                                                <select
                                                                                                    class="form-select noselecttwo shed-select"
                                                                                                    name="shed"
                                                                                                    id="shed_id_{{ $variant->id }}"
                                                                                                    aria-label="Sheds"
                                                                                                    style="width: 343px;"
                                                                                                    data-livestock="{{ $variant->id }}">
                                                                                                    <option value="">
                                                                                                        Select</option>
                                                                                                    @foreach ($sheds as $shed)
                                                                                                        <option
                                                                                                            value="{{ $shed->id }}"
                                                                                                            data-shed-id="{{ $shed->id }}">
                                                                                                            {{ $shed->sh_no . '.' . $shed->title }}
                                                                                                        </option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="mb-3 d-flex flex-column align-items-start">
                                                                                                <label
                                                                                                    for="new_batch_title_{{ $variant->id }}"
                                                                                                    class="form-label">New
                                                                                                    Batch
                                                                                                    Title:</label>
                                                                                                <input type="text"
                                                                                                    name="new_batch_title"
                                                                                                    id="new_batch_title_{{ $variant->id }}"
                                                                                                    class="form-control"
                                                                                                    readonly>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>


                                                                                    <div class="form-group mt-3">
                                                                                        <label
                                                                                            for="exampleInputEmail1">Assign
                                                                                            Date:</label>
                                                                                        <input class="form-control"
                                                                                            type="date"
                                                                                            name="assign_date"
                                                                                            id="assign_date"
                                                                                            value="{{ now()->format('Y-m-d') }}">
                                                                                    </div>


                                                                                    <div class="bg-light text-white mt-3">
                                                                                        <strong class="text-danger">
                                                                                            Note: </strong>
                                                                                        <h4>All vaccination dates will be
                                                                                            added
                                                                                            under this date. So, you can
                                                                                            change
                                                                                            this date now if necessary</h4>
                                                                                    </div>
                                                                                    <div class="form-group mt-3">
                                                                                        <label
                                                                                            for="exampleInputEmail1">Description:</label>
                                                                                        <textarea name="lsh_description" class="form-control" id="" rows="5" placeholder="Enter Description"
                                                                                            style="height: auto !important;"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="form-group mt-2 mr-3 text-right">
                                                                                    <button type="submit"
                                                                                        class="btn btn-primary">Submit</button>
                                                                                </div>

                                                                            </form>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <button class="btn btn-success btn-sm"
                                                                    disabled>Done</button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td>{{ $livestock->name }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-responsive second" id="assignShedTable">
                                <thead>
                                    <tr>
                                        <th scope="col">SL. No.SL.</th>
                                        <th scope="col">Assigned Date</th>
                                        <th scope="col">Livestocks</th>
                                        <th scope="col">Variant</th>
                                        <th scope="col">Assigned Quantity</th>
                                        <th scope="col">Shed</th>
                                        <th scope="col">Batch</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table content for the right column -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this record?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="AssignEditModal" tabindex="-1" role="dialog"
        aria-labelledby="AssignEditModalModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="AssignEditModalModalLabel">Confirm Updation</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to Edit this record?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmDeleteBtn">Update</button>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="AssignEditModal_{{ $variant->id }}" tabindex="-1" role="dialog"
        aria-labelledby="AssignEditModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" style="width:1250px;" role="document">
            <div class="modal-content" style="width:750px;">
                <div class="modal-header bg-info">
                    <div class="col-8">
                        <h4 class="modal-title"><strong><i class="fas fa-plus-circle"></i>
                                Assign to Shed</strong></h4>
                    </div>
                    <div class="col-4 text-right">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                </div>

                <form action="{{ route('shed.assign.store', $livestock->id) }}" method="post">
                    @csrf

                    <div class="modal-body">
                        <table class="table table-bordered table-hover table-sm">
                            <tbody>
                                <tr>
                                    <td width="50%">Livestock
                                        Name: </td>
                                    <td id="livestock_name" width="50%">
                                        {{ $livestock->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Livestock Variant:</td>
                                    <td id="livestock_type">
                                        {{ $variant->title }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Total Quantity (P):</td>
                                    <td id="livestock_quantity_value">
                                        {{ $totalQuantity }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Available Quantity (P):
                                    </td>
                                    <td id="available_quantity">
                                        {{ $availableQuantity }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Batch No.(Auto
                                        Generated)
                                    </td>
                                    <td id="batch_no_auto_{{ $variant->id }}">
                                        <input type="hidden" name="batch_no">
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <table class="table mt-3 table-responsive">
                            <thead>
                                <tr>
                                    <th scope="col">Purchase
                                        Bill
                                        No.</th>
                                    <th scope="col">Purchase
                                        Quantity</th>
                                    <th scope="col">Assigned
                                        Quantity</th>
                                    <th scope="col">Available
                                        to
                                        Quantity</th>
                                    <th scope="col">Assign to
                                        quantity</th>
                                    <th scope="col">Don't
                                        want to
                                        assign now? </th>
                                </tr>
                            </thead>
                            <tbody id="livestockRow">
                                <tr>
                                    <td scope="row">
                                        {{ optional($variant->purchased)->bill_no ?? 'N/A' }}
                                    </td>
                                    <td>{{ $totalQuantity }}
                                    </td>
                                    <td>{{ $totalAssignedQuantity }}
                                    </td>
                                    <td>{{ $availableQuantity }}
                                    </td>
                                    <td>
                                        <input class="form-select" type="number" name="assigned_quantity"
                                            id="assigned_quantity" data-available-quantity={{ $availableQuantity }}>
                                        <input type="hidden" name="variant_id" value="{{ $variant->id }}">

                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow()">
                                            <i class="fas fa-trash"></i>
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked">
                            <label class="form-check-label" for="flexCheckChecked">
                                Do you want to assign it to an
                                existing batch?
                            </label>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="mb-3 d-flex flex-column align-items-start">
                                    <label for="shed_id_{{ $variant->id }}" class="form-label">Sheds:</label>
                                    <select class="form-select noselecttwo shed-select" name="shed"
                                        id="shed_id_{{ $variant->id }}" aria-label="Sheds" style="width: 343px;"
                                        data-livestock="{{ $variant->id }}">
                                        <option value="">
                                            Select</option>
                                        @foreach ($sheds as $shed)
                                            <option value="{{ $shed->id }}" data-shed-id="{{ $shed->id }}">
                                                {{ $shed->sh_no . '.' . $shed->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3 d-flex flex-column align-items-start">
                                    <label for="new_batch_title_{{ $variant->id }}" class="form-label">New
                                        Batch
                                        Title:</label>
                                    <input type="text" name="new_batch_title"
                                        id="new_batch_title_{{ $variant->id }}" class="form-control" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="form-group mt-3">
                            <label for="exampleInputEmail1">Assign
                                Date:</label>
                            <input class="form-control" type="date" name="assign_date" id="assign_date"
                                value="{{ now()->format('Y-m-d') }}">
                        </div>


                        <div class="bg-light text-white mt-3">
                            <strong class="text-danger">
                                Note: </strong>
                            <h4>All vaccination dates will be
                                added
                                under this date. So, you can
                                change
                                this date now if necessary</h4>
                        </div>
                        <div class="form-group mt-3">
                            <label for="exampleInputEmail1">Description:</label>
                            <textarea name="lsh_description" class="form-control" id="" rows="5" placeholder="Enter Description"
                                style="height: auto !important;"></textarea>
                        </div>
                    </div>
                    <div class="form-group mt-2 mr-3 text-right">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>

                </form>

            </div>
        </div>
    </div> --}}


    @include('layouts.footers.auth')
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shedsSelects = document.querySelectorAll('.shed-select');
            // const newBatchTitleInput = document.getElementById("new_batch_title");
            // const batchNoAuto = document.getElementById("batch_no_auto");
            const assignedQuantityInputs = document.querySelectorAll("[name='assigned_quantity']");

            $(document).on('click', '#assignShedTable .btn-danger', function() {
                const row = $(this).closest('tr');
                const id = row.find('td:first').text();
                deleteAssignShedRecord(row, id);
            });

            $(document).on('click', '#assignShedTable .btn-info', function() {
                $('#AssignEditModal').modal('show');
            });

            shedsSelects.forEach(shedsSelect => {
                shedsSelect.addEventListener("change", function() {
                    const variantId = shedsSelect.getAttribute('data-livestock');
                    const newBatchTitleInput = document.getElementById(
                        `new_batch_title_${variantId}`);
                    const batchNoAuto = document.getElementById(`batch_no_auto_${variantId}`);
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

        function removeRow() {
            var livestockRow = document.getElementById('livestockRow');

            if (livestockRow) {
                livestockRow.innerHTML =
                    '<tr><td colspan="5" style="text-align: center; color: red;">Invalid information. This row has been removed.</td></tr>';
            }
        }

        // Ajax call to fetch Livestock data
        $.ajax({
            url: '{{ route('shed.assign.all') }}',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                // Populate the table with the fetched data
                populateTable(data);
            },
            error: function(error) {
                console.error('Error fetching Livestock data:', error);
            }
        });

        // Function to populate the table with data
        function populateTable(data) {
            var tableBody = $('table.second tbody');
            tableBody.empty();

            $.each(data, function(index, shed_assign) {
                var row = '<tr>' +
                    '<td>' + shed_assign.id + '</td>' +
                    '<td>' + shed_assign.assigned_date + '</td>' +
                    '<td>' + shed_assign.livestock.name + '</td>' +
                    '<td>' + shed_assign.variant.title + '</td>' +
                    '<td>' + shed_assign.assigned_quantity + '</td>' +
                    '<td>' + shed_assign.shed.title + '</td>' +
                    '<td>' + shed_assign.batch_no + '</td>' +
                    '<td>' +
                    '<button class="btn btn-sm btn-info">Edit</button> ' +
                    '<button class="btn btn-sm btn-danger">Delete</button>' +
                    '</td>' +
                    '</tr>';

                tableBody.append(row);
            });
        }

        function deleteAssignShedRecord(row, id) {
            // Show Bootstrap modal for confirmation
            $('#deleteConfirmationModal').modal('show');

            // Set up click event for the delete button inside the modal
            $('#confirmDeleteBtn').on('click', function() {
                $.ajax({
                    url: '/shed/assign/destroy/' + id,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        row.remove();

                        if (response.success) {
                            $('#successMessage').html(response.message).fadeIn();
                        }

                        // Hide the modal after successful deletion
                        $('#deleteConfirmationModal').modal('hide');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        }
    </script>
@endpush
