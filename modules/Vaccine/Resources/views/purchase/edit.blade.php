@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Update Vaccine Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div id="successMessage" class="alert alert-success" style="display: none;">
        <!-- Success message will be displayed here -->
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <form id="updatevaccinePurchaseForm">

            <div class="row d-flex justify-content-end">
                <div class="col-md-4">
                    <div>
                        <label for="vaccine_id">Vaccine Name: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="vaccine_id" name="vaccine_id" aria-label="vaccine id"
                            style="width: 343px;">
                            <option selected>Select</option>
                            @if (isset($vaccines))
                                @foreach ($vaccines as $vaccine)
                                    <option value="{{ $vaccine->id }}">
                                        {{ $vaccine->name . ' - ' . '(' . $vaccine->unit->name . ')' }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="unit_price">Unit Price: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="unit_price" name="unit_price"
                            placeholder="Enter Unit Price">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantity">Quantity: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="quantity" name="quantity"
                            placeholder="Enter Quantity">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="discount">Discount: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="discount" name="discount"
                            placeholder="Enter Discount">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="total">Total: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="total" name="total"
                            placeholder="Enter Total" readonly>
                        <input type="hidden" id="livestockTotalHidden" name="livestockTotalHidden">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary" id="updatevaccinePurchase"
                        style="margin-left: 2px; margin-top: 31px;">
                        <i class="fas fa-plus-circle"></i> Update
                    </button>
                </div>
            </div>
        </form>

        <!-- Table and form row -->
        <div class="container border border-2">
            <div class="row mt-5">
                <div class="col-md-9">
                    <table id="livestockTable" class="table">
                        <thead class="table-success">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Vaccine Name</th>
                                <th scope="col">Unit Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Discount</th>
                                <th scope="col">Total</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>

                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-3 mt-5">
                    <form id="updatefinalPurchaseForm">
                        <div class="form-group">
                            <label for="input3">Supplier <span class="text-danger">*</span></label>
                            <select class="form-select w-100" name="supplier_id" aria-label="select">
                                <option selected>Select</option>
                                @if (isset($suppliers))
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            {{ $supplier->id == $editVaccinePurchases->supplier_id ? 'selected' : '' }}>
                                            {{ $supplier->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchased_date"
                                value="{{ $editVaccinePurchases->purchased_date }}">
                        </div>
                        <div class="form-group">
                            <label for="subTotal">Sub Total</label>
                            <input type="number" class="form-control" name="subtotal" id="subTotal" readonly>
                        </div>
                        <div class="form-group">
                            <div class="button bg-primary-light" style="width: 100%;">
                                <input type="checkbox" id="paymentCheckBox" name="paymentCheckBox">
                                <label for="paymentCheckBox">Click here to payment now.</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="note">Note <span class="text-danger">*</span></label>
                            <textarea name="note" id="" cols="23" rows="7">{{ $editVaccinePurchases->note }}</textarea>
                        </div>
                        <button type="button" class="btn btn-info">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        @if ($editVaccinePurchases)
            <input type="hidden" value="{{ $editVaccinePurchases->id }}" name="editVaccinePurchasesId"
                id="editVaccinePurchasesId">
        @endif

        @include('layouts.footers.auth')
    @endsection

    @push('js')
        <script>
            let editVaccinePurchasesId = Number("{{ $editVaccinePurchases->id }}");
            document.addEventListener("DOMContentLoaded", function() {
                console.log("DOMContentLoaded event fired");
                document.getElementById('updatevaccinePurchase').addEventListener('click', function() {
                    updatevaccinePurchase(editVaccinePurchasesId);
                });

                $(document).on('click', '#livestockTable .btn-danger', function() {
                    var row = $(this).closest('tr');
                    var id = row.find('td:first').text();
                    deleteVaccineRecord(row, id);
                });
                // Fetch Livestock Purchase details for editing
                editVaccinePurchasesId = $('#editVaccinePurchasesId').val();
                console.log("editVaccinePurchasesId:", editVaccinePurchasesId);
                if (editVaccinePurchasesId) {
                    fetchLivestockPurchaseDetails(editVaccinePurchasesId);
                }
            });

            function fetchLivestockPurchaseDetails(id) {
                $.ajax({
                    url: '/vaccine/purchase/get_details/' + id,
                    type: 'GET',
                    success: function(response) {
                        var newRow = '<tr>' +
                            '<td>' + response.data.id + '</td>' +
                            '<td>' + response.data.vaccine_name + '</td>' +
                            '<td>' + response.data.unit_price + '</td>' +
                            '<td>' + response.data.quantity + '</td>' +
                            '<td>' + response.data.discount + '</td>' +
                            '<td>' + response.data.total + '</td>' +
                            '<td>' +
                            '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                            '</td>' +
                            '</tr>';

                        $('#livestockTable tbody').append(newRow);
                        updateSubTotal(response.data.total);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function updateSubTotal(newTotal) {
                var livestockTotal = parseFloat(newTotal) || 0;
                var currentSubTotal = parseFloat($('#subTotal').val()) || 0;
                var updatedSubTotal = currentSubTotal + livestockTotal;

                $('#subTotal').val(updatedSubTotal.toFixed(2));
            }

            function updatevaccinePurchase(editVaccinePurchasesId) {
                var formData = new FormData(document.getElementById('updatevaccinePurchaseForm'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: '/vaccine/purchase/update/' + editVaccinePurchasesId,
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#create_new').html('....Please wait');
                    },
                    success: function(response) {
                        console.log(response);

                        // Find and update the existing row
                        var existingRow = $('#livestockTable tbody').find('td:first:contains(' + response.data.id +
                            ')').closest('tr');

                        if (existingRow.length) {
                            existingRow.html(
                                '<td>' + response.data.id + '</td>' +
                                '<td>' + response.data.vaccine.name + '</td>' +
                                '<td>' + response.data.unit_price + '</td>' +
                                '<td>' + response.data.quantity + '</td>' +
                                '<td>' + response.data.discount + '</td>' +
                                '<td>' + response.data.total + '</td>' +
                                '<td>' +
                                '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                                '</td>'
                            );

                            $('#updatevaccinePurchaseForm')[0].reset();

                            if (response.success) {
                                $('#successMessage').html(response.message).fadeIn();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }


            function deleteVaccineRecord(row, id) {
                $.ajax({
                    url: '/vaccine/purchase/delete/' + id,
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
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $(document).ready(function() {
                $('#livestock_id').change(function() {
                    var livestockId = $(this).val();
                    $.ajax({
                        url: '/livestock-purchase/getLivestockVariants/' + livestockId,
                        type: 'GET',
                        success: function(data) {
                            $('#livestock_variant_id').empty();
                            $.each(data, function(key, value) {
                                $('#livestock_variant_id').append('<option value="' + value
                                    .id + '">' + value.title + '</option>');
                            });
                        }
                    });
                });

                $('#unit_price, #quantity, #discount').on('input', function() {
                    var unitPrice = parseFloat($('#unit_price').val()) || 0;
                    var quantity = parseFloat($('#quantity').val()) || 0;
                    var discount = parseFloat($('#discount').val()) || 0;
                    var total = (unitPrice * quantity) - discount;

                    $('#total').val(total.toFixed(2));
                    $('#livestockTotalHidden').val(total.toFixed(2)).trigger('change');
                });

                $('#livestockTotalHidden').change(function() {
                    var livestockTotal = parseFloat($(this).val()) || 0;
                    $('#subTotal').val(livestockTotal.toFixed(2));
                });

                var todayDate = new Date().toISOString().split('T')[0];
                $('#purchase_date').val(todayDate);
            });

            $(document).ready(function() {
                $.ajax({
                    url: '/livestock-purchase/getPreviousBillNumber',
                    type: 'GET',
                    success: function(data) {
                        $('#bill_no').val(data.previousBillNumber);
                        generateNextBillNumber(data.previousBillNumber, function(nextBillNumber) {
                            $('#bill_no').val(nextBillNumber);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });

                function generateNextBillNumber(previousBillNumber, callback) {
                    var numericPart = parseInt(previousBillNumber.match(/\d+/)[0]);
                    var nextBillNumber = numericPart + 1;
                    callback(nextBillNumber);
                }

                $('#updatefinalPurchaseForm button[type="button"]').click(function() {
                    var formData = new FormData(document.getElementById('updatefinalPurchaseForm'));
                    formData.append('_method', 'PUT');

                    $.ajax({
                        url: "/vaccine/purchase/supplier/update/" + editVaccinePurchasesId,
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $('#create_new').html('....Please wait');
                        },
                        success: function(response) {
                            console.log(response);
                            $('#updatefinalPurchaseForm')[0].reset();

                            if (response.success) {
                                $('#successMessage').html(response.message).fadeIn();
                                setTimeout(function() {
                                    location.reload();
                                }, 2000);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                });
            });
        </script>
    @endpush
