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
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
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
                                                                    <div class="modal-dialog" style="width:1250px;"
                                                                        role="document">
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
                                                                                                {{ $variant->title }}</td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Total Quantity (P):</td>
                                                                                            <td
                                                                                                id="livestock_quantity_value">
                                                                                                {{ $totalQuantity }}</td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Available Quantity (P):
                                                                                            </td>
                                                                                            <td id="available_quantity">
                                                                                                {{ $availableQuantity }}
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Batch No.(Auto Generated)
                                                                                            </td>
                                                                                            <td
                                                                                                id="batch_no_auto">
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>

                                                                                <table class="table mt-3 table-responsive">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th scope="col">Purchase Bill
                                                                                                No.</th>
                                                                                            <th scope="col">Purchase
                                                                                                Quantity</th>
                                                                                            <th scope="col">Assigned
                                                                                                Quantity</th>
                                                                                            <th scope="col">Available to
                                                                                                Quantity</th>
                                                                                            <th scope="col">Assign to
                                                                                                quantity</th>
                                                                                            <th scope="col">Don't want to
                                                                                                assign now? </th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td scope="row">
                                                                                                {{ optional($variant->purchased)->bill_no ?? 'N/A' }}
                                                                                            </td>
                                                                                            <td>{{ $totalQuantity }}</td>
                                                                                            <td>{{ $totalAssignedQuantity }}
                                                                                            </td>
                                                                                            <td>{{ $availableQuantity }}
                                                                                            </td>
                                                                                            <td>
                                                                                                <input class="form-select"
                                                                                                    type="number"
                                                                                                    name=""
                                                                                                    id="">
                                                                                            </td>
                                                                                            <td>
                                                                                                <button type="button"
                                                                                                    class="btn btn-danger btn-sm">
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
                                                                                            <label for="shed_id"
                                                                                                class="form-label">Sheds:</label>
                                                                                            <select class="form-select"
                                                                                                name="sheds"
                                                                                                id="shed_id"
                                                                                                aria-label="Sheds"
                                                                                                style="width: 343px;">
                                                                                                <option value="">
                                                                                                    Select</option>
                                                                                                @foreach ($sheds as $shed)
                                                                                                    <option
                                                                                                        value="{{ $shed->id }}"
                                                                                                        data-shed-id="{{ $shed->id }}">
                                                                                                        {{ $shed->sh_no }}.
                                                                                                        {{ $shed->title }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="mb-3 d-flex flex-column align-items-start">
                                                                                            <label for="new_batch_title"
                                                                                                class="form-label">New Batch
                                                                                                Title:</label>
                                                                                            <input type="text"
                                                                                                name="new_batch_title"
                                                                                                id="new_batch_title"
                                                                                                class="form-control"
                                                                                                readonly>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>


                                                                                <div class="form-group mt-3">
                                                                                    <label for="exampleInputEmail1">Assign
                                                                                        Date:</label>
                                                                                    <input class="form-control"
                                                                                        type="date" name=""
                                                                                        id="">
                                                                                </div>

                                                                                <div class="bg-light text-white mt-3">
                                                                                    <strong class="text-danger">
                                                                                        Note: </strong>
                                                                                    <h4>All vaccination dates will be added
                                                                                        under this date. So, you can change
                                                                                        this date now if necessary</h4>
                                                                                </div>
                                                                                <div class="form-group mt-3">
                                                                                    <label
                                                                                        for="exampleInputEmail1">Description:</label>
                                                                                    <textarea name="lsh_description" class="form-control" id="" rows="5" placeholder="Enter Description"
                                                                                        style="height: auto !important;"></textarea>
                                                                                </div>
                                                                            </div>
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
                            <table class="table table-responsive">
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

    @include('layouts.footers.auth')
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function () {
    var shedsSelect = document.getElementById("shed_id");
    var newBatchTitleInput = document.getElementById("new_batch_title");
    var batchNoAuto = document.getElementById("batch_no_auto");

    shedsSelect.addEventListener("change", function () {
        var selectedOption = shedsSelect.options[shedsSelect.selectedIndex];
        var shedId = selectedOption.getAttribute("data-shed-id");
        console.log("Selected Shed ID:", shedId);

        fetch(`/shed/assign/get-next-batch-number/${shedId}`)
            .then(response => response.json())
            .then(data => {
                console.log("Response Data:", data);
                // Set the new batch title in the desired format
                newBatchTitleInput.value = `${data.prefix}-${data.nextBatchNumber}`;
                // Set the batch number in the table cell
                batchNoAuto.textContent = `${data.nextBatchNumber}`;
            })
            .catch(error => {
                console.error('Error fetching next batch number:', error);
            });
    });
});

</script>
