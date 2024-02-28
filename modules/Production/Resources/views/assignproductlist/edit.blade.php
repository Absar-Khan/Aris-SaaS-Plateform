@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Edit Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div id="successMessage" class="alert alert-success" style="display: none;">
        <!-- Success message will be displayed here -->
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <form id="updateProductPurchaseForm">

            <div class="row d-flex justify-content-end">
                <div class="col-md-4">
                    <label for="livestock_id">Products <span class="text-danger">*</span></label>
                    <select class="form-select input-width" id="livestock_id" name="product_id" aria-label="Livestock id"
                        style="width: 343px;">
                        <option selected disabled>Select</option>
                        @foreach ($product as $item)
                            <option value="{{ $item->id }}" {{ $item->id == $purchase->product_id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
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
                        <thead class="table-success table-header">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Product Name</th>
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
                    <form id="updatefinalProductForm">
                        <div class="form-group">
                            <label for="input3">Client<span class="text-danger">*</span></label>
                            <select class="form-select w-100" name="client_id" aria-label="select">
                                <option selected disabled>Select</option>
                                @foreach ($client as $item)
                                    <option
                                        value="{{ $item->id }}{{ $item->id == $purchase->client_id ? 'selected' : '' }}">
                                        {{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchase_date"
                                value="{{ $purchase->purchase_date }}">
                        </div>
                        <div class="row col-12">
                            <div class="form-group col-6">
                                <label for="subTotal">Sub Total</label>
                                <input type="number" class="form-control" name="subtotal" value="{{ $purchase->total }}"
                                    readonly>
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
                            <textarea name="note" id="" cols="23" rows="7">{{ $purchase->note }}</textarea>
                        </div>
                        <button type="button" class="btn btn-info">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        @if ($purchase)
            <input type="hidden" value="{{ $purchase->id }}" name="purchaseId" id="purchaseId">
        @endif

        @include('layouts.footers.auth')
    @endsection

    @push('js')
        <script>
            let purchaseId = Number("{{ $purchase->id }}");
            document.addEventListener("DOMContentLoaded", function() {
                console.log("DOMContentLoaded event fired");
                document.getElementById('updateLivestockPurchase').addEventListener('click', function() {
                    updateLivestockPurchase(purchaseId);
                });

                $(document).on('click', '#livestockTable .btn-danger', function() {
                    var row = $(this).closest('tr');
                    var id = row.find('td:first').text();
                    deleteLivestockRecord(row, id);
                });
                // Fetch Livestock Purchase details for editing
                purchaseId = $('#purchaseId').val();
                console.log("purchaseId:", purchaseId);
                if (purchaseId) {
                    fetchLivestockPurchaseDetails(purchaseId);
                }
            });

            function fetchLivestockPurchaseDetails(id) {
                $.ajax({
                    url: '/production/getDetails/' + id,
                    type: 'GET',
                    success: function(response) {
                        var newRow = '<tr>' +
                            '<td>' + response.data.id + '</td>' +
                            '<td>' + response.data.name + '</td>' +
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

            function updateLivestockPurchase(purchaseId) {
                var formData = new FormData(document.getElementById('updateProductPurchaseForm'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: '/production/update/' + purchaseId,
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
                                '<td>' + response.data.Product.name + '</td>' +
                                '<td>' + response.data.unit_price + '</td>' +
                                '<td>' + response.data.quantity + '</td>' +
                                '<td>' + response.data.discount + '</td>' +
                                '<td>' + response.data.total + '</td>' +
                                '<td>' +
                                '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                                '</td>'
                            );

                            $('#updateProductPurchaseForm')[0].reset();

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
                // $('#livestock_id').change(function() {
                //     var livestockId = $(this).val();
                //     $.ajax({
                //         url: '/livestock-purchase/getLivestockVariants/' + livestockId,
                //         type: 'GET',
                //         success: function(data) {
                //             $('#livestock_variant_id').empty();
                //             $.each(data, function(key, value) {
                //                 $('#livestock_variant_id').append('<option value="' + value
                //                     .id + '">' + value.title + '</option>');
                //             });
                //         }
                //     });
                // });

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
                $('#updatefinalProductForm button[type="button"]').click(function() {
                    var formData = new FormData(document.getElementById('updatefinalProductForm'));
                    formData.append('_method', 'PUT');

                    $.ajax({
                        url: "/production/final/update/" + purchaseId,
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
