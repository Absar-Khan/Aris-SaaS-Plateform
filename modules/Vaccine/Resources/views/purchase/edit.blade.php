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
        <form id="updatelivestockPurchaseForm">

            <div class="row d-flex justify-content-end">
                <div class="col-md-4">
                    <div class="form-select">
                        <label for="livestock_id">Livestock Name: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="livestock_id" name="livestock_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
                            @if (isset($livestocks))
                                @foreach ($livestocks as $livestock)
                                    <option value="{{ $livestock->id }}">{{ $livestock->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-select">
                        <label for="livestock_variant_id">Livestock Variant: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="livestock_variant_id" name="livestock_variant_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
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
                    <button type="button" class="btn btn-primary" id="updateLivestockPurchase" style="margin-left: 230px;">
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
                                <th scope="col">Livestock Name</th>
                                <th scope="col">Variant Name</th>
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
                                            {{ $supplier->id == $editLivestockPurchase->supplier_id ? 'selected' : '' }}>
                                            {{ $supplier->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchased_date"
                                value="{{ $editLivestockPurchase->purchased_date }}">
                        </div>
                        <div class="row col-12">
                            <div class="form-group col-6">
                                <label for="subTotal">Sub Total</label>
                                <input type="number" class="form-control" name="subtotal"
                                    value="{{ $editLivestockPurchase->total }}" readonly>
                            </div>
                            <div class="form-group col-6">
                                <label for="bill_no">Bill No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="bill_no"
                                    value="{{ $editLivestockPurchase->bill_no }}" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="button bg-primary-light" style="width: 100%;">
                                <input type="checkbox" id="paymentCheckBox" name="paymentCheckBox">
                                <label for="paymentCheckBox">Click here to payment now.</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="note">Note <span class="text-danger">*</span></label>
                            <textarea name="note" id="" cols="23" rows="7">{{ $editLivestockPurchase->note }}</textarea>
                        </div>
                        <button type="button" class="btn btn-info">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        @if ($editLivestockPurchase)
            <input type="hidden" value="{{ $editLivestockPurchase->id }}" name="editLivestockPurchaseId"
                id="editLivestockPurchaseId">
        @endif

        @include('layouts.footers.auth')
    @endsection

    @push('js')
        <script>
            let editLivestockPurchaseId = Number("{{ $editLivestockPurchase->id }}");
            document.addEventListener("DOMContentLoaded", function() {
                console.log("DOMContentLoaded event fired");
                document.getElementById('updateLivestockPurchase').addEventListener('click', function() {
                    updateLivestockPurchase(editLivestockPurchaseId);
                });

                $(document).on('click', '#livestockTable .btn-danger', function() {
                    var row = $(this).closest('tr');
                    var id = row.find('td:first').text();
                    deleteLivestockRecord(row, id);
                });
                // Fetch Livestock Purchase details for editing
                editLivestockPurchaseId = $('#editLivestockPurchaseId').val();
                console.log("editLivestockPurchaseId:", editLivestockPurchaseId);
                if (editLivestockPurchaseId) {
                    fetchLivestockPurchaseDetails(editLivestockPurchaseId);
                }
            });

            function fetchLivestockPurchaseDetails(id) {
                $.ajax({
                    url: '/livestock-purchase/getDetails/' + id,
                    type: 'GET',
                    success: function(response) {
                        var newRow = '<tr>' +
                            '<td>' + response.data.id + '</td>' +
                            '<td>' + response.data.livestock_name + '</td>' +
                            '<td>' + response.data.livestock_variant_title + '</td>' +
                            '<td>' + response.data.unit_price + '</td>' +
                            '<td>' + response.data.quantity + '</td>' +
                            '<td>' + response.data.discount + '</td>' +
                            '<td>' + response.data.total + '</td>' +
                            '<td>' +
                            '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                            '</td>' +
                            '</tr>';

                        $('#livestockTable tbody').append(newRow);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function updateLivestockPurchase(editLivestockPurchaseId) {
                var formData = new FormData(document.getElementById('updatelivestockPurchaseForm'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: '/livestock-purchase/update/' + editLivestockPurchaseId,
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
                                '<td>' + response.data.livestock.name + '</td>' +
                                '<td>' + response.data.variant.title + '</td>' +
                                '<td>' + response.data.unit_price + '</td>' +
                                '<td>' + response.data.quantity + '</td>' +
                                '<td>' + response.data.discount + '</td>' +
                                '<td>' + response.data.total + '</td>' +
                                '<td>' +
                                '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                                '</td>'
                            );

                            $('#updatelivestockPurchaseForm')[0].reset();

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


            function deleteLivestockRecord(row, id) {
                $.ajax({
                    url: '/livestock-purchase/delete/' + id,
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
                        url: "/livestock-purchase/final/update/" + editLivestockPurchaseId,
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
